<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Kos;

class PemilikDashboardController extends Controller
{
    public function index()
    {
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

        // Data pengajuan sewa
        $pengajuanTerbaru = collect();
        $jumlahPengajuanMenunggu = 0;

        // Data pendapatan
        $pendapatanBulanIni = 0;

        // Data ulasan
        $ulasanTerbaru = collect();
        $ratingRataRata = 0;
        $jumlahUlasan = 0;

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
