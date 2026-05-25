<?php

use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard Guru
    Route::get('/dashboard', [AbsensiController::class, 'dashboard'])->name('dashboard');

    // Absensi
    Route::get('/absensi', [AbsensiController::class, 'index'])->name('absensi.index');
    Route::post('/absensi/masuk', [AbsensiController::class, 'absenMasuk'])->name('absensi.masuk');
    Route::post('/absensi/pulang', [AbsensiController::class, 'absenPulang'])->name('absensi.pulang');
    Route::get('/riwayat', [AbsensiController::class, 'riwayat'])->name('riwayat');
    Route::get('/jadwal-saya', [AbsensiController::class, 'jadwalSaya'])->name('jadwal.saya');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
});


Route::get('/cek-waktu', function () {
    return [
        'waktu_server_sekarang' => now()->format('Y-m-d H:i:s'),
        'jam_sekarang' => now()->format('H:i:s'),
        'timezone' => config('app.timezone'),
        'absensi_mulai' => '06:00',
        'absensi_akhir' => '09:00',
        'bisa_absen' => now()->between(
            now()->setTime(6, 0),
            now()->setTime(9, 0)
        )
    ];
});

require __DIR__ . '/auth.php';
