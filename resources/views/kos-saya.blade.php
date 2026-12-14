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

<div class="kelola-layout">

    <!-- SIDEBAR -->
    <aside class="kelola-sidebar">

        <a href="{{ route('dashboard.pemilik') }}" class="kelola-logo">
            <i class="fas fa-home"></i>
            <span>SewaSini</span>
        </a>

        <div class="kelola-menu">

            <p class="kelola-label">RUANG PEMILIK</p>

            <a href="{{ route('dashboard.pemilik') }}" class="kelola-link">
                <i class="fas fa-chart-pie"></i>
                <span>Dashboard Pemilik</span>
            </a>

            <a href="{{ route('kos.create') }}"
               class="kelola-link {{ $tampilkanForm ? 'active' : '' }}">
                <i class="fas fa-plus-circle"></i>
                <span>Daftarkan Kos</span>
            </a>

            <a href="{{ route('kos.index') }}"
               class="kelola-link {{ !$tampilkanForm ? 'active' : '' }}">
                <i class="fas fa-building"></i>
                <span>Kelola Kos</span>
            </a>

            <a href="{{ route('pengajuan.pemilik') }}"
               class="kelola-link {{ request()->routeIs('pengajuan.pemilik') ? 'active' : '' }}">
                <i class="fas fa-file-alt"></i>
                <span>Pengajuan Sewa</span>
            </a>

            <a href="{{ route('ulasan.pemilik') }}"
               class="kelola-link {{ request()->routeIs('ulasan.pemilik') ? 'active' : '' }}">
                <i class="fas fa-star"></i>
                <span>Ulasan</span>
            </a>

            <a href="#" class="kelola-link">
                <i class="fas fa-wallet"></i>
                <span>Keuangan</span>
            </a>

        </div>

        <!-- LOGOUT DAN COPYRIGHT -->
        <div class="kelola-sidebar-bottom">

            <a href="{{ route('logout') }}"
               class="kelola-link"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">

                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>

            <form id="logout-form"
                  action="{{ route('logout') }}"
                  method="POST"
                  class="d-none">
                @csrf
            </form>

            <div class="kelola-copyright">
                <p>© 2026 SewaSini.</p>
                <small>Kelola kos, lebih mudah.</small>
            </div>

        </div>

    </aside>


    <!-- KONTEN UTAMA -->
    <main class="kelola-main">

        <!-- HEADER HALAMAN -->
        <div class="kelola-page-header">

            <div>
                <div class="kelola-breadcrumb">
                    Ruang Pemilik <span>/</span>
                    {{ $tampilkanForm ? 'Daftarkan Kos' : 'Kelola Kos' }}
                </div>

                @if ($tampilkanForm)
                    <h1>Daftarkan Kos</h1>
                    <p>Lengkapi informasi kos milik Anda di sini.</p>
                @else
                    <h1>Kelola Kos</h1>
                    <p>Kelola informasi dan ketersediaan seluruh kos Anda di sini.</p>
                @endif
            </div>

            @if (!$tampilkanForm)
                <a href="{{ route('kos.create') }}" class="btn-tambah-kos">
                    <i class="fas fa-plus"></i>
                    Tambah Kos
                </a>
            @endif

        </div>


        <!-- NOTIFIKASI -->
        @if (session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('success') }}
            </div>
        @endif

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

                <div class="kelola-empty">

                    <div class="kelola-empty-icon">
                        <i class="fas fa-house-user"></i>
                    </div>

                    <h3>Anda Belum Mendaftarkan Kos Anda</h3>

                    <p>
                        Yuk, daftarkan kos milik Anda agar dapat ditemukan
                        oleh calon penyewa melalui SewaSini.
                    </p>

                    <a href="{{ route('kos.create') }}" class="btn-tambah-kos">
                        <i class="fas fa-plus"></i>
                        Daftarkan Kos
                    </a>

                </div>

            @else

                <div class="kelola-list-info">
                    <div>
                        <h5>Daftar Kos Terdaftar</h5>
                        <p>Anda memiliki {{ $kos->count() }} kos terdaftar. Klik kartu untuk mengedit informasi kos.</p>
                    </div>
                </div>


                <!-- DAFTAR CARD KOS -->
                <div class="kelola-kos-grid">

                    @foreach ($kos as $item)

                        <a href="{{ route('kos.edit', $item->id) }}"
                           class="kelola-kos-card-link"
                           title="Edit {{ $item->nama_kos }}">

                            <div class="kelola-kos-card">

                                <!-- FOTO KOS -->
                                <div class="kelola-kos-image">

                                    @if (!empty($item->foto) && count($item->foto) > 0)

                                        <img src="{{ asset('storage/' . $item->foto[0]) }}"
                                             alt="{{ $item->nama_kos }}">

                                    @else

                                        <div class="kelola-no-image">
                                            <i class="fas fa-home"></i>
                                            <span>Foto kos</span>
                                        </div>

                                    @endif

                                    <span class="kelola-kos-edit-badge">
                                        <i class="fas fa-pen"></i> Edit
                                    </span>

                                </div>


                                <!-- INFORMASI KOS -->
                                <div class="kelola-kos-info">

                                    <h5>{{ strtoupper($item->nama_kos) }}</h5>

                                    <p class="kelola-kos-category">
                                        {{ ucfirst($item->kategori) }}
                                        •
                                        {{ $item->kamar_tersedia }} Kamar Tersedia
                                    </p>

                                    <p class="kelola-kos-location">
                                        {{ $item->lokasi }}
                                    </p>

                                    <div class="kelola-kos-bottom">

                                        <h4>
                                            Rp{{ number_format($item->harga, 0, ',', '.') }}

                                            <small>
                                                /{{ $item->periode_sewa == 'bulanan' ? 'bulan' : 'tahun' }}
                                            </small>
                                        </h4>

                                        <div class="kelola-kos-meta">
                                            <span>
                                                <i class="fas fa-door-open"></i>
                                                {{ $item->jumlah_kamar }} kamar
                                            </span>

                                            <span>
                                                <i class="fas fa-images"></i>
                                                {{ count($item->foto ?? []) }} foto
                                            </span>
                                        </div>

                                    </div>

                                </div>

                            </div>

                        </a>

                    @endforeach

                </div>

            @endif

        @endif


        <!-- HALAMAN FORM PENDAFTARAN KOS -->
        @if ($tampilkanForm)

            <div class="kelola-form-wrapper">

                <div class="kelola-form-heading">
                    <h4>Formulir Pendaftaran Kos</h4>
                    <p>Lengkapi informasi kos milik Anda.</p>
                </div>

                <form action="{{ route('kos.store') }}"
                      method="POST"
                      enctype="multipart/form-data"
                      autocomplete="off">

                    @csrf

                    <div class="row g-4">

                        <!-- FOTO KOS -->
                        <div class="col-12">
                            <div class="form-section p-4">

                                <h5 class="text-choco fw-bold mb-2">Foto Kos</h5>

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


                        <!-- INFORMASI KOS -->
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
                                              placeholder="Deskripsi singkat kos..."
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


                        <!-- DETAIL KOS -->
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
                                           min="1"
                                           required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Jumlah Kamar Tersedia</label>
                                    <input type="number"
                                           name="kamar_tersedia"
                                           class="form-control"
                                           value="{{ old('kamar_tersedia') }}"
                                           min="0"
                                           required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Kategori Kos</label>
                                    <select name="kategori" class="form-select" required>
                                        <option value="" disabled selected>Pilih kategori kos</option>
                                        <option value="campur" {{ old('kategori') == 'campur' ? 'selected' : '' }}>Campur</option>
                                        <option value="putra" {{ old('kategori') == 'putra' ? 'selected' : '' }}>Putra</option>
                                        <option value="putri" {{ old('kategori') == 'putri' ? 'selected' : '' }}>Putri</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Kamar Mandi</label>
                                    <select name="kamar_mandi" class="form-select" required>
                                        <option value="" disabled selected>Pilih jenis kamar mandi</option>
                                        <option value="Dalam" {{ old('kamar_mandi') == 'Dalam' ? 'selected' : '' }}>Dalam</option>
                                        <option value="Luar" {{ old('kamar_mandi') == 'Luar' ? 'selected' : '' }}>Luar</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Periode Sewa</label>
                                    <select name="periode_sewa" class="form-select" required>
                                        <option value="bulanan" {{ old('periode_sewa', 'bulanan') == 'bulanan' ? 'selected' : '' }}>Bulanan</option>
                                        <option value="tahunan" {{ old('periode_sewa') == 'tahunan' ? 'selected' : '' }}>Tahunan</option>
                                    </select>
                                </div>

                            </div>
                        </div>


                        <!-- FASILITAS -->
                        <div class="col-lg-6">
                            <div class="form-section p-4 h-100">

                                <h5 class="text-choco fw-bold mb-3">
                                    <i class="fas fa-concierge-bell me-2 text-mint"></i>
                                    Fasilitas Kos
                                </h5>

                                @php
                                    $daftarFasilitas = [
                                        'WiFi', 'Kasur', 'Lemari', 'Meja Belajar',
                                        'AC', 'Kipas Angin', 'Dapur', 'Parkir Motor',
                                        'Parkir Mobil', 'Laundry', 'CCTV', 'Ruang Tamu'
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
                                                <span class="form-check-label">{{ $fasilitas }}</span>
                                            </label>
                                        </div>
                                    @endforeach
                                </div>

                            </div>
                        </div>


                        <!-- ATURAN KOS -->
                        <div class="col-lg-6">
                            <div class="form-section p-4 h-100">

                                <h5 class="text-choco fw-bold mb-3">
                                    <i class="fas fa-clipboard-list me-2 text-mint"></i>
                                    Aturan Kos
                                </h5>

                                <div class="mb-3">
                                    <label class="form-label">Tuliskan Aturan Kos</label>
                                    <textarea name="aturan"
                                              class="form-control"
                                              rows="6"
                                              placeholder="Tuliskan aturan kos..."
                                              required>{{ old('aturan') }}</textarea>
                                    <small class="text-muted">
                                        Tuliskan aturan kos sesuai ketentuan yang berlaku.
                                    </small>
                                </div>

                            </div>
                        </div>

                    </div>


                    <!-- TOMBOL FORM -->
                    <div class="d-flex justify-content-end gap-2 mt-4">

                        <a href="{{ route('kos.index') }}" class="btn btn-light px-4">
                            Batal
                        </a>

                        <button type="submit" class="btn btn-choco px-4">
                            <i class="fas fa-save me-2"></i>
                            Simpan Pendaftaran Kos
                        </button>

                    </div>

                </form>

            </div>

        @endif

    </main>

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

            files.forEach(function (file) {

                const reader = new FileReader();

                reader.onload = function (event) {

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