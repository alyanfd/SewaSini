
<?php
use App\Models\Kos;
use App\Http\Controllers\PenyewaDashboardController;
use App\Http\Controllers\PengajuanSewaController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\KosController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PemilikDashboardController;
use App\Http\Controllers\Admin\AdminAuthController;

// ===============================
// HALAMAN PUBLIK
// ===============================
// Home Publik
Route::get('/', function () {
    $kos = Kos::latest()->take(4)->get();

    return view('home', compact('kos'));
})->name('home.public');


// Daftar Akun
Route::get('/daftar-akun', function () {
    return view('daftar-akun');
});

Route::post('/daftar-akun', [AuthController::class, 'register'])
    ->name('register');

// Login
Route::get('/login', function () {
    return view('login');
})->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');


// Tentang Kami
Route::get('/tentang-kami', function () {
    return view('tentang-kami');
})->name('tentang.kami');

// Kontak
Route::get('/kontak', function () {
    return view('kontak');
})->name('kontak');

// Daftar Kos Publik
Route::get('/daftar-kos', [KosController::class, 'daftar'])
    ->name('kos.public');

// Detail Kos
Route::get('/detail-kos/{id}', [KosController::class, 'show'])
    ->name('kos.show');


// ===============================
// HALAMAN KHUSUS PENGGUNA LOGIN
// ===============================

Route::middleware('auth')->group(function () {
    Route::get('/dashboard-penyewa', [PenyewaDashboardController::class, 'index'])
    ->name('dashboard.penyewa');
    Route::get('/pengajuan-saya', [PengajuanSewaController::class, 'indexPenyewa'])
    ->name('pengajuan.penyewa');
    Route::get('/pembayaran-saya', [PenyewaDashboardController::class, 'pembayaran'])
    ->name('pembayaran.penyewa');
    Route::get('/edit-profile', [ProfileController::class, 'edit'])
    ->name('profile.edit');
// PEMBAYARAN PENYEWA
Route::get('/pembayaran-saya', [
    PenyewaDashboardController::class,
    'pembayaran'
])->name('pembayaran.penyewa');

Route::get('/pembayaran/{id}/form', [
    PembayaranController::class,
    'form'
])->name('pembayaran.form');

Route::post('/pembayaran/{id}/upload', [
    PembayaranController::class,
    'upload'
])->name('pembayaran.upload');


// KEUANGAN PEMILIK
Route::get('/keuangan-pemilik', [
    PembayaranController::class,
    'keuangan'
])->name('keuangan.pemilik');

Route::post('/keuangan-pemilik/rekening', [
    PembayaranController::class,
    'simpanRekening'
])->name('rekening.pemilik.simpan');

Route::patch('/keuangan-pemilik/{id}/konfirmasi', [
    PembayaranController::class,
    'konfirmasi'
])->name('pembayaran.konfirmasi');

Route::patch('/keuangan-pemilik/{id}/tolak', [
    PembayaranController::class,
    'tolak'
])->name('pembayaran.tolak');
Route::put('/edit-profile', [ProfileController::class, 'update'])
    ->name('profile.update');
    // Home Pemilik
    Route::get('/home-pemilik', function () {
        $kos = Kos::latest()->take(4)->get();

        return view('home-pemilik', compact('kos'));
    })->name('home.pemilik');
    // Dashboard Pemilik
    Route::get('/dashboard-pemilik', [PemilikDashboardController::class, 'index'])
    ->name('dashboard.pemilik');

    // Edit Profil
    Route::get('/edit-profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::put('/edit-profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    // Kos Saya
    Route::get('/kos-saya', [KosController::class, 'index'])
        ->name('kos.index');

    // Form Daftarkan Kos
    Route::get('/daftarkan-kos', [KosController::class, 'create'])
        ->name('kos.create');

    // Simpan Kos
    Route::post('/kos-saya/tambah', [KosController::class, 'store'])
        ->name('kos.store');
    // Kembali ke detail kos untuk menulis ulasan
    Route::get('/detail-kos/{id}/tulis-ulasan', function ($id) {
        $kos = \App\Models\Kos::findOrFail($id);

        return redirect()->route('kos.show', $kos->id)
            ->with('buka_form_ulasan', true)
            ->withFragment('form-ulasan');
    })->name('ulasan.create');
    // PENGAJUAN SEWA
    Route::get('/pengajuan-sewa/{id}', [PengajuanSewaController::class, 'create'])
        ->name('pengajuan.create');

    Route::post('/pengajuan-sewa/{id}', [PengajuanSewaController::class, 'store'])
        ->name('pengajuan.store');

    Route::get('/ulasan-pemilik', function () {
    abort_unless(auth()->user()->jenis_akun === 'pemilik', 403);

        return view('ulasan-pemilik');
    })->name('ulasan.pemilik');
// PENGELOLAAN PENGAJUAN SEWA OLEH PEMILIK
Route::get('/pengajuan-sewa-pemilik', [
    PengajuanSewaController::class,
    'indexPemilik'
])->name('pengajuan.pemilik');

Route::patch('/pengajuan-sewa-pemilik/{id}/setujui', [
    PengajuanSewaController::class,
    'setujui'
])->name('pengajuan.setujui');

Route::patch('/pengajuan-sewa-pemilik/{id}/tolak', [
    PengajuanSewaController::class,
    'tolak'
])->name('pengajuan.tolak');
});


// ===============================
// LOGOUT
// ===============================

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

// ======================================
// HALAMAN KHUSUS ADMIN
// ======================================

// Login Admin
Route::prefix('admin')->name('admin.')->group(function () {

    Route::get('/login', [AdminAuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AdminAuthController::class, 'login'])
        ->name('login.process');

});

// Halaman khusus admin yang sudah login
Route::prefix('admin')
    ->name('admin.')
    ->middleware('admin')
    ->group(function () {

        Route::get('/dashboard', function () {
            $totalKos = \App\Models\Kos::count();

            $totalPengguna = \App\Models\User::whereIn(
                'jenis_akun',
                ['pemilik', 'penyewa']
            )->count();

            $totalPemilik = \App\Models\User::where(
                'jenis_akun',
                'pemilik'
            )->count();

            $totalPenyewa = \App\Models\User::where(
                'jenis_akun',
                'penyewa'
            )->count();

            $kosTerbaru = \App\Models\Kos::latest()
                ->take(5)
                ->get();

            return view('admin.dashboard', compact(
                'totalKos',
                'totalPengguna',
                'totalPemilik',
                'totalPenyewa',
                'kosTerbaru'
            ));
        })->name('dashboard');

        Route::get('/daftar-akun', [AdminAuthController::class, 'showRegister'])
            ->name('register');

        Route::post('/daftar-akun', [AdminAuthController::class, 'register'])
            ->name('register.process');

        Route::post('/logout', [AdminAuthController::class, 'logout'])
            ->name('logout');
    });