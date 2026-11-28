
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ ($tampilkanForm ?? false) ? 'Daftarkan Kos' : 'Kelola Kos' }} - SewaSini</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/sewasini.css') }}">
</head>

<body>

    @php
        $tampilkanForm = $tampilkanForm ?? false;
    @endphp

    <!-- Navbar -->
    <nav class="navbar bg-white shadow-sm px-4 py-3">
        <a href="{{ route('dashboard.pemilik') }}" class="navbar-brand">
            <h2 class="m-0" style="color: #75452F; font-weight: 700;">
                <i class="fas fa-home me-2" style="color: #8FB99A;"></i>
                SewaSini
            </h2>
        </a>

        <a href="{{ $tampilkanForm ? route('kos.index') : route('dashboard.pemilik') }}"
           class="btn rounded-pill px-3"
           style="border: 1px solid #8FB99A; color: #75452F;">
            <i class="fas fa-arrow-left me-2"></i>
            Kembali
        </a>
    </nav>


    <!-- Konten Utama -->
    <div class="container py-5">

        <!-- Judul Halaman -->
        <div class="mb-4">
            @if ($tampilkanForm)
                <h2 class="text-choco fw-bold">Daftarkan Kos</h2>
                <p class="text-muted">
                    Lengkapi formulir berikut untuk mendaftarkan kos milikmu.
                </p>
            @else
                <h2 class="text-choco fw-bold">Kelola Kos</h2>
                <p class="text-muted">
                    Lihat dan kelola informasi kos yang kamu miliki.
                </p>
            @endif
        </div>


        <!-- Notifikasi Berhasil -->
        @if (session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('success') }}
            </div>
        @endif


        <!-- Notifikasi Error -->
        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Terjadi kesalahan:</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif


        <!-- HALAMAN KELOLA KOS -->
        @if (!$tampilkanForm)

            @if ($kos->isEmpty())

                <div class="card main-card shadow-sm text-center py-5">
                    <div class="card-body py-5">

                        <div class="empty-icon mx-auto d-flex align-items-center justify-content-center mb-4">
                            <i class="fas fa-house-user"></i>
                        </div>

                        <h4 class="text-choco fw-bold mb-3">
                            Anda Belum Mendaftarkan Kos Anda
                        </h4>

                        <p class="text-muted mb-4">
                            Yuk, daftarkan kos milikmu agar dapat ditemukan
                            oleh calon penyewa melalui SewaSini.
                        </p>

                        <a href="{{ route('kos.create') }}"
                           class="btn btn-choco rounded-pill px-4 py-2">
                            <i class="fas fa-plus me-2"></i>
                            Daftarkan Kos
                        </a>

                    </div>
                </div>

            @else

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

                    <div>
                        <h5 class="text-choco fw-bold mb-1">
                            Daftar Kos Terdaftar
                        </h5>

                        <small class="text-muted">
                            Kamu memiliki {{ $kos->count() }} kos terdaftar.
                        </small>
                    </div>

                    <a href="{{ route('kos.create') }}"
                       class="btn btn-choco rounded-pill px-4">
                        <i class="fas fa-plus me-2"></i>
                        Daftarkan Kos
                    </a>

                </div>


                <div class="row g-4">

                    @foreach ($kos as $item)

                        <div class="col-md-6 col-lg-4">

                            <div class="card main-card shadow-sm h-100 overflow-hidden">

                                @if (!empty($item->foto) && count($item->foto) > 0)

                                    <img src="{{ asset('storage/' . $item->foto[0]) }}"
                                         class="kos-image"
                                         alt="{{ $item->nama_kos }}">

                                @else

                                    <div class="kos-image bg-light d-flex align-items-center justify-content-center">
                                        <i class="fas fa-house text-secondary fa-3x"></i>
                                    </div>

                                @endif


                                <div class="card-body">

                                    <div class="d-flex justify-content-between align-items-start mb-2">

                                        <h5 class="text-choco fw-bold">
                                            {{ $item->nama_kos }}
                                        </h5>

                                        <span class="category-label">
                                            {{ ucfirst($item->kategori) }}
                                        </span>

                                    </div>

                                    <p class="text-muted small mb-3">
                                        {{ $item->lokasi }}
                                    </p>

                                    <h5 class="fw-bold text-choco mb-3">
                                        Rp{{ number_format($item->harga, 0, ',', '.') }}

                                        <small class="text-muted fw-normal" style="font-size: 12px;">
                                            / {{ $item->periode_sewa }}
                                        </small>
                                    </h5>

                                    <div class="d-flex justify-content-between text-muted small">

                                        <span>
                                            <i class="fas fa-door-open me-1 text-mint"></i>
                                            {{ $item->jumlah_kamar }} kamar
                                        </span>

                                        <span>
                                            <i class="fas fa-images me-1 text-mint"></i>
                                            {{ count($item->foto ?? []) }} foto
                                        </span>

                                    </div>

                                </div>
                            </div>

                        </div>

                    @endforeach

                </div>

            @endif

        @endif


        <!-- HALAMAN FORMULIR PENDAFTARAN -->
        @if ($tampilkanForm)

            <div class="mt-4">

                <div class="card main-card shadow-sm">

                    <div class="card-body p-4 p-md-5">

                        <div class="d-flex justify-content-between align-items-center mb-4">

                            <div>
                                <h4 class="text-choco fw-bold mb-1">
                                    Formulir Pendaftaran Kos
                                </h4>

                                <p class="text-muted mb-0">
                                    Lengkapi informasi kos milikmu.
                                </p>
                            </div>

                            <a href="{{ route('kos.index') }}"
                               class="btn btn-light"
                               title="Kembali ke Kelola Kos">
                                <i class="fas fa-times"></i>
                            </a>

                        </div>


                        <form action="{{ route('kos.store') }}"
                              method="POST"
                              enctype="multipart/form-data"
                              autocomplete="off">

                            @csrf

                            <div class="row g-4">

                                <!-- Foto Kos -->
                                <div class="col-12">

                                    <div class="form-section p-4">

                                        <h5 class="text-choco fw-bold mb-2">
                                            Foto Kos
                                        </h5>

                                        <p class="text-muted small">
                                            Unggah minimal 1 dan maksimal 6 foto.
                                            Format JPG, JPEG, PNG, atau WEBP.
                                            Maksimal 5 MB per foto.
                                        </p>

                                        <label for="foto" class="upload-area d-block">

                                            <i class="fas fa-cloud-upload-alt fa-2x text-mint mb-2"></i>

                                            <p class="fw-semibold text-choco mb-1">
                                                Klik untuk memilih foto
                                            </p>

                                            <small class="text-muted">
                                                Pilih maksimal 6 foto kos
                                            </small>

                                        </label>

                                        <input type="file"
                                               id="foto"
                                               name="foto[]"
                                               accept="image/jpeg,image/png,image/webp"
                                               class="d-none"
                                               multiple
                                               required>

                                        <div id="previewFoto" class="row g-3 mt-2"></div>

                                        <small id="jumlahFoto" class="text-muted"></small>

                                    </div>

                                </div>


                                <!-- Informasi Kos -->
                                <div class="col-lg-6">

                                    <div class="form-section p-4 h-100">

                                        <h5 class="text-choco fw-bold mb-4">
                                            <i class="fas fa-info-circle me-2 text-mint"></i>
                                            Informasi Kos
                                        </h5>

                                        <div class="mb-3">
                                            <label class="form-label">Nama Kos</label>

                                            <input type="text"
                                                   name="nama_kos"
                                                   class="form-control"
                                                   value="{{ old('nama_kos') }}"
                                                   placeholder="Contoh: Kos Melati"
                                                   required>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Deskripsi Singkat</label>

                                            <textarea name="deskripsi_singkat"
                                                      class="form-control"
                                                      rows="3"
                                                      placeholder="Deskripsi singkat yang akan tampil di kartu daftar kos..."
                                                      required>{{ old('deskripsi_singkat') }}</textarea>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Deskripsi Lengkap Kos</label>

                                            <textarea name="deskripsi"
                                                      class="form-control"
                                                      rows="5"
                                                      placeholder="Jelaskan kondisi kos dan informasi lengkap lainnya..."
                                                      required>{{ old('deskripsi') }}</textarea>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Nomor Telepon</label>

                                            <input type="tel"
                                                   name="nomor_telepon"
                                                   class="form-control"
                                                   value="{{ old('nomor_telepon') }}"
                                                   placeholder="Contoh: 081234567890"
                                                   required>
                                        </div>

                                    </div>

                                </div>


                                <!-- Detail Kos -->
                                <div class="col-lg-6">

                                    <div class="form-section p-4 h-100">

                                        <h5 class="text-choco fw-bold mb-4">
                                            <i class="fas fa-list-alt me-2 text-mint"></i>
                                            Detail Kos
                                        </h5>

                                        <div class="mb-3">
                                            <label class="form-label">Harga Sewa (Rp)</label>

                                            <input type="number"
                                                   name="harga"
                                                   class="form-control"
                                                   value="{{ old('harga') }}"
                                                   placeholder="Contoh: 750000"
                                                   min="1"
                                                   required>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Lokasi Kos</label>

                                            <textarea name="lokasi"
                                                      class="form-control"
                                                      rows="3"
                                                      placeholder="Masukkan alamat lengkap kos..."
                                                      required>{{ old('lokasi') }}</textarea>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Jumlah Seluruh Kamar</label>

                                            <input type="number"
                                                   name="jumlah_kamar"
                                                   class="form-control"
                                                   value="{{ old('jumlah_kamar') }}"
                                                   placeholder="Contoh: 12"
                                                   min="1"
                                                   required>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Jumlah Kamar Tersedia</label>

                                            <input type="number"
                                                   name="kamar_tersedia"
                                                   class="form-control"
                                                   value="{{ old('kamar_tersedia') }}"
                                                   placeholder="Contoh: 5"
                                                   min="0"
                                                   required>

                                            <small class="text-muted">
                                                Masukkan jumlah kamar yang masih kosong saat ini.
                                            </small>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Kategori Kos</label>

                                            <select name="kategori" class="form-select" required>

                                                <option value="" disabled {{ old('kategori') ? '' : 'selected' }}>
                                                    Pilih kategori kos
                                                </option>

                                                <option value="campur" {{ old('kategori') == 'campur' ? 'selected' : '' }}>
                                                    Campur
                                                </option>

                                                <option value="putra" {{ old('kategori') == 'putra' ? 'selected' : '' }}>
                                                    Putra
                                                </option>

                                                <option value="putri" {{ old('kategori') == 'putri' ? 'selected' : '' }}>
                                                    Putri
                                                </option>

                                            </select>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Kamar Mandi</label>

                                            <select name="kamar_mandi" class="form-select" required>

                                                <option value="" disabled {{ old('kamar_mandi') ? '' : 'selected' }}>
                                                    Pilih jenis kamar mandi
                                                </option>

                                                <option value="Dalam" {{ old('kamar_mandi') == 'Dalam' ? 'selected' : '' }}>
                                                    Dalam
                                                </option>

                                                <option value="Luar" {{ old('kamar_mandi') == 'Luar' ? 'selected' : '' }}>
                                                    Luar
                                                </option>

                                            </select>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Periode Sewa</label>

                                            <select name="periode_sewa" class="form-select" required>

                                                <option value="bulanan" {{ old('periode_sewa', 'bulanan') == 'bulanan' ? 'selected' : '' }}>
                                                    Bulanan
                                                </option>

                                                <option value="tahunan" {{ old('periode_sewa') == 'tahunan' ? 'selected' : '' }}>
                                                    Tahunan
                                                </option>

                                            </select>
                                        </div>

                                    </div>

                                </div>


                                <!-- Fasilitas -->
                                <div class="col-lg-6">

                                    <div class="form-section p-4 h-100">

                                        <h5 class="text-choco fw-bold mb-3">
                                            <i class="fas fa-concierge-bell me-2 text-mint"></i>
                                            Fasilitas Kos
                                        </h5>

                                        @php
                                            $daftarFasilitas = [
                                                'WiFi',
                                                'Kasur',
                                                'Lemari',
                                                'Meja Belajar',
                                                'AC',
                                                'Kipas Angin',
                                                'Dapur',
                                                'Parkir Motor',
                                                'Parkir Mobil',
                                                'Laundry',
                                                'CCTV',
                                                'Ruang Tamu'
                                            ];
                                        @endphp

                                        <div class="row">

                                            @foreach ($daftarFasilitas as $fasilitas)

                                                <div class="col-md-6 mb-2">

                                                    <label class="form-check">

                                                        <input type="checkbox"
                                                               class="form-check-input"
                                                               name="fasilitas[]"
                                                               value="{{ $fasilitas }}"
                                                               {{ in_array($fasilitas, old('fasilitas', [])) ? 'checked' : '' }}>

                                                        <span class="form-check-label">
                                                            {{ $fasilitas }}
                                                        </span>

                                                    </label>

                                                </div>

                                            @endforeach

                                        </div>

                                    </div>

                                </div>


                                <!-- Aturan Kos -->
                                <div class="col-lg-6">

                                    <div class="form-section p-4 h-100">

                                        <h5 class="text-choco fw-bold mb-3">
                                            <i class="fas fa-clipboard-list me-2 text-mint"></i>
                                            Aturan Kos
                                        </h5>

                                        <div class="mb-3">

                                            <label class="form-label">
                                                Tuliskan Aturan Kos
                                            </label>

                                            <textarea name="aturan"
                                                      class="form-control"
                                                      rows="6"
                                                      placeholder="Contoh:
1. Tidak boleh membawa tamu menginap.
2. Wajib menjaga kebersihan kamar.
3. Dilarang merokok di dalam kamar.
4. Jam malam maksimal pukul 22.00."
                                                      required>{{ old('aturan') }}</textarea>

                                            <small class="text-muted">
                                                Tuliskan aturan kos sesuai ketentuan yang berlaku.
                                            </small>

                                        </div>

                                    </div>

                                </div>

                            </div>


                            <!-- Tombol Form -->
                            <div class="d-flex justify-content-end gap-2 mt-4">

                                <a href="{{ route('kos.index') }}"
                                   class="btn btn-light px-4">
                                    Batal
                                </a>

                                <button type="submit" class="btn btn-choco px-4">
                                    <i class="fas fa-save me-2"></i>
                                    Simpan Pendaftaran Kos
                                </button>

                            </div>

                        </form>

                    </div>

                </div>

            </div>

        @endif

    </div>


    <!-- Footer -->
    <div class="footer-copyright">
        <p>© 2026 SewaSini. Semua hak dilindungi.</p>
    </div>


    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>

    <script>
        // Preview foto sebelum diunggah
        const inputFoto = document.getElementById('foto');
        const previewFoto = document.getElementById('previewFoto');
        const jumlahFoto = document.getElementById('jumlahFoto');

        if (inputFoto) {

            inputFoto.addEventListener('change', function () {

                previewFoto.innerHTML = '';

                const files = Array.from(this.files);

                if (files.length > 6) {
                    alert('Maksimal hanya boleh memilih 6 foto.');

                    this.value = '';
                    jumlahFoto.textContent = '';

                    return;
                }

                if (files.length > 0) {
                    jumlahFoto.textContent = files.length + ' foto dipilih.';
                } else {
                    jumlahFoto.textContent = '';
                }

                files.forEach(function(file) {

                    const reader = new FileReader();

                    reader.onload = function(event) {

                        const kolom = document.createElement('div');
                        kolom.className = 'col-6 col-md-4 col-lg-2';

                        const gambar = document.createElement('div');
                        gambar.className = 'preview-item';

                        const img = document.createElement('img');
                        img.src = event.target.result;
                        img.alt = 'Preview foto kos';

                        gambar.appendChild(img);
                        kolom.appendChild(gambar);

                        previewFoto.appendChild(kolom);
                    };

                    reader.readAsDataURL(file);

                });

            });

        }
    </script>

</body>
</html>
