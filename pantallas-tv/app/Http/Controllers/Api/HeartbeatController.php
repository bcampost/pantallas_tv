<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\ScreenEvent;
use Illuminate\Http\Request;

class HeartbeatController extends Controller
{
    public function store(Request $request, string $code)
    {
        $branch = Branch::where('code', $code)->firstOrFail();

        $data = $request->validate([
            'video_id' => ['nullable', 'integer', 'exists:videos,id'],
            'error' => ['nullable', 'string', 'max:2000'],
            'state' => ['nullable', 'string', 'max:50'], // playing/ended/error/alive
        ]);

        $state = $data['state'] ?? 'alive';
        $videoId = $data['video_id'] ?? null;
        $error = $data['error'] ?? null;

        $now = now();

        // Umbral: si pasa más de esto sin señal, consideramos que se "desconectó"
        // (Debe empatar con lo que usas en admin: 90s)
        $offlineThresholdSeconds = 90;

        $prevLastSeen = $branch->last_seen_at; // Carbon|null

        // Primera vez que vemos esta sucursal
        if (!$branch->first_seen_at) {
            $branch->first_seen_at = $now;
        }

        // ¿Viene de estar "offline" y ahora vuelve? (gap grande)
        $cameFromOffline = false;
        if ($prevLastSeen) {
            $cameFromOffline = $prevLastSeen->lte($now->copy()->subSeconds($offlineThresholdSeconds));
        } else {
            // si no había last_seen_at, es arranque
            $cameFromOffline = true;
        }

        // Si viene de offline, cerramos la sesión anterior (si existe) y abrimos una nueva
        if ($cameFromOffline) {
            // cerrar sesión anterior: sumamos desde last_online_started_at hasta prevLastSeen
            if ($prevLastSeen && $branch->last_online_started_at) {
                $sessionSeconds = $branch->last_online_started_at->diffInSeconds($prevLastSeen);
                $branch->total_online_seconds = (int)($branch->total_online_seconds ?? 0) + (int)$sessionSeconds;

                // aproximamos la "última desconexión" como la última señal real
                $branch->last_offline_at = $prevLastSeen;
            }

            // nueva sesión online inicia ahora
            $branch->last_online_started_at = $now;
        } else {
            // Si por alguna razón no está seteado, lo inicializamos
            if (!$branch->last_online_started_at) {
                $branch->last_online_started_at = $now;
            }
        }

        // Status general de la pantalla
        $branch->last_seen_at = $now;
        $branch->last_seen_ip = $request->ip();
        $branch->last_user_agent = substr((string) $request->userAgent(), 0, 2000);

        if ($videoId) {
            $branch->last_video_id = $videoId;
        }

        if (!empty($error)) {
            $branch->last_error = $error;
        }

        $branch->save();

        // Log: NO guardamos "alive" para no llenar la DB
        if ($state !== 'alive') {
            ScreenEvent::create([
                'branch_id' => $branch->id,
                'video_id' => $videoId,
                'event_type' => $state,
                'message' => $error ?: null,
                'meta' => [
                    'ip' => $request->ip(),
                    'ua' => substr((string)$request->userAgent(), 0, 255),
                ],
            ]);
        }

        return response()->json([
            'ok' => true,
            'playlist_version' => (int) ($branch->playlist_version ?? 1),
            'reload_version' => (int) ($branch->reload_version ?? 1),
        ]);
    }
}
