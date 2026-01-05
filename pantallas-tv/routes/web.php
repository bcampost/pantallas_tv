<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\BranchController;
use App\Http\Controllers\Admin\VideoController;
use App\Http\Controllers\Admin\BranchVideoController;
use App\Http\Controllers\Admin\BranchEventController;

use App\Models\Branch;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $branches = Branch::with('lastVideo')->orderBy('id','desc')->get();
    return view('dashboard', compact('branches'));
})->middleware(['auth', 'verified'])->name('dashboard');

/**
 * Endpoint JSON para refrescar la tabla del dashboard cada 3 segundos
 */
Route::get('/dashboard/status', function () {
    $thresholdSeconds = 90;

    $branches = Branch::with('lastVideo')->orderBy('id','desc')->get();

    $data = $branches->map(function ($b) use ($thresholdSeconds) {
        $online = $b->last_seen_at && $b->last_seen_at->gt(now()->subSeconds($thresholdSeconds));

        $base = (int) ($b->total_online_seconds ?? 0);
        $extra = ($online && $b->last_online_started_at)
            ? $b->last_online_started_at->diffInSeconds(now())
            : 0;

        return [
            'id' => $b->id,
            'code' => $b->code,
            'name' => $b->name,
            'online' => (bool) $online,
            'approx_seconds' => $base + $extra,
            'first_seen_at' => $b->first_seen_at?->toDateTimeString(),
            'last_seen_at' => $b->last_seen_at?->toDateTimeString(),
            'last_offline_at' => $b->last_offline_at?->toDateTimeString(),
            'last_video_name' => $b->lastVideo?->name,
            'player_url' => url('/s/'.$b->code),
        ];
    });

    return response()->json([
        'updated_at' => now()->toDateTimeString(),
        'branches' => $data,
    ]);
})->middleware(['auth', 'verified'])->name('dashboard.status');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::resource('branches', BranchController::class)->except(['show']);
        Route::resource('videos', VideoController::class)->except(['show']);

        Route::get('branches/{branch}/playlist', [BranchVideoController::class, 'edit'])
            ->name('branches.playlist.edit');

        Route::put('branches/{branch}/playlist', [BranchVideoController::class, 'update'])
            ->name('branches.playlist.update');

        Route::get('branches/{branch}/events', [BranchEventController::class, 'index'])
            ->name('branches.events.index');

        Route::post('branches/{branch}/force-reload', [BranchController::class, 'forceReload'])
            ->name('branches.force_reload');
    });
});

// Vista pública (SIN login) por CODE
Route::get('/s/{code}', function (string $code) {
    $branch = Branch::where('code', $code)
        ->where('is_active', true)
        ->firstOrFail();

    return view('player', ['code' => $branch->code]);
})->where('code', '[A-Za-z0-9_\-]+');

require __DIR__.'/auth.php';
