<?php

namespace App\Http\Controllers;

use App\Models\Kos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class KosController extends Controller
{
    // Menampilkan halaman Kelola Kos
    public function index()
    {
        $user = Auth::user();

        abort_unless($user->jenis_akun === 'pemilik', 403);

        $kos = Kos::where('user_id', $user->id)
                  ->latest()
                  ->get();

        $tampilkanForm = false;

        return view('kos-saya', compact('kos', 'tampilkanForm'));
    }

    // Menampilkan halaman Form Pendaftaran Kos
    public function create()
    {
        $user = Auth::user();

        abort_unless($user->jenis_akun === 'pemilik', 403);

        $kos = Kos::where('user_id', $user->id)
                  ->latest()
                  ->get();

        $tampilkanForm = true;

        return view('kos-saya', compact('kos', 'tampilkanForm'));
    }

    // Menampilkan semua kos pada halaman publik
    public function daftar()
    {
        $kos = Kos::latest()->paginate(6);

        // Menentukan tujuan tombol Home
        if (Auth::check() && Auth::user()->jenis_akun === 'pemilik') {
            $homeUrl = url('/home-pemilik');
        } else {
            $homeUrl = url('/');
        }

        return view('daftar-kos', compact('kos', 'homeUrl'));
    }

    // Menampilkan detail kos
    public function show($id)
    {
        $kos = Kos::findOrFail($id);

        $ulasan = \App\Models\Ulasan::with('penyewa')
            ->where('kos_id', $kos->id)
            ->latest()
            ->get();

        $jumlahUlasan = $ulasan->count();

        $rating = $jumlahUlasan > 0
            ? $ulasan->avg('rating')
            : 0;

        $sudahMengulas = false;
        $bolehMengulas = false;

        if (Auth::check() && Auth::user()->jenis_akun === 'penyewa') {
            $sudahMengulas = \App\Models\Ulasan::where('kos_id', $kos->id)
                ->where('user_id', Auth::id())
                ->exists();

            $bolehMengulas = \App\Models\PengajuanSewa::where('user_id', Auth::id())
                ->where('kos_id', $kos->id)
                ->where('status', 'disetujui')
                ->whereDate('tanggal_mulai', '<=', now()->toDateString())
                ->exists() && !$sudahMengulas;
        }

        // Menentukan tujuan tombol Home
        if (Auth::check() && Auth::user()->jenis_akun === 'pemilik') {
            $homeUrl = url('/home-pemilik');
        } else {
            $homeUrl = url('/');
        }

        return view('detail-kos', compact(
            'kos',
            'ulasan',
            'jumlahUlasan',
            'rating',
            'sudahMengulas',
            'bolehMengulas',
            'homeUrl'
        ));
    }

    // Menyimpan pendaftaran kos
    public function store(Request $request)
    {
        $user = Auth::user();

        abort_unless($user->jenis_akun === 'pemilik', 403);

        $validated = $request->validate([
            'nama_kos' => 'required|string|max:255',
            'deskripsi_singkat' => 'required|string',
            'deskripsi' => 'required|string',
            'nomor_telepon' => 'required|string|max:20',
            'harga' => 'required|numeric|min:1',
            'lokasi' => 'required|string',
            'jumlah_kamar' => 'required|integer|min:1',
            'kamar_tersedia' => 'required|integer|min:0|lte:jumlah_kamar',
            'kategori' => 'required|in:campur,putra,putri',
            'kamar_mandi' => 'required|in:Dalam,Luar',
            'periode_sewa' => 'required|in:bulanan,tahunan',
            'foto' => 'required|array|min:1|max:6',
            'foto.*' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
            'fasilitas' => 'nullable|array',
            'fasilitas.*' => 'string',
            'aturan' => 'required|string',
        ]);

        // Simpan foto
        $fotoPaths = [];

        foreach ($request->file('foto') as $foto) {
            $fotoPaths[] = $foto->store('foto-kos', 'public');
        }

        Kos::create([
            'user_id' => $user->id,
            'nama_kos' => $validated['nama_kos'],
            'deskripsi_singkat' => $validated['deskripsi_singkat'],
            'deskripsi' => $validated['deskripsi'],
            'nomor_telepon' => $validated['nomor_telepon'],
            'harga' => $validated['harga'],
            'lokasi' => $validated['lokasi'],
            'jumlah_kamar' => $validated['jumlah_kamar'],
            'kamar_tersedia' => $validated['kamar_tersedia'],
            'kategori' => $validated['kategori'],
            'kamar_mandi' => $validated['kamar_mandi'],
            'periode_sewa' => $validated['periode_sewa'],
            'foto' => $fotoPaths,
            'fasilitas' => $validated['fasilitas'] ?? [],
            'aturan' => $this->aturanKeArray($validated['aturan']),
        ]);

        return redirect()
            ->route('kos.index')
            ->with('success', 'Kos berhasil didaftarkan!');
    }

    // Menampilkan halaman Edit Kos
    public function edit(Kos $kos)
    {
        $this->pastikanPemilik($kos);

        return view('kos-edit', compact('kos'));
    }

    // Menyimpan perubahan informasi kos
    public function update(Request $request, Kos $kos)
    {
        $this->pastikanPemilik($kos);

        $validated = $request->validate([
            'nama_kos' => 'required|string|max:255',
            'deskripsi_singkat' => 'required|string',
            'deskripsi' => 'required|string',
            'nomor_telepon' => 'required|string|max:20',
            'harga' => 'required|numeric|min:1',
            'lokasi' => 'required|string',
            'jumlah_kamar' => 'required|integer|min:1',
            'kamar_tersedia' => 'required|integer|min:0|lte:jumlah_kamar',
            'kategori' => 'required|in:campur,putra,putri',
            'kamar_mandi' => 'required|in:Dalam,Luar',
            'periode_sewa' => 'required|in:bulanan,tahunan',
            'fasilitas' => 'nullable|array',
            'fasilitas.*' => 'string',
            'aturan' => 'required|string',
            'foto_baru' => 'nullable|array',
            'foto_baru.*' => 'image|mimes:jpg,jpeg,png,webp|max:5120',
            'hapus_foto' => 'nullable|array',
            'hapus_foto.*' => 'string',
        ]);

        // Foto lama yang dicentang untuk dihapus (hanya yang memang milik kos ini)
        $fotoLama = $kos->foto ?? [];
        $fotoHapus = array_values(array_intersect($request->input('hapus_foto', []), $fotoLama));
        $fotoSisa = array_values(array_diff($fotoLama, $fotoHapus));

        $fotoBaru = $request->file('foto_baru', []);
        $totalFoto = count($fotoSisa) + count($fotoBaru);

        if ($totalFoto < 1) {
            return back()
                ->withInput()
                ->withErrors(['foto_baru' => 'Kos harus memiliki minimal 1 foto.']);
        }

        if ($totalFoto > 6) {
            return back()
                ->withInput()
                ->withErrors(['foto_baru' => 'Maksimal 6 foto per kos.']);
        }

        // Hapus file foto lama dari penyimpanan
        foreach ($fotoHapus as $path) {
            Storage::disk('public')->delete($path);
        }

        // Simpan foto baru
        foreach ($fotoBaru as $foto) {
            $fotoSisa[] = $foto->store('foto-kos', 'public');
        }

        $kos->update([
            'nama_kos' => $validated['nama_kos'],
            'deskripsi_singkat' => $validated['deskripsi_singkat'],
            'deskripsi' => $validated['deskripsi'],
            'nomor_telepon' => $validated['nomor_telepon'],
            'harga' => $validated['harga'],
            'lokasi' => $validated['lokasi'],
            'jumlah_kamar' => $validated['jumlah_kamar'],
            'kamar_tersedia' => $validated['kamar_tersedia'],
            'kategori' => $validated['kategori'],
            'kamar_mandi' => $validated['kamar_mandi'],
            'periode_sewa' => $validated['periode_sewa'],
            'foto' => $fotoSisa,
            'fasilitas' => $validated['fasilitas'] ?? [],
            'aturan' => $this->aturanKeArray($validated['aturan']),
        ]);

        return redirect()
            ->route('kos.index')
            ->with('success', 'Informasi kos berhasil diperbarui!');
    }

    // Memastikan yang mengakses adalah pemilik dari kos tersebut
    private function pastikanPemilik(Kos $kos): void
    {
        $user = Auth::user();

        abort_unless(
            $user
            && $user->jenis_akun === 'pemilik'
            && $kos->user_id === $user->id,
            403
        );
    }

    // Mengubah aturan dari teks (satu aturan per baris) menjadi array
    private function aturanKeArray(string $aturan): array
    {
        return array_values(array_filter(
            array_map('trim', preg_split('/\r\n|\r|\n/', $aturan))
        ));
    }
}