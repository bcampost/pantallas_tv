<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use Illuminate\Http\Request;

class PlaylistController extends Controller
{
    public function show(string $token)
    {
        $branch = Branch::where('token', $token)->where('is_active', true)->firstOrFail();

        $videos = $branch->videos()
            ->where('videos.is_active', true)
            ->wherePivot('is_active', true)
            ->get()
            ->map(function ($v) {
                return [
                    'id' => $v->id,
                    'name' => $v->name,
                    'url' => $v->public_url,
                    'order' => $v->pivot->sort_order,
                ];
            })
            ->values();

        return response()->json([
            'branch' => [
                'code' => $branch->code,
                'name' => $branch->name,
            ],
            'updated_at' => now()->toIso8601String(),
            'videos' => $videos,
        ]);
    }
}
