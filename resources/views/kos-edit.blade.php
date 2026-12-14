<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kos - SewaSini</title>

    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/sewasini.css') }}">
</head>
<body>

<div class="kelola-layout">

    {{-- ===== SIDEBAR: copy dari halaman Kelola Kos kamu ===== --}}
    <aside class="kelola-sidebar">
        ...
    </aside>

    <main class="kelola-main">

        <div class="kelola-page-header">
            <div>
                <div class="kelola-breadcrumb">
                    Ruang Pemilik <span>/</span>
                    <a href="{{ route('kelola.kos') }}">Kelola Kos</a> <span>/</span> Edit
                </div>
                <h1>Edit Informasi Kos</h1>
                <p>Perbarui data {{ $kos->nama_kos }}.</p>
            </div>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="kelola-form-wrapper">
            <form action="{{ route('kos.update', $kos->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row g-4">

                    {{-- INFORMASI UTAMA --}}
                    <div class="col-lg-6">
                        <div class="form-section">
                            <h5 class="mb-4">Informasi Utama</h5>

                            <div class="mb-3">
                                <label class="form-label">Nama Kos</label>
                                <input type="text" name="nama_kos" class="form-control"
                                       value="{{ old('nama_kos', $kos->nama_kos) }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Jenis Kos</label>
                                <select name="kategori" class="form-select" required>
                                    @foreach (['putra' => 'Putra', 'putri' => 'Putri', 'campur' => 'Campur'] as $val => $label)
                                        <option value="{{ $val }}"
                                            @selected(old('kategori', strtolower($kos->kategori)) === $val)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Lokasi / Alamat</label>
                                <input type="text" name="lokasi" class="form-control"
                                       value="{{ old('lokasi', $kos->lokasi) }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Deskripsi Singkat</label>
                                <textarea name="deskripsi_singkat" class="form-control" rows="4">{{ old('deskripsi_singkat', $kos->deskripsi_singkat) }}</textarea>
                            </div>
                        </div>
                    </div>

                    {{-- HARGA DAN KAMAR --}}
                    <div class="col-lg-6">
                        <div class="form-section">
                            <h5 class="mb-4">Harga dan Kamar</h5>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Harga (Rp)</label>
                                    <input type="number" name="harga" min="0" class="form-control"
                                           value="{{ old('harga', $kos->harga) }}" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Periode Sewa</label>
                                    <select name="periode_sewa" class="form-select" required>
                                        <option value="bulanan" @selected(old('periode_sewa', $kos->periode_sewa) === 'bulanan')>Bulanan</option>
                                        <option value="tahunan" @selected(old('periode_sewa', $kos->periode_sewa) === 'tahunan')>Tahunan</option>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Jumlah Kamar</label>
                                    <input type="number" name="jumlah_kamar" min="0" class="form-control"
                                           value="{{ old('jumlah_kamar', $kos->jumlah_kamar) }}" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Kamar Tersedia</label>
                                    <input type="number" name="kamar_tersedia" min="0" class="form-control"
                                           value="{{ old('kamar_tersedia', $kos->kamar_tersedia) }}" required>
                                </div>

                                <div class="col-12">
                                    <label class="form-label">Kamar Mandi</label>
                                    <select name="kamar_mandi" class="form-select">
                                        <option value="">Pilih</option>
                                        <option value="dalam" @selected(old('kamar_mandi', strtolower($kos->kamar_mandi ?? '')) === 'dalam')>Kamar mandi dalam</option>
                                        <option value="luar" @selected(old('kamar_mandi', strtolower($kos->kamar_mandi ?? '')) === 'luar')>Kamar mandi luar</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- FASILITAS --}}
                    <div class="col-lg-6">
                        <div class="form-section">
                            <h5 class="mb-4">Fasilitas</h5>

                            @php
                                $fasilitasKos = array_map('strtolower', old('fasilitas', $kos->fasilitas ?? []));
                            @endphp

                            @foreach (['AC', 'WiFi', 'Parkir', 'Dapur', 'Furnished'] as $f)
                                <label class="daftar-check">
                                    <input type="checkbox" name="fasilitas[]" value="{{ $f }}"
                                           @checked(in_array(strtolower($f), $fasilitasKos))>
                                    {{ $f }}
                                </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- FOTO --}}
                    <div class="col-lg-6">
                        <div class="form-section">
                            <h5 class="mb-4">Foto Kos</h5>

                            @if (!empty($kos->foto))
                                <p class="small text-muted mb-2">Centang foto yang ingin dihapus:</p>
                                <div class="d-flex flex-wrap gap-3 mb-3">
                                    @foreach ($kos->foto as $foto)
                                        <label class="text-center" style="cursor:pointer;">
                                            <div class="preview-item">
                                                <img src="{{ asset('storage/' . $foto) }}" alt="Foto kos">
                                            </div>
                                            <input type="checkbox" name="hapus_foto[]" value="{{ $foto }}" class="mt-1">
                                            <small>Hapus</small>
                                        </label>
                                    @endforeach
                                </div>
                            @endif

                            <label class="form-label">Tambah Foto Baru</label>
                            <input type="file" name="foto_baru[]" class="form-control"
                                   accept="image/*" multiple>
                            <small class="text-muted">JPG, PNG, atau WebP. Maksimal 2 MB per foto.</small>
                        </div>
                    </div>

                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('kelola.kos') }}" class="btn btn-outline-secondary">Batal</a>
                    <button type="submit" class="btn btn-choco">
                        <i class="fas fa-save me-1"></i> Simpan Perubahan
                    </button>
                </div>

            </form>
        </div>

    </main>
</div>

</body>
</html>