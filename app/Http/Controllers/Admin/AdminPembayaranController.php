<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use Illuminate\Http\Request;

class AdminPembayaranController extends Controller
{
    public function index(Request $request)
    {
        $query = Pembayaran::with([
            'pengajuanSewa.user',
            'pengajuanSewa.kos'
        ]);

        // Pencarian penyewa, nomor telepon, dan nama kos
        if ($request->filled('q')) {
            $keyword = $request->q;

            $query->where(function ($q) use ($keyword) {
                $q->whereHas('pengajuanSewa.user', function ($user) use ($keyword) {
                    $user->where('name', 'like', "%{$keyword}%")
                        ->orWhere('email', 'like', "%{$keyword}%");
                })
                ->orWhereHas('pengajuanSewa', function ($pengajuan) use ($keyword) {
                    $pengajuan->where('nomor_telepon', 'like', "%{$keyword}%");
                })
                ->orWhereHas('pengajuanSewa.kos', function ($kos) use ($keyword) {
                    $kos->where('nama_kos', 'like', "%{$keyword}%");
                });
            });
        }

        // Filter status pembayaran
        if (in_array($request->status, [
            'belum_dibayar',
            'menunggu_konfirmasi',
            'berhasil',
            'ditolak'
        ])) {
            $query->where('status', $request->status);
        }

        $pembayaran = $query->latest()->paginate(10)->withQueryString();

        // Statistik seluruh pembayaran
        $jumlahPembayaran = Pembayaran::count();

        $jumlahBelumDibayar = Pembayaran::where(
            'status',
            'belum_dibayar'
        )->count();

        $jumlahMenunggu = Pembayaran::where(
            'status',
            'menunggu_konfirmasi'
        )->count();

        $jumlahBerhasil = Pembayaran::where(
            'status',
            'berhasil'
        )->count();

        $jumlahDitolak = Pembayaran::where(
            'status',
            'ditolak'
        )->count();

        $totalPendapatan = Pembayaran::where(
            'status',
            'berhasil'
        )->sum('nominal');

        return view('admin.pembayaran', compact(
            'pembayaran',
            'jumlahPembayaran',
            'jumlahBelumDibayar',
            'jumlahMenunggu',
            'jumlahBerhasil',
            'jumlahDitolak',
            'totalPendapatan'
        ));
    }
}
