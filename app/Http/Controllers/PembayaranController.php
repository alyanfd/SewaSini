<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\RekeningPemilik;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PembayaranController extends Controller
{
    // FORM PEMBAYARAN PENYEWA
    public function form($id)
    {
        abort_unless(Auth::user()->jenis_akun === 'penyewa', 403);

        $pembayaran = Pembayaran::with([
            'pengajuanSewa.kos.user',
            'pengajuanSewa.user'
        ])->findOrFail($id);

        abort_unless(
            $pembayaran->pengajuanSewa->user_id === Auth::id(),
            403
        );

        abort_unless(
            in_array($pembayaran->status, ['belum_dibayar', 'ditolak']),
            403,
            'Tagihan ini tidak dapat dibayar saat ini.'
        );

        $pemilik = $pembayaran->pengajuanSewa->kos->user;

        $rekening = RekeningPemilik::where('user_id', $pemilik->id)->first();

        return view('form-pembayaran', compact(
            'pembayaran',
            'pemilik',
            'rekening'
        ));
    }


    // UPLOAD BUKTI TRANSFER
    public function upload(Request $request, $id)
    {
        abort_unless(Auth::user()->jenis_akun === 'penyewa', 403);

        $request->validate([
            'bukti_transfer' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'bukti_transfer.required' => 'Silakan unggah bukti transfer.',
            'bukti_transfer.image' => 'File harus berupa gambar.',
            'bukti_transfer.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'bukti_transfer.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        $pembayaran = Pembayaran::with('pengajuanSewa')->findOrFail($id);

        abort_unless(
            $pembayaran->pengajuanSewa->user_id === Auth::id(),
            403
        );

        abort_unless(
            in_array($pembayaran->status, ['belum_dibayar', 'ditolak']),
            403,
            'Pembayaran ini sedang diproses atau sudah berhasil.'
        );

        $fileBaru = $request->file('bukti_transfer')
            ->store('bukti-pembayaran', 'public');

        if (
            $pembayaran->bukti_transfer &&
            Storage::disk('public')->exists($pembayaran->bukti_transfer)
        ) {
            Storage::disk('public')->delete($pembayaran->bukti_transfer);
        }

        $pembayaran->update([
            'bukti_transfer' => $fileBaru,
            'tanggal_transfer' => now(),
            'status' => 'menunggu_konfirmasi',
            'catatan_pemilik' => null,
        ]);

        return redirect()
            ->route('pembayaran.penyewa')
            ->with('success', 'Bukti transfer berhasil dikirim. Silakan tunggu konfirmasi pemilik kos.');
    }


    // HALAMAN KEUANGAN PEMILIK
    public function keuangan()
    {
        abort_unless(Auth::user()->jenis_akun === 'pemilik', 403);

        $userId = Auth::id();

        $query = Pembayaran::with([
            'pengajuanSewa.user',
            'pengajuanSewa.kos'
        ])->whereHas('pengajuanSewa.kos', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        });

        $pembayaranMenunggu = (clone $query)
            ->where('status', 'menunggu_konfirmasi')
            ->latest()
            ->get();

        $riwayatPembayaran = (clone $query)
            ->where('status', 'berhasil')
            ->latest('dikonfirmasi_pada')
            ->get();

        $totalPendapatan = (clone $query)
            ->where('status', 'berhasil')
            ->sum('nominal');

        $pendapatanBulanIni = (clone $query)
            ->where('status', 'berhasil')
            ->whereMonth('dikonfirmasi_pada', now()->month)
            ->whereYear('dikonfirmasi_pada', now()->year)
            ->sum('nominal');

        $rekening = RekeningPemilik::where('user_id', $userId)->first();

        return view('keuangan-pemilik', compact(
            'pembayaranMenunggu',
            'riwayatPembayaran',
            'totalPendapatan',
            'pendapatanBulanIni',
            'rekening'
        ));
    }


    // SIMPAN / PERBARUI REKENING PEMILIK
    public function simpanRekening(Request $request)
    {
        abort_unless(Auth::user()->jenis_akun === 'pemilik', 403);

        $data = $request->validate([
            'nama_bank' => 'required|string|max:100',
            'nama_pemilik_rekening' => 'required|string|max:150',
            'nomor_rekening' => 'required|string|max:50',
        ]);

        RekeningPemilik::updateOrCreate(
            ['user_id' => Auth::id()],
            $data
        );

        return back()->with('success', 'Informasi rekening berhasil disimpan.');
    }


    // KONFIRMASI PEMBAYARAN
    public function konfirmasi($id)
    {
        abort_unless(Auth::user()->jenis_akun === 'pemilik', 403);

        DB::transaction(function () use ($id) {

            $pembayaran = Pembayaran::with('pengajuanSewa.kos')
                ->lockForUpdate()
                ->findOrFail($id);

            abort_unless(
                $pembayaran->pengajuanSewa->kos->user_id === Auth::id(),
                403
            );

            abort_unless(
                $pembayaran->status === 'menunggu_konfirmasi',
                403,
                'Pembayaran ini sudah diproses.'
            );

            $pembayaran->update([
                'status' => 'berhasil',
                'dikonfirmasi_pada' => now(),
                'catatan_pemilik' => null,
            ]);

            // BUAT TAGIHAN PERIODE BERIKUTNYA
            $pengajuan = $pembayaran->pengajuanSewa;
            $kos = $pengajuan->kos;

            $durasi = (int) $pengajuan->durasi_sewa;
            $periodeSekarang = (int) $pembayaran->periode_ke;

            if ($periodeSekarang < $durasi) {

                $periodeBerikutnya = $periodeSekarang + 1;

                $tanggalMulai = Carbon::parse(
                    $pembayaran->tanggal_selesai
                )->addDay();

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
                        'periode_ke' => $periodeBerikutnya,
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
        });

        return back()->with(
            'success',
            'Pembayaran berhasil dikonfirmasi dan pemasukan telah dicatat.'
        );
    }


    // TOLAK PEMBAYARAN
    public function tolak(Request $request, $id)
    {
        abort_unless(Auth::user()->jenis_akun === 'pemilik', 403);

        $request->validate([
            'catatan_pemilik' => 'required|string|max:1000',
        ], [
            'catatan_pemilik.required' => 'Alasan penolakan harus diisi.',
        ]);

        $pembayaran = Pembayaran::with('pengajuanSewa.kos')
            ->findOrFail($id);

        abort_unless(
            $pembayaran->pengajuanSewa->kos->user_id === Auth::id(),
            403
        );

        abort_unless(
            $pembayaran->status === 'menunggu_konfirmasi',
            403,
            'Pembayaran ini sudah diproses.'
        );

        $pembayaran->update([
            'status' => 'ditolak',
            'catatan_pemilik' => $request->catatan_pemilik,
        ]);

        return back()->with(
            'success',
            'Pembayaran ditolak. Penyewa dapat mengunggah bukti transfer kembali.'
        );
    }
}
