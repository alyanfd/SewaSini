<?php

use App\Models\Kos;
use App\Models\Ulasan;
use App\Models\UlasanWebsite;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\KosController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PemilikDashboardController;
use App\Http\Controllers\PenyewaDashboardController;
use App\Http\Controllers\PengajuanSewaController;
use App\Http\Controllers\UlasanController;
use App\Http\Controllers\UlasanWebsiteController;

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminKosController;
use App\Http\Controllers\Admin\AdminPenggunaController;
use App\Http\Controllers\Admin\AdminPembayaranController;
use App\Http\Controllers\Admin\AdminPengajuanSewaController;
use App\Http\Controllers\Admin\AdminLaporanController;
use App\Http\Controllers\Admin\AdminUlasanController;


// ==================================================
// HALAMAN PUBLIK
// ==================================================

// HOME PUBLIK
Route::get('/', function () {
    $kos = Kos::latest()->take(4)->get();

    $ulasanWebsite = UlasanWebsite::with('user')
        ->latest()
        ->take(6)
        ->get();

    return view('home', compact('kos', 'ulasanWebsite'));
})->name('home.public');


// DAFTAR AKUN
Route::get('/daftar-akun', function () {
    return view('daftar-akun');
});

Route::post('/daftar-akun', [AuthController::class, 'register'])
    ->name('register');


// LOGIN PENGGUNA
Route::get('/login', function () {
    return view('login');
})->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');


// TENTANG KAMI
Route::get('/tentang-kami', function () {
    return view('tentang-kami');
})->name('tentang.kami');


// KONTAK
Route::get('/kontak', function () {
    return view('kontak');
})->name('kontak');


// DAFTAR KOS PUBLIK
Route::get('/daftar-kos', [KosController::class, 'daftar'])
    ->name('kos.public');


// DETAIL KOS
Route::get('/detail-kos/{id}', [KosController::class, 'show'])
    ->name('kos.show');


// ==================================================
// HALAMAN KHUSUS PENGGUNA LOGIN
// ==================================================

Route::middleware('auth')->group(function () {

    // ----------------------------------------------
    // DASHBOARD PENYEWA
    // ----------------------------------------------

    Route::get('/dashboard-penyewa', [
        PenyewaDashboardController::class,
        'index'
    ])->name('dashboard.penyewa');


    // PENGAJUAN SAYA
    Route::get('/pengajuan-saya', [
        PengajuanSewaController::class,
        'indexPenyewa'
    ])->name('pengajuan.penyewa');


    // PEMBAYARAN SAYA
    Route::get('/pembayaran-saya', [
        PenyewaDashboardController::class,
        'pembayaran'
    ])->name('pembayaran.penyewa');


    // FORM PEMBAYARAN
    Route::get('/pembayaran/{id}/form', [
        PembayaranController::class,
        'form'
    ])->name('pembayaran.form');


    // UPLOAD BUKTI PEMBAYARAN
    Route::post('/pembayaran/{id}/upload', [
        PembayaranController::class,
        'upload'
    ])->name('pembayaran.upload');


    // ----------------------------------------------
    // PROFIL PENGGUNA
    // ----------------------------------------------

    Route::get('/edit-profile', [
        ProfileController::class,
        'edit'
    ])->name('profile.edit');

    Route::put('/edit-profile', [
        ProfileController::class,
        'update'
    ])->name('profile.update');


    // ----------------------------------------------
    // HOME PEMILIK
    // ----------------------------------------------

    Route::get('/home-pemilik', function () {
        $kos = Kos::latest()->take(4)->get();

        return view('home-pemilik', compact('kos'));
    })->name('home.pemilik');


    // ----------------------------------------------
    // DASHBOARD PEMILIK
    // ----------------------------------------------

    Route::get('/dashboard-pemilik', [
        PemilikDashboardController::class,
        'index'
    ])->name('dashboard.pemilik');


    // ----------------------------------------------
    // KELOLA KOS PEMILIK
    // ----------------------------------------------

    // DAFTAR KOS SAYA
    Route::get('/kos-saya', [
        KosController::class,
        'index'
    ])->name('kos.index');


    // FORM DAFTARKAN KOS
    Route::get('/daftarkan-kos', [
        KosController::class,
        'create'
    ])->name('kos.create');


    // SIMPAN KOS
    Route::post('/kos-saya/tambah', [
        KosController::class,
        'store'
    ])->name('kos.store');


    // FORM EDIT KOS (dibuka saat card kos diklik)
    Route::get('/kelola-kos/{kos}/edit', [
        KosController::class,
        'edit'
    ])->name('kos.edit');


    // SIMPAN PERUBAHAN KOS
    Route::put('/kelola-kos/{kos}', [
        KosController::class,
        'update'
    ])->name('kos.update');


    // PENGAMAN: jika masih ada kode lama yang memanggil route('kelola.kos'),
    // arahkan ke halaman Kelola Kos. Boleh dihapus setelah semua
    // 'kelola.kos' di project diganti menjadi 'kos.index'.
    Route::get('/kelola-kos', function () {
        return redirect()->route('kos.index');
    })->name('kelola.kos');


    // ----------------------------------------------
    // PENGAJUAN SEWA
    // ----------------------------------------------

    // FORM PENGAJUAN SEWA
    Route::get('/pengajuan-sewa/{id}', [
        PengajuanSewaController::class,
        'create'
    ])->name('pengajuan.create');


    // SIMPAN PENGAJUAN SEWA
    Route::post('/pengajuan-sewa/{id}', [
        PengajuanSewaController::class,
        'store'
    ])->name('pengajuan.store');


    // DAFTAR PENGAJUAN SEWA MILIK PEMILIK
    Route::get('/pengajuan-sewa-pemilik', [
        PengajuanSewaController::class,
        'indexPemilik'
    ])->name('pengajuan.pemilik');


    // SETUJUI PENGAJUAN
    Route::patch('/pengajuan-sewa-pemilik/{id}/setujui', [
        PengajuanSewaController::class,
        'setujui'
    ])->name('pengajuan.setujui');


    // TOLAK PENGAJUAN
    Route::patch('/pengajuan-sewa-pemilik/{id}/tolak', [
        PengajuanSewaController::class,
        'tolak'
    ])->name('pengajuan.tolak');


    // ----------------------------------------------
    // ULASAN KOS
    // ----------------------------------------------

    // MEMBUKA FORM ULASAN
    Route::get('/detail-kos/{id}/tulis-ulasan', function ($id) {
        $kos = Kos::findOrFail($id);

        return redirect()->route('kos.show', $kos->id)
            ->with('buka_form_ulasan', true)
            ->withFragment('form-ulasan');
    })->name('ulasan.create');


    // MENYIMPAN ULASAN KOS
    Route::post('/detail-kos/{id}/ulasan', [
        UlasanController::class,
        'store'
    ])->name('ulasan.store');


    // ----------------------------------------------
    // HALAMAN ULASAN PEMILIK
    // ----------------------------------------------

    Route::get('/ulasan-pemilik', function () {

        // Mengambil akun yang sedang login
        $user = Auth::user();

        // Memastikan akun adalah pemilik
        abort_unless($user && $user->jenis_akun === 'pemilik', 403);

        // Mengambil ulasan dari seluruh kos milik pemilik
        $queryUlasan = Ulasan::with(['penyewa', 'kos'])
            ->whereHas('kos', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            });

        // Mengambil seluruh ulasan terbaru
        $ulasanTerbaru = (clone $queryUlasan)
            ->latest()
            ->get();

        // Menyiapkan nama penyewa dan nama kos
        $ulasanTerbaru->each(function ($ulasan) {
            $ulasan->nama_penyewa = $ulasan->penyewa->name ?? 'Penghuni';
            $ulasan->nama_kos = $ulasan->kos->nama_kos ?? 'Kos';
        });

        // Menghitung jumlah ulasan
        $jumlahUlasan = $ulasanTerbaru->count();

        // Menghitung rata-rata rating
        $ratingRataRata = $jumlahUlasan > 0
            ? $ulasanTerbaru->avg('rating')
            : 0;

        // Menghitung ulasan yang belum dibalas
        $jumlahBelumDibalas = $ulasanTerbaru
            ->filter(function ($ulasan) {
                return empty($ulasan->balasan);
            })
            ->count();

        return view('ulasan-pemilik', compact(
            'user',
            'ulasanTerbaru',
            'jumlahUlasan',
            'ratingRataRata',
            'jumlahBelumDibalas'
        ));

    })->name('ulasan.pemilik');


    // ----------------------------------------------
    // KEUANGAN PEMILIK
    // ----------------------------------------------

    // HALAMAN KEUANGAN
    Route::get('/keuangan-pemilik', [
        PembayaranController::class,
        'keuangan'
    ])->name('keuangan.pemilik');


    // SIMPAN REKENING PEMILIK
    Route::post('/keuangan-pemilik/rekening', [
        PembayaranController::class,
        'simpanRekening'
    ])->name('rekening.pemilik.simpan');


    // KONFIRMASI PEMBAYARAN
    Route::patch('/keuangan-pemilik/{id}/konfirmasi', [
        PembayaranController::class,
        'konfirmasi'
    ])->name('pembayaran.konfirmasi');


    // TOLAK PEMBAYARAN
    Route::patch('/keuangan-pemilik/{id}/tolak', [
        PembayaranController::class,
        'tolak'
    ])->name('pembayaran.tolak');


    // ----------------------------------------------
    // ULASAN WEBSITE
    // ----------------------------------------------

    Route::post('/ulasan-website', [
        UlasanWebsiteController::class,
        'store'
    ])->name('ulasan.website.store');

});


// ==================================================
// LOGOUT PENGGUNA
// ==================================================

Route::post('/logout', [
    AuthController::class,
    'logout'
])->name('logout');


// ==================================================
// HALAMAN KHUSUS ADMIN
// ==================================================


// ----------------------------------------------
// LOGIN ADMIN
// ----------------------------------------------

Route::prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/login', [
            AdminAuthController::class,
            'showLogin'
        ])->name('login');

        Route::post('/login', [
            AdminAuthController::class,
            'login'
        ])->name('login.process');

    });


// ----------------------------------------------
// HALAMAN ADMIN SETELAH LOGIN
// ----------------------------------------------

Route::prefix('admin')
    ->name('admin.')
    ->middleware('admin')
    ->group(function () {

        // ------------------------------------------
        // DASHBOARD ADMIN
        // ------------------------------------------

        Route::get('/dashboard', function () {

            $totalKos = Kos::count();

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

            $kosTerbaru = Kos::latest()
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


        // ------------------------------------------
        // KELOLA KOS ADMIN
        // ------------------------------------------

        Route::get('/kelola-kos', [
            AdminKosController::class,
            'index'
        ])->name('kos.index');


        // ------------------------------------------
        // KELOLA PENGGUNA ADMIN
        // ------------------------------------------

        Route::get('/kelola-pengguna', [
            AdminPenggunaController::class,
            'index'
        ])->name('pengguna.index');


        // ------------------------------------------
        // KELOLA ULASAN ADMIN
        // ------------------------------------------

        Route::get('/ulasan', [
            AdminUlasanController::class,
            'index'
        ])->name('ulasan.index');


        // ------------------------------------------
        // KELOLA PEMBAYARAN ADMIN
        // ------------------------------------------

        Route::get('/pembayaran', [
            AdminPembayaranController::class,
            'index'
        ])->name('pembayaran.index');


        // ------------------------------------------
        // LAPORAN ADMIN
        // ------------------------------------------

        Route::get('/laporan', [
            AdminLaporanController::class,
            'index'
        ])->name('laporan.index');


        // ------------------------------------------
        // KELOLA PENGAJUAN SEWA ADMIN
        // ------------------------------------------

        Route::get('/pengajuan-sewa', [
            AdminPengajuanSewaController::class,
            'index'
        ])->name('pengajuan.index');


        // ------------------------------------------
        // DAFTAR AKUN ADMIN
        // ------------------------------------------

        Route::get('/daftar-akun', [
            AdminAuthController::class,
            'showRegister'
        ])->name('register');

        Route::post('/daftar-akun', [
            AdminAuthController::class,
            'register'
        ])->name('register.process');


        // ------------------------------------------
        // LOGOUT ADMIN
        // ------------------------------------------

        Route::post('/logout', [
            AdminAuthController::class,
            'logout'
        ])->name('logout');

    });