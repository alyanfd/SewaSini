<?php

namespace App\Http\Controllers;

use App\Models\PengajuanSewa;
use App\Models\Kos;
use Illuminate\Support\Facades\Auth;

class PemilikDashboardController extends Controller
{
    public function index()
    {
        // Mengambil akun yang sedang login
        $user = Auth::user();

        // Pastikan akun yang masuk adalah pemilik kos
        abort_unless($user && $user->jenis_akun === 'pemilik', 403);

        // Mengambil seluruh kos milik pemilik yang sedang login
        $kos = Kos::where('user_id', $user->id)
                    ->latest()
                    ->get();

        // Ringkasan data kos
        $totalKos = $kos->count();

        $totalKamar = $kos->sum('jumlah_kamar');

        $kamarTersedia = $kos->sum('kamar_tersedia');

        $kamarTerisi = max(0, $totalKamar - $kamarTersedia);


        // Mengambil 5 pengajuan terbaru dari seluruh kos milik pemilik
        $pengajuanTerbaru = PengajuanSewa::with(['user', 'kos'])
            ->whereHas('kos', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->latest()
            ->take(5)
            ->get();

        // Menghitung seluruh pengajuan yang masih menunggu
        $jumlahPengajuanMenunggu = PengajuanSewa::where('status', 'menunggu')
            ->whereHas('kos', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->count();


        // Data pendapatan sementara
        $pendapatanBulanIni = 0;


        // Data ulasan sementara
        $ulasanTerbaru = collect();
        $ratingRataRata = 0;
        $jumlahUlasan = 0;


        // Mengirim data ke halaman dashboard pemilik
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
