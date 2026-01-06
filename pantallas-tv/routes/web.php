<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\BranchController;
use App\Http\Controllers\Admin\VideoController;
use App\Http\Controllers\Admin\BranchVideoController;
use App\Http\Controllers\Admin\BranchEventController;
use App\Http\Controllers\Admin\ScreenEventController;
use App\Models\Branch;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});



/**
 * Dashboard (vista)
 */
Route::get('/dashboard', function () {
    $branches = Branch::with('lastVideo')->orderBy('id','desc')->get();
    return view('dashboard', compact('branches'));
})->middleware(['auth', 'verified'])->name('dashboard');

/**
 * Dashboard status (JSON) para refrescar cada 3s
 */
Route::get('/dashboard/status', function () {
    $branches = Branch::with('lastVideo')->orderBy('id', 'desc')->get();

    // criterio "online": última señal dentro de 45s (ajusta si quieres)
    $onlineWindowSeconds = 45;

    $payload = $branches->map(function ($b) use ($onlineWindowSeconds) {
        $lastSeen = $b->last_seen_at;
        $online = $lastSeen ? $lastSeen->gt(now()->subSeconds($onlineWindowSeconds)) : false;

        // uptime aproximado: now - first_seen_at si está online
        $approxSeconds = 0;
        if ($online && $b->first_seen_at) {
            $approxSeconds = now()->diffInSeconds($b->first_seen_at);
        }

        return [
            'id' => $b->id,
            'code' => $b->code,
            'name' => $b->name,
            'online' => $online,
            'approx_seconds' => $approxSeconds,
            'first_seen_at' => $b->first_seen_at?->format('Y-m-d H:i:s'),
            'last_seen_at' => $b->last_seen_at?->format('Y-m-d H:i:s'),
            'last_offline_at' => $b->last_offline_at?->format('Y-m-d H:i:s'),
            'last_video_name' => $b->lastVideo?->name,
            'player_url' => url('/s/'.$b->code),
        ];
    });

    return response()->json([
        'updated_at' => now()->format('Y-m-d H:i:s'),
        'branches' => $payload,
    ]);
})->middleware(['auth', 'verified'])->name('dashboard.status');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::resource('branches', BranchController::class)->except(['show']);
        Route::resource('videos', VideoController::class)->except(['show']);

        // playlist por sucursal (asignación)
        Route::get('branches/{branch}/playlist', [BranchVideoController::class, 'edit'])->name('branches.playlist.edit');
        Route::put('branches/{branch}/playlist', [BranchVideoController::class, 'update'])->name('branches.playlist.update');

        // eventos por sucursal (si lo sigues usando)
        Route::get('branches/{branch}/events', [BranchEventController::class, 'index'])->name('branches.events.index');

        // recarga por sucursal
        Route::post('branches/{branch}/force-reload', [BranchController::class, 'forceReload'])->name('branches.force_reload');

        // ✅ recarga global
        Route::post('branches/force-reload-all', [BranchController::class, 'forceReloadAll'])->name('branches.force_reload_all');

        // ✅ Eventos globales (nuevo en menú)
        Route::get('events', [ScreenEventController::class, 'index'])->name('events.index');


    });
});

// Vista pública (SIN login)
Route::get('/s/{code}', function (string $code) {
    $branch = Branch::where('code', $code)
        ->where('is_active', true)
        ->firstOrFail();

    return view('player', ['code' => $branch->code]);
})->where('code', '[A-Za-z0-9_\-]+');

require __DIR__.'/auth.php';
