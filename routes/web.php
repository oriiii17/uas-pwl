<?php

use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PeralatanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TransaksiPeminjamanController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::get('/dashboard', fn () => view('dashboard'))
    ->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('peralatan', [PeralatanController::class, 'index'])->name('peralatan.index');

    Route::get('transaksi', [TransaksiPeminjamanController::class, 'index'])->name('transaksi.index');
    Route::get('transaksi/create', [TransaksiPeminjamanController::class, 'create'])->name('transaksi.create');
    Route::post('transaksi', [TransaksiPeminjamanController::class, 'store'])->name('transaksi.store');
    Route::patch('transaksi/{transaksi}/kembalikan', [TransaksiPeminjamanController::class, 'kembalikan'])->name('transaksi.kembalikan');

    Route::middleware('role:admin')->group(function () {
        Route::resource('peralatan', PeralatanController::class)
            ->except(['index', 'show'])
            ->parameters(['peralatan' => 'peralatan']);

        Route::delete('transaksi/{transaksi}', [TransaksiPeminjamanController::class, 'destroy'])->name('transaksi.destroy');
        Route::get('laporan/transaksi', [LaporanController::class, 'transaksi'])->name('laporan.transaksi');
    });
});

require __DIR__.'/auth.php';