<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Branch;

class PlaylistController extends Controller
{
    public function show(string $code)
    {
        $branch = Branch::where('code', $code)
            ->where('is_active', true)
            ->firstOrFail();

        $videos = $branch->videos()
            ->where('videos.is_active', true)
            ->wherePivot('is_active', true)
            ->get()
            ->map(function ($v) {
                return [
                    'id' => $v->id,
                    'name' => $v->name,
                    'url' => $v->public_url,
                    'order' => (int) $v->pivot->sort_order,
                ];
            })
            ->sortBy('order')
            ->values();

        return response()->json([
            'branch' => [
                'code' => $branch->code,
                'name' => $branch->name,
            ],
            'playlist_version' => (int) ($branch->playlist_version ?? 1),
            'reload_version' => (int) ($branch->reload_version ?? 1),
            'videos' => $videos,
        ]);
    }
}
