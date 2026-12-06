<?php

namespace App\Http\Controllers;

use App\Models\Kos;
use App\Models\Ulasan;
use App\Models\PengajuanSewa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UlasanController extends Controller
{
    public function store(Request $request, $id)
    {
        $user = Auth::user();

        // Hanya penyewa yang boleh memberikan ulasan
        abort_unless($user->jenis_akun === 'penyewa', 403);

        $kos = Kos::findOrFail($id);

        // Cari pengajuan sewa yang sudah disetujui
        // dan tanggal mulai sewanya sudah tiba
        $pengajuan = PengajuanSewa::where('user_id', $user->id)
            ->where('kos_id', $kos->id)
            ->where('status', 'disetujui')
            ->whereDate('tanggal_mulai', '<=', now()->toDateString())
            ->first();

        if (!$pengajuan) {
            return redirect()
                ->route('kos.show', $kos->id)
                ->with('error_ulasan', 'Kamu hanya bisa mengulas kos yang sudah mulai kamu sewa.');
        }

        // Periksa apakah sudah pernah memberikan ulasan
        $sudahMengulas = Ulasan::where('kos_id', $kos->id)
            ->where('user_id', $user->id)
            ->exists();

        if ($sudahMengulas) {
            return redirect()
                ->route('kos.show', $kos->id)
                ->with('error_ulasan', 'Kamu sudah pernah memberikan ulasan untuk kos ini.');
        }

        // Validasi ulasan
        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'komentar' => 'required|string|min:5|max:1000',
        ], [
            'rating.required' => 'Silakan pilih rating terlebih dahulu.',
            'rating.min' => 'Rating minimal 1 bintang.',
            'rating.max' => 'Rating maksimal 5 bintang.',
            'komentar.required' => 'Kolom ulasan wajib diisi.',
            'komentar.min' => 'Ulasan minimal 5 karakter.',
            'komentar.max' => 'Ulasan maksimal 1000 karakter.',
        ]);

        // Simpan ulasan beserta pengajuan sewanya
        Ulasan::create([
            'kos_id' => $kos->id,
            'user_id' => $user->id,
            'pengajuan_sewa_id' => $pengajuan->id,
            'rating' => $validated['rating'],
            'komentar' => $validated['komentar'],
        ]);

        return redirect()
            ->route('kos.show', $kos->id)
            ->with('success_ulasan', 'Terima kasih! Ulasan kamu berhasil dikirim.');
    }
}
