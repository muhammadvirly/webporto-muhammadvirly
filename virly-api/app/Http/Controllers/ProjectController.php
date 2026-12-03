<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProjectRequest;
use App\Models\Asset3d;
use App\Models\HeroSlide;
use App\Models\PipelineStep;
use App\Models\Project;
use App\Models\SiteSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function showcase(): View
    {
        $assets3d = Asset3d::active()->get();
        $pipelineSteps = PipelineStep::active()->get();

        return view('home', [
            'heroSlides'      => HeroSlide::active()->get(),
            'assets3d'        => $assets3d,
            'pipelineSteps'   => $pipelineSteps,
            'projects'        => Project::published()->get(),
            'profile'         => SiteSetting::current()->toProfileArray(),
            'systemSettings'  => SiteSetting::current()->toSystemArray(),
            'realtimePayload' => self::buildRealtimePayload($assets3d, $pipelineSteps),
        ]);
    }

    public function realtimeData(): JsonResponse
    {
        return response()
            ->json(self::buildRealtimePayload())
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    }

    public static function buildRealtimePayload($assets3d = null, $pipelineSteps = null): array
    {
        $assets = ($assets3d ?? Asset3d::active()->get())->map(fn (Asset3d $a) => [
            'id'                  => $a->id,
            'name'                => $a->name,
            'category'            => $a->category,
            'description'         => $a->description,
            'display_mode'        => $a->display_mode,
            'image_url'           => $a->image_url,
            'sketchfab_embed_url' => $a->sketchfab_embed_url,
        ])->values();

        $pipeline = ($pipelineSteps ?? PipelineStep::active()->get())->map(fn (PipelineStep $s) => [
            'id'           => $s->id,
            'step_number'  => $s->step_number,
            'title'        => $s->title,
            'description'  => $s->description,
            'tools'        => (array) ($s->tools ?? []),
            'tags'         => (array) ($s->tags ?? []),
            'icon'         => $s->icon,
            'accent_color' => $s->accent_color,
        ])->values();

        $assetsHash = md5(json_encode($assets));
        $pipelineHash = md5(json_encode($pipeline));

        return [
            'version'        => md5($assetsHash . ':' . $pipelineHash),
            'assets_hash'    => $assetsHash,
            'pipeline_hash'  => $pipelineHash,
            'assets_count'   => $assets->count(),
            'pipeline_count' => $pipeline->count(),
            'assets'         => $assets,
            'pipeline'       => $pipeline,
        ];
    }

    public function store(ProjectRequest $req): JsonResponse|RedirectResponse
    {
        $data = $req->validated();
        unset($data['thumbnail_file']);

        if ($req->hasFile('thumbnail_file')) {
            $data['thumbnail_path'] = $req->file('thumbnail_file')->store('projects', 'public');
        }
        $data['is_published'] = $req->boolean('is_published', true);
        $data['is_featured']  = $req->boolean('is_featured', true);
        $data['sort_order']   = $data['sort_order'] ?? ((int) Project::max('sort_order')) + 1;

        $project = Project::create($data);
        $this->dispatchShareHook($project, $data['notify_channels'] ?? []);

        $msg = $project->is_published ? 'Proyek berhasil dipublikasikan!' : 'Proyek disimpan sebagai draf!';

        return $req->expectsJson()
            ? response()->json(['ok' => true, 'message' => $msg, 'data' => $project])
            : back()->with('success', $msg);
    }

    public function update(ProjectRequest $req, Project $project): JsonResponse|RedirectResponse
    {
        $data = $req->validated();
        unset($data['thumbnail_file']);

        if ($req->hasFile('thumbnail_file')) {
            if ($project->thumbnail_path) {
                Storage::disk('public')->delete($project->thumbnail_path);
            }
            $data['thumbnail_path'] = $req->file('thumbnail_file')->store('projects', 'public');
        }
        $data['is_published'] = $req->boolean('is_published', $project->is_published);
        $data['is_featured']  = $req->boolean('is_featured', $project->is_featured);

        $project->update($data);
        $this->dispatchShareHook($project, $data['notify_channels'] ?? []);

        return $req->expectsJson()
            ? response()->json(['ok' => true, 'message' => 'Proyek berhasil diperbarui!', 'data' => $project->fresh()])
            : back()->with('success', 'Proyek berhasil diperbarui!');
    }

    public function destroy(Project $project): RedirectResponse
    {
        if ($project->thumbnail_path) {
            Storage::disk('public')->delete($project->thumbnail_path);
        }
        $project->delete();

        return back()->with('success', 'Proyek berhasil dihapus!');
    }

    public function toggle(Project $project): RedirectResponse
    {
        $project->update(['is_published' => !$project->is_published]);

        return back()->with('success', 'Status publikasi proyek diperbarui!');
    }

    private function dispatchShareHook(Project $project, array $channels): void
    {
        if (empty($channels) || !$project->is_published) {
            return;
        }
        Log::info('Project share notification queued', [
            'project_id' => $project->id,
            'title'      => $project->title,
            'channels'   => $channels,
        ]);
    }
}
