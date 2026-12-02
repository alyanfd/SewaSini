<?php

namespace App\Http\Controllers;

use App\Models\Kos;
use App\Models\PengajuanSewa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
class PengajuanSewaController extends Controller
{
    // Menampilkan formulir pengajuan sewa
    public function create($id)
    {
        $kos = Kos::findOrFail($id);

        if (Auth::user()->jenis_akun !== 'penyewa') {
            return redirect()->route('home.public')
                ->with('error', 'Halaman ini hanya dapat diakses oleh penyewa.');
        }

        if ((int) $kos->kamar_tersedia <= 0) {
            return redirect()->route('kos.show', $kos->id)
                ->with('error', 'Maaf, kamar kos ini sedang tidak tersedia.');
        }

        return view('pengajuan-sewa', compact('kos'));
    }

    // Menyimpan pengajuan sewa
    public function store(Request $request, $id)
    {
        $kos = Kos::findOrFail($id);

        if (Auth::user()->jenis_akun !== 'penyewa') {
            return redirect()->route('home.public')
                ->with('error', 'Hanya penyewa yang dapat mengajukan sewa.');
        }

        if ((int) $kos->kamar_tersedia <= 0) {
            return redirect()->route('kos.show', $kos->id)
                ->with('error', 'Maaf, kamar kos ini sedang tidak tersedia.');
        }

        $validated = $request->validate([
            'nomor_telepon' => 'required|string|max:20',
            'tanggal_mulai' => 'required|date|after_or_equal:today',
            'durasi_sewa' => 'required|integer|min:1|max:24',
            'catatan' => 'nullable|string|max:1000',
        ], [
            'nomor_telepon.required' => 'Nomor telepon wajib diisi.',
            'tanggal_mulai.required' => 'Tanggal mulai sewa wajib diisi.',
            'tanggal_mulai.after_or_equal' => 'Tanggal mulai sewa tidak boleh sebelum hari ini.',
            'durasi_sewa.required' => 'Durasi sewa wajib dipilih.',
            'durasi_sewa.min' => 'Durasi sewa minimal 1 bulan.',
            'durasi_sewa.max' => 'Durasi sewa maksimal 24 bulan.',
        ]);

        PengajuanSewa::create([
            'user_id' => Auth::id(),
            'kos_id' => $kos->id,
            'nomor_telepon' => $validated['nomor_telepon'],
            'tanggal_mulai' => $validated['tanggal_mulai'],
            'durasi_sewa' => $validated['durasi_sewa'],
            'catatan' => $validated['catatan'] ?? null,
            'status' => 'menunggu',
        ]);

        return redirect()->route('pengajuan.create', $kos->id)
            ->with('success', 'Pengajuan sewa berhasil dikirim. Silakan tunggu konfirmasi dari pemilik kos.');
    }

public function indexPemilik()
{
    abort_unless(Auth::user()->jenis_akun === 'pemilik', 403);

    $pengajuan = PengajuanSewa::with(['user', 'kos'])
        ->whereHas('kos', function ($query) {
            $query->where('user_id', Auth::id());
        })
        ->latest()
        ->get();

    return view('pengajuan-sewa-pemilik', compact('pengajuan'));
}

public function setujui($id)
{
    abort_unless(Auth::user()->jenis_akun === 'pemilik', 403);

    DB::transaction(function () use ($id) {
        $pengajuan = PengajuanSewa::lockForUpdate()
            ->findOrFail($id);

        $kos = Kos::lockForUpdate()
            ->findOrFail($pengajuan->kos_id);

        abort_unless($kos->user_id === Auth::id(), 403);

        if ($pengajuan->status !== 'menunggu') {
            abort(403, 'Pengajuan sudah diproses.');
        }

        if ((int) $kos->kamar_tersedia <= 0) {
            throw new \RuntimeException('Kamar kos sudah penuh.');
        }

        $pengajuan->update([
            'status' => 'disetujui',
        ]);

        $kos->decrement('kamar_tersedia');
    });

    return back()->with('success', 'Pengajuan berhasil disetujui.');
}

public function tolak($id)
{
    abort_unless(Auth::user()->jenis_akun === 'pemilik', 403);

    $pengajuan = PengajuanSewa::with('kos')->findOrFail($id);

    abort_unless($pengajuan->kos->user_id === Auth::id(), 403);

    if ($pengajuan->status !== 'menunggu') {
        return back()->with('error', 'Pengajuan sudah diproses.');
    }

    $pengajuan->update([
        'status' => 'ditolak',
    ]);

    return back()->with('success', 'Pengajuan berhasil ditolak.');
}

}
