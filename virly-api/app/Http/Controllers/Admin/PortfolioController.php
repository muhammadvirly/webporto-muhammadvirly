<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Asset3dRequest;
use App\Http\Requests\HeroSlideRequest;
use App\Http\Requests\PipelineStepRequest;
use App\Http\Requests\ProfileSettingRequest;
use App\Http\Requests\ProjectRequest;
use App\Models\Asset3d;
use App\Models\HeroSlide;
use App\Models\PipelineStep;
use App\Models\Project;
use App\Models\SiteSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'heroSlides'    => HeroSlide::orderBy('sort_order')->orderBy('id')->get(),
            'assets3d'      => Asset3d::orderBy('sort_order')->orderBy('id')->get(),
            'pipelineSteps' => PipelineStep::orderBy('sort_order')->orderBy('step_number')->get(),
            'projects'      => Project::orderBy('sort_order')->latest()->get(),
        ]);
    }

    private function respond(Request $req, string $message, mixed $data = null): JsonResponse|RedirectResponse
    {
        if ($req->expectsJson()) {
            return response()->json([
                'ok'      => true,
                'message' => $message,
                'data'    => $data,
            ]);
        }

        return back()->with('success', $message);
    }

    // --- 1. HERO SLIDES (SLIDESHOW VIDEO) ---
    public function storeSlide(HeroSlideRequest $req): JsonResponse|RedirectResponse
    {
        $data = $req->validated();
        unset($data['video_file']);
        $data['video_path'] = $req->file('video_file')->store('hero-slides', 'public');
        $data['is_active']  = $req->boolean('is_active', true);
        $data['sort_order'] = $data['sort_order'] ?? ((int) HeroSlide::max('sort_order')) + 1;

        $slide = HeroSlide::create($data);

        return $this->respond($req, 'Slide video berhasil ditambahkan!', $slide->append('video_url'));
    }

    public function updateSlide(HeroSlideRequest $req, HeroSlide $slide): JsonResponse|RedirectResponse
    {
        $data = $req->validated();
        unset($data['video_file']);

        if ($req->hasFile('video_file')) {
            if ($slide->video_path) {
                Storage::disk('public')->delete($slide->video_path);
            }
            $data['video_path'] = $req->file('video_file')->store('hero-slides', 'public');
        }
        $data['is_active'] = $req->boolean('is_active', $slide->is_active);
        $slide->update($data);

        return $this->respond($req, 'Slide video berhasil diperbarui!', $slide->fresh()->append('video_url'));
    }

    public function destroySlide(Request $req, HeroSlide $slide): JsonResponse|RedirectResponse
    {
        if ($slide->video_path) {
            Storage::disk('public')->delete($slide->video_path);
        }
        $slide->delete();

        return $this->respond($req, 'Slide video berhasil dihapus!');
    }

    public function toggleSlide(Request $req, HeroSlide $slide): JsonResponse|RedirectResponse
    {
        $slide->update(['is_active' => !$slide->is_active]);

        return $this->respond($req, 'Status tampil slide diperbarui!', $slide->fresh());
    }

    public function reorderSlides(Request $req): JsonResponse|RedirectResponse
    {
        foreach ($req->input('order', []) as $index => $id) {
            HeroSlide::whereKey($id)->update(['sort_order' => $index + 1]);
        }

        return $this->respond($req, 'Urutan slide video berhasil disimpan!');
    }

    // --- 2. ASSETS 3D ---
    public function storeAsset(Asset3dRequest $req): JsonResponse|RedirectResponse
    {
        $data = $req->validated();
        unset($data['image_file']);

        if (($data['display_mode'] ?? 'image') === 'image') {
            if ($req->hasFile('image_file')) {
                $data['image_path'] = $req->file('image_file')->store('assets-3d', 'public');
            }
            $data['sketchfab_uid'] = null;
        } else {
            $data['image_path'] = null;
        }
        $data['is_active']  = $req->boolean('is_active', true);
        $data['sort_order'] = $data['sort_order'] ?? ((int) Asset3d::max('sort_order')) + 1;

        $asset = Asset3d::create($data);

        return $this->respond($req, 'Aset 3D berhasil ditambahkan!', $asset->append(['image_url', 'sketchfab_embed_url']));
    }

    public function updateAsset(Asset3dRequest $req, Asset3d $asset): JsonResponse|RedirectResponse
    {
        $data = $req->validated();
        unset($data['image_file']);

        if (($data['display_mode'] ?? $asset->display_mode) === 'image') {
            if ($req->hasFile('image_file')) {
                if ($asset->image_path) {
                    Storage::disk('public')->delete($asset->image_path);
                }
                $data['image_path'] = $req->file('image_file')->store('assets-3d', 'public');
            }
            $data['sketchfab_uid'] = null;
        } else {
            if ($asset->image_path) {
                Storage::disk('public')->delete($asset->image_path);
            }
            $data['image_path'] = null;
        }
        $data['is_active'] = $req->boolean('is_active', $asset->is_active);
        $asset->update($data);

        return $this->respond($req, 'Aset 3D berhasil diperbarui!', $asset->fresh()->append(['image_url', 'sketchfab_embed_url']));
    }

    public function destroyAsset(Request $req, Asset3d $asset): JsonResponse|RedirectResponse
    {
        if ($asset->image_path) {
            Storage::disk('public')->delete($asset->image_path);
        }
        $asset->delete();

        return $this->respond($req, 'Aset 3D berhasil dihapus!');
    }

    public function toggleAsset(Request $req, Asset3d $asset): JsonResponse|RedirectResponse
    {
        $asset->update(['is_active' => !$asset->is_active]);

        return $this->respond($req, 'Status tampil aset 3D diperbarui!', $asset->fresh());
    }

    // --- 3. PIPELINE STEPS ---
    public function storeStep(PipelineStepRequest $req): JsonResponse|RedirectResponse
    {
        $data = $req->validated();
        $data['is_active']  = $req->boolean('is_active', true);
        $data['sort_order'] = $data['sort_order'] ?? ((int) PipelineStep::max('sort_order')) + 1;

        $step = PipelineStep::create($data);

        return $this->respond($req, 'Tahap pipeline berhasil ditambahkan!', $step);
    }

    public function updateStep(PipelineStepRequest $req, PipelineStep $step): JsonResponse|RedirectResponse
    {
        $data = $req->validated();
        $data['is_active'] = $req->boolean('is_active', $step->is_active);
        $step->update($data);

        return $this->respond($req, 'Tahap pipeline berhasil diperbarui!', $step->fresh());
    }

    public function destroyStep(Request $req, PipelineStep $step): JsonResponse|RedirectResponse
    {
        $step->delete();

        return $this->respond($req, 'Tahap pipeline berhasil dihapus!');
    }

    public function toggleStep(Request $req, PipelineStep $step): JsonResponse|RedirectResponse
    {
        $step->update(['is_active' => !$step->is_active]);

        return $this->respond($req, 'Status tampil tahap pipeline diperbarui!', $step->fresh());
    }

    public function reorderSteps(Request $req): JsonResponse|RedirectResponse
    {
        foreach ($req->input('order', []) as $index => $id) {
            PipelineStep::whereKey($id)->update(['sort_order' => $index + 1]);
        }

        return $this->respond($req, 'Urutan pipeline berhasil disimpan!');
    }

    // --- 4. PROJECTS ---
    public function storeProject(ProjectRequest $req): JsonResponse|RedirectResponse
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

        return $this->respond($req, $msg, $project->append('thumbnail_url'));
    }

    public function updateProject(ProjectRequest $req, Project $project): JsonResponse|RedirectResponse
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

        return $this->respond($req, 'Proyek berhasil diperbarui!', $project->fresh()->append('thumbnail_url'));
    }

    public function destroyProject(Request $req, Project $project): JsonResponse|RedirectResponse
    {
        if ($project->thumbnail_path) {
            Storage::disk('public')->delete($project->thumbnail_path);
        }
        $project->delete();

        return $this->respond($req, 'Proyek berhasil dihapus!');
    }

    public function toggleProject(Request $req, Project $project): JsonResponse|RedirectResponse
    {
        $project->update(['is_published' => !$project->is_published]);

        return $this->respond($req, 'Status publikasi proyek diperbarui!', $project->fresh());
    }

    public function reorderProjects(Request $req): JsonResponse|RedirectResponse
    {
        foreach ($req->input('order', []) as $index => $id) {
            Project::whereKey($id)->update(['sort_order' => $index + 1]);
        }

        return $this->respond($req, 'Urutan proyek berhasil disimpan!');
    }

    // --- 5. PROFIL STUDIO & IDENTITAS (site_settings) ---
    public function updateProfile(ProfileSettingRequest $req): JsonResponse|RedirectResponse
    {
        $data = $req->validated();
        unset($data['profile_avatar_file'], $data['remove_avatar']);

        $setting = SiteSetting::first() ?? new SiteSetting(SiteSetting::defaults());

        if ($req->boolean('remove_avatar')) {
            if ($setting->profile_avatar_path) {
                Storage::disk('public')->delete($setting->profile_avatar_path);
            }
            $data['profile_avatar_path'] = null;
        } elseif ($req->hasFile('profile_avatar_file')) {
            if ($setting->profile_avatar_path) {
                Storage::disk('public')->delete($setting->profile_avatar_path);
            }
            $data['profile_avatar_path'] = $req->file('profile_avatar_file')->store('profile', 'public');
        }

        $setting->fill($data);
        $setting->save();

        return $this->respond($req, 'Profil studio berhasil diperbarui!', $setting->fresh()->toProfileArray());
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
