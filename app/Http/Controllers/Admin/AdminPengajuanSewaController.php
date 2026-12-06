<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PengajuanSewa;
use Illuminate\Http\Request;

class AdminPengajuanSewaController extends Controller
{
    public function index(Request $request)
    {
        $query = PengajuanSewa::with(['user', 'kos']);

        // Pencarian nama penyewa, nomor telepon, dan nama kos
        if ($request->filled('q')) {
            $keyword = $request->q;

            $query->where(function ($q) use ($keyword) {
                $q->where('nomor_telepon', 'like', "%{$keyword}%")
                    ->orWhereHas('user', function ($user) use ($keyword) {
                        $user->where('name', 'like', "%{$keyword}%");
                    })
                    ->orWhereHas('kos', function ($kos) use ($keyword) {
                        $kos->where('nama_kos', 'like', "%{$keyword}%");
                    });
            });
        }

        // Filter status pengajuan
        if (in_array($request->status, ['menunggu', 'disetujui', 'ditolak'])) {
            $query->where('status', $request->status);
        }

        $pengajuan = $query->latest()->paginate(10)->withQueryString();

        $jumlahPengajuan = PengajuanSewa::count();
        $jumlahMenunggu = PengajuanSewa::where('status', 'menunggu')->count();
        $jumlahDisetujui = PengajuanSewa::where('status', 'disetujui')->count();
        $jumlahDitolak = PengajuanSewa::where('status', 'ditolak')->count();

        return view('admin.pengajuan-sewa', compact(
            'pengajuan',
            'jumlahPengajuan',
            'jumlahMenunggu',
            'jumlahDisetujui',
            'jumlahDitolak'
        ));
    }
}
