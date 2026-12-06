<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kos;
use App\Models\User;
use App\Models\PengajuanSewa;
use App\Models\Pembayaran;
use App\Models\UlasanWebsite;
use Illuminate\Http\Request;

class AdminLaporanController extends Controller
{
    public function index(Request $request)
    {
        $tanggalMulai = $request->tanggal_mulai;
        $tanggalSelesai = $request->tanggal_selesai;

        // Ringkasan data utama
        $totalKos = Kos::count();
        $totalPengguna = User::where('jenis_akun', '!=', 'admin')->count();
        $totalPengajuan = PengajuanSewa::count();
        $totalPembayaran = Pembayaran::count();
        $totalUlasan = UlasanWebsite::count();

        // Status pengajuan sewa
        $pengajuanMenunggu = PengajuanSewa::where('status', 'menunggu')->count();
        $pengajuanDisetujui = PengajuanSewa::where('status', 'disetujui')->count();
        $pengajuanDitolak = PengajuanSewa::where('status', 'ditolak')->count();

        // Query pembayaran berdasarkan rentang tanggal
        $queryPembayaran = Pembayaran::query();

        if ($tanggalMulai) {
            $queryPembayaran->whereDate(
                'created_at',
                '>=',
                $tanggalMulai
            );
        }

        if ($tanggalSelesai) {
            $queryPembayaran->whereDate(
                'created_at',
                '<=',
                $tanggalSelesai
            );
        }

        $pembayaran = (clone $queryPembayaran)
            ->with(['pengajuanSewa.user', 'pengajuanSewa.kos'])
            ->latest()
            ->get();

        // Ringkasan pembayaran sesuai filter
        $jumlahBelumDibayar = (clone $queryPembayaran)
            ->where('status', 'belum_dibayar')
            ->count();

        $jumlahMenunggu = (clone $queryPembayaran)
            ->where('status', 'menunggu_konfirmasi')
            ->count();

        $jumlahBerhasil = (clone $queryPembayaran)
            ->where('status', 'berhasil')
            ->count();

        $jumlahDitolak = (clone $queryPembayaran)
            ->where('status', 'ditolak')
            ->count();

        $totalPendapatan = (clone $queryPembayaran)
            ->where('status', 'berhasil')
            ->sum('nominal');

        // Jumlah data berdasarkan filter tanggal
        $jumlahTransaksi = (clone $queryPembayaran)->count();

        return view('admin.laporan', compact(
            'tanggalMulai',
            'tanggalSelesai',
            'totalKos',
            'totalPengguna',
            'totalPengajuan',
            'totalPembayaran',
            'totalUlasan',
            'pengajuanMenunggu',
            'pengajuanDisetujui',
            'pengajuanDitolak',
            'pembayaran',
            'jumlahBelumDibayar',
            'jumlahMenunggu',
            'jumlahBerhasil',
            'jumlahDitolak',
            'totalPendapatan',
            'jumlahTransaksi'
        ));
    }
}
