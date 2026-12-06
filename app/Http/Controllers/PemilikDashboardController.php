<?php

namespace App\Http\Controllers;

use App\Models\PengajuanSewa;
use App\Models\Kos;
use App\Models\Ulasan;
use Illuminate\Support\Facades\Auth;

class PemilikDashboardController extends Controller
{
    public function index()
    {
        // Mengambil akun yang sedang login
        $user = Auth::user();

        // Memastikan akun yang masuk adalah pemilik kos
        abort_unless($user && $user->jenis_akun === 'pemilik', 403);

        // ==========================================
        // DATA ULASAN
        // ==========================================

        // Mengambil ulasan dari seluruh kos milik pemilik
        $queryUlasan = Ulasan::with(['penyewa', 'kos'])
            ->whereHas('kos', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            });

        // Mengambil 5 ulasan terbaru
        $ulasanTerbaru = (clone $queryUlasan)
            ->latest()
            ->take(5)
            ->get();

        // Menghitung jumlah seluruh ulasan
        $jumlahUlasan = (clone $queryUlasan)->count();

        // Menghitung rata-rata rating
        $ratingRataRata = (clone $queryUlasan)->avg('rating') ?? 0;


        // ==========================================
        // DATA KOS MILIK PEMILIK
        // ==========================================

        // Mengambil seluruh kos milik pemilik yang login
        $kos = Kos::where('user_id', $user->id)
            ->latest()
            ->get();

        // Menghitung ringkasan data kos
        $totalKos = $kos->count();

        $totalKamar = $kos->sum('jumlah_kamar');

        $kamarTersedia = $kos->sum('kamar_tersedia');

        $kamarTerisi = max(0, $totalKamar - $kamarTersedia);


        // ==========================================
        // DATA PENGAJUAN SEWA
        // ==========================================

        // Mengambil 5 pengajuan terbaru dari seluruh kos
        $pengajuanTerbaru = PengajuanSewa::with(['user', 'kos'])
            ->whereHas('kos', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->latest()
            ->take(5)
            ->get();

        // Menghitung pengajuan yang masih menunggu
        $jumlahPengajuanMenunggu = PengajuanSewa::where('status', 'menunggu')
            ->whereHas('kos', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->count();


        // ==========================================
        // DATA PENDAPATAN
        // ==========================================

        // Pendapatan sementara
        $pendapatanBulanIni = 0;


        // ==========================================
        // MENGIRIM DATA KE DASHBOARD
        // ==========================================

        return view('dashboard-pemilik', compact(
            'user',
            'kos',
            'totalKos',
            'totalKamar',
            'kamarTersedia',
            'kamarTerisi',
            'pengajuanTerbaru',
            'jumlahPengajuanMenunggu',
            'pendapatanBulanIni',
            'ulasanTerbaru',
            'ratingRataRata',
            'jumlahUlasan'
        ));
    }
}
