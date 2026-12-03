<?php

namespace App\Http\Controllers;

use App\Http\Requests\Asset3dRequest;
use App\Models\Asset3d;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class AssetController extends Controller
{
    public function store(Asset3dRequest $req): RedirectResponse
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

        Asset3d::create($data);

        return back()->with('success', 'Aset 3D berhasil ditambahkan!');
    }

    public function update(Asset3dRequest $req, Asset3d $asset): RedirectResponse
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

        return back()->with('success', 'Aset 3D berhasil diperbarui!');
    }

    public function destroy(Asset3d $asset): RedirectResponse
    {
        if ($asset->image_path) {
            Storage::disk('public')->delete($asset->image_path);
        }
        $asset->delete();

        return back()->with('success', 'Aset 3D berhasil dihapus!');
    }

    public function toggle(Asset3d $asset): RedirectResponse
    {
        $asset->update(['is_active' => !$asset->is_active]);

        return back()->with('success', 'Status tampil aset 3D diperbarui!');
    }
}
