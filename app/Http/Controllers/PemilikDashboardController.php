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
        abort_unless($user->jenis_akun === 'pemilik', 403);

        // Mengambil seluruh kos milik pemilik yang sedang login
        $kos = Kos::where('user_id', $user->id)
                  ->latest()
                  ->get();

        // Ringkasan data kos
        $totalKos = $kos->count();

        $totalKamar = $kos->sum('jumlah_kamar');

        $kamarTersedia = $kos->sum('kamar_tersedia');

        $kamarTerisi = max(0, $totalKamar - $kamarTersedia);

        return view('dashboard-pemilik', compact(
            'kos',
            'totalKos',
            'totalKamar',
            'kamarTersedia',
            'kamarTerisi'
        ));
    }
}
