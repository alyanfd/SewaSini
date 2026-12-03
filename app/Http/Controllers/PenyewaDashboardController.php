<?php

namespace App\Http\Controllers;

use App\Models\PengajuanSewa;
use App\Models\Pembayaran;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class PenyewaDashboardController extends Controller
{
    // Memastikan tagihan pertama tersedia
    private function pastikanTagihanPertama($pengajuan)
    {
        if (!$pengajuan || $pengajuan->status !== 'disetujui') {
            return;
        }

        if ($pengajuan->pembayarans()->exists()) {
            return;
        }

        $kos = $pengajuan->kos;

        if (!$kos) {
            return;
        }

        $tanggalMulai = Carbon::parse($pengajuan->tanggal_mulai);

        if ($kos->periode_sewa === 'tahunan') {
            $tanggalSelesai = $tanggalMulai
                ->copy()
                ->addYearNoOverflow()
                ->subDay();
        } else {
            $tanggalSelesai = $tanggalMulai
                ->copy()
                ->addMonthNoOverflow()
                ->subDay();
        }

        Pembayaran::firstOrCreate(
            [
                'pengajuan_sewa_id' => $pengajuan->id,
                'periode_ke' => 1,
            ],
            [
                'tanggal_mulai' => $tanggalMulai,
                'tanggal_selesai' => $tanggalSelesai,
                'tanggal_jatuh_tempo' => $tanggalMulai,
                'nominal' => $kos->harga,
                'status' => 'belum_dibayar',
            ]
        );
    }


    // DASHBOARD PENYEWA
    public function index()
    {
        abort_unless(Auth::user()->jenis_akun === 'penyewa', 403);

        $pengajuan = PengajuanSewa::with([
            'kos',
            'pembayarans'
        ])
            ->where('user_id', Auth::id())
            ->latest()
            ->first();

        $this->pastikanTagihanPertama($pengajuan);

        if ($pengajuan) {
            $pengajuan->load('pembayarans');
        }

        $tagihanBerikutnya = $pengajuan
            ? $pengajuan->pembayarans
                ->whereIn('status', [
                    'belum_dibayar',
                    'menunggu_konfirmasi',
                    'ditolak'
                ])
                ->sortBy('tanggal_jatuh_tempo')
                ->first()
            : null;

        $pembayaranTerakhir = $pengajuan
            ? $pengajuan->pembayarans
                ->sortByDesc('updated_at')
                ->first()
            : null;

        return view('dashboard-penyewa', compact(
            'pengajuan',
            'tagihanBerikutnya',
            'pembayaranTerakhir'
        ));
    }


    // HALAMAN PEMBAYARAN PENYEWA
    public function pembayaran()
    {
        abort_unless(Auth::user()->jenis_akun === 'penyewa', 403);

        $pengajuan = PengajuanSewa::with(['kos', 'pembayarans'])
            ->where('user_id', Auth::id())
            ->where('status', 'disetujui')
            ->latest()
            ->first();

        $this->pastikanTagihanPertama($pengajuan);

        if ($pengajuan) {
            $pengajuan->load('pembayarans');
        }

        $pembayarans = $pengajuan
            ? $pengajuan->pembayarans()
                ->orderBy('periode_ke')
                ->get()
            : collect();

        $totalBerhasil = $pembayarans
            ->where('status', 'berhasil')
            ->sum('nominal');

        $jumlahBelumDibayar = $pembayarans
            ->whereIn('status', ['belum_dibayar', 'ditolak'])
            ->count();

        $jumlahMenunggu = $pembayarans
            ->where('status', 'menunggu_konfirmasi')
            ->count();

        $tagihanBerikutnya = $pembayarans
            ->whereIn('status', ['belum_dibayar', 'ditolak'])
            ->sortBy('tanggal_jatuh_tempo')
            ->first();

        return view('pembayaran-penyewa', compact(
            'pengajuan',
            'pembayarans',
            'totalBerhasil',
            'jumlahBelumDibayar',
            'jumlahMenunggu',
            'tagihanBerikutnya'
        ));
    }
}
