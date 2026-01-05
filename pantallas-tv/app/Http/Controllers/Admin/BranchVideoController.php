<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Video;
use Illuminate\Http\Request;

class BranchVideoController extends Controller
{
    public function edit(Branch $branch)
    {
        $videos = Video::orderBy('name')->get();

        // videos asignados con pivot
        $assigned = $branch->videos()->get()->keyBy('id');

        return view('admin.branches.playlist', compact('branch', 'videos', 'assigned'));
    }

    public function update(Request $request, Branch $branch)
    {
        $data = $request->validate([
            'videos' => ['array'],
            'videos.*.id' => ['required', 'integer', 'exists:videos,id'],
            'videos.*.sort_order' => ['required', 'integer', 'min:0'],
            'videos.*.is_active' => ['nullable', 'boolean'],
        ]);

        $syncData = [];

        foreach (($data['videos'] ?? []) as $row) {
            $syncData[$row['id']] = [
                'sort_order' => (int)$row['sort_order'],
                'is_active' => (bool)($row['is_active'] ?? false),
            ];
        }

        // Reemplaza asignaciones por lo enviado
        $branch->videos()->sync($syncData);

        $branch->playlist_version = $branch->playlist_version + 1;
        $branch->save();

        return redirect()->route('admin.branches.playlist.edit', $branch)
            ->with('success', 'Playlist guardada correctamente.');

    }
}
