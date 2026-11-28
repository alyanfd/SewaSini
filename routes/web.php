
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\KosController;
use App\Http\Controllers\PemilikDashboardController;

// ===============================
// HALAMAN PUBLIK
// ===============================

Route::get('/', function () {
    return view('home');
})->name('home.public');

Route::get('/daftar-akun', function () {
    return view('daftar-akun');
});

Route::post('/daftar-akun', [AuthController::class, 'register'])
    ->name('register');

Route::get('/login', function () {
    return view('login');
});

Route::get('/home-pemilik', function () {
    return view('home-pemilik');
})->name('home.pemilik');


// ===============================
// HALAMAN KHUSUS PEMILIK KOS
// ===============================

Route::middleware('auth')->group(function () {

    // Dashboard Pemilik
    Route::get('/dashboard-pemilik', [PemilikDashboardController::class, 'index'])
        ->name('dashboard.pemilik');

    // Edit Profil
    Route::get('/edit-profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::put('/edit-profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    // Halaman Kos Saya
    Route::get('/kos-saya', [KosController::class, 'index'])
        ->name('kos.index');

    // Halaman Form Daftarkan Kos
    Route::get('/daftarkan-kos', [KosController::class, 'create'])
        ->name('kos.create');

    // Proses Simpan Kos
    Route::post('/kos-saya/tambah', [KosController::class, 'store'])
        ->name('kos.store');
});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');
// HALAMAN PUBLIK DAFTAR KOS
Route::get('/daftar-kos', [KosController::class, 'daftar'])
    ->name('kos.public');

Route::get('/detail-kos/{id}', [KosController::class, 'show'])
    ->name('kos.show');
Route::get('/daftar-kos', [KosController::class, 'daftar'])
    ->name('kos.public');

Route::get('/detail-kos/{id}', [KosController::class, 'show'])
    ->name('kos.show');
Route::get('/tentang-kami', function () {
    return view('tentang-kami');
})->name('tentang.kami');

Route::get('/kontak', function () {
    return view('kontak');
})->name('kontak');