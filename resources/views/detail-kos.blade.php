
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail {{ $kos->nama_kos }} - SewaSini</title>

    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/sewasini.css') }}">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body class="detail-kos-page">

    @php
        $fotoKos = is_array($kos->foto) ? $kos->foto : [];

        $fotoKos = array_values(array_filter($fotoKos));

        $fotoKosUrls = array_map(function ($foto) {
            return asset('storage/' . $foto);
        }, $fotoKos);
        $fasilitasKos = $kos->fasilitas ?? [];
        $aturanKos = $kos->aturan ?? [];

      
        $jumlahKamarTersedia = (int) ($kos->kamar_tersedia ?? 0);
    @endphp

    <!-- NAVBAR -->
    <div class="container-fluid fixed-top bg-white shadow-sm">
        <div class="container px-0">
            <nav class="navbar navbar-expand navbar-light bg-white py-3">

                <a href="{{ url('/') }}" class="navbar-brand">
                    <h1 class="m-0 d-flex align-items-center"
                        style="color: #75452F; font-weight: 700;">
                        <i class="fas fa-home me-2" style="color: #8FB99A;"></i>
                        SewaSini
                    </h1>
                </a>

                <div class="navbar-collapse">
                    <div class="navbar-nav mx-auto">
                        <a href="{{ url('/') }}" class="nav-item nav-link">Home</a>
                        <a href="{{ url('/#tentang') }}" class="nav-item nav-link">Tentang Kami</a>
                        <a href="{{ url('/daftar-kos') }}" class="nav-item nav-link active">Daftar Kos</a>
                        <a href="{{ url('/#kontak') }}" class="nav-item nav-link">Kontak</a>
                    </div>

                    
               @guest
                    <a href="{{ route('login') }}" class="btn btn-login-home rounded-pill px-4">
                        Login
                    </a>

                    <a href="{{ url('/daftar-akun') }}"
                    class="btn rounded-pill px-4"
                    style="background-color: #75452F; color: white;">
                        Daftar Akun
                    </a>
                @endguest

@auth
    <div class="d-flex align-items-center gap-2"
         style="color: #75452F; font-size: 16px;">

        <i class="fas fa-user-circle"></i>
        <span>{{ auth()->user()->name }}</span>

    </div>
@endauth

                </div>

            </nav>
        </div>
    </div>


    <!-- DETAIL KOS -->
    <section class="detail-kos-section">
        <div class="container">

            <!-- BREADCRUMB -->
            <div class="detail-breadcrumb">
                <a href="{{ url('/') }}">Home</a>
                <i class="fas fa-chevron-right"></i>
                <a href="{{ url('/daftar-kos') }}">Daftar Kos</a>
                <i class="fas fa-chevron-right"></i>
                <span>{{ $kos->nama_kos }}</span>
            </div>


            <!-- JUDUL DAN RATING -->
            <div class="detail-heading">
                <div>
                    <h2>{{ $kos->nama_kos }}</h2>

                    <p>
                        <i class="fas fa-location-dot"></i>
                        {{ $kos->lokasi }}
                    </p>
                </div>

                <div class="detail-rating">
                    <i class="fas fa-star"></i>
                    <strong>{{ number_format($rating, 1) }}</strong>
                    <span>({{ $jumlahUlasan }} ulasan)</span>
                </div>
            </div>


           <!-- GALERI FOTO KOS -->
<div class="detail-gallery">

    @if (count($fotoKosUrls) > 0)

        <div class="gallery-main" onclick="bukaLightbox(0)">
            <img
                id="fotoUtama"
                src="{{ $fotoKosUrls[0] }}"
                alt="{{ $kos->nama_kos }}"
            >

            <div class="gallery-open-label">
                <i class="fas fa-expand me-1"></i>
                Lihat semua foto
            </div>
        </div>

        @if (count($fotoKosUrls) > 1)
            <div class="gallery-thumbnails">

                @foreach ($fotoKosUrls as $index => $foto)
                    <button
                        type="button"
                        class="gallery-thumb {{ $index === 0 ? 'active' : '' }}"
                        onclick="gantiFoto({{ $index }})"
                        aria-label="Lihat foto {{ $index + 1 }}"
                    >
                        <img src="{{ $foto }}" alt="Foto {{ $index + 1 }}">
                    </button>
                @endforeach

            </div>
        @endif

    @else

        <div class="d-flex align-items-center justify-content-center"
            style="min-height: 300px; background-color: #EAF3EC; color: #75452F; border-radius: 15px;">
            <div class="text-center">
                <i class="fas fa-house fa-3x mb-3"></i>
                <p>Foto kos belum tersedia.</p>
            </div>
        </div>

    @endif

</div>


            <!-- INFORMASI DAN PENGAJUAN SEWA -->
            <div class="row g-4 mt-3">

                <!-- INFORMASI KOS -->
                <div class="col-lg-8">

                    <div class="detail-card">

                        <h4>Informasi Kos</h4>

                        <p class="detail-description">
                            {{ $kos->deskripsi }}
                        </p>

                        <div class="detail-info-grid">

                            <div class="detail-info-item">
                                <i class="fas fa-house"></i>
                                <div>
                                    <span>Jenis Kos</span>
                                    <strong>{{ ucfirst($kos->kategori) }}</strong>
                                </div>
                            </div>

                            <div class="detail-info-item">
                                <i class="fas fa-bath"></i>
                                <div>
                                    <span>Kamar Mandi</span>
                                    <strong>{{ $kos->kamar_mandi }}</strong>
                                </div>
                            </div>

                            <div class="detail-info-item">
                                <i class="fas fa-calendar"></i>
                                <div>
                                    <span>Periode Sewa</span>
                                    <strong>{{ ucfirst($kos->periode_sewa) }}</strong>
                                </div>
                            </div>

                            <div class="detail-info-item">
                                <i class="fas fa-bed"></i>
                                <div>
                                    <span>Jumlah Kamar</span>
                                    <strong>{{ $kos->jumlah_kamar }} kamar</strong>
                                </div>
                            </div>

                        </div>

                        <hr>

                        <h4>Fasilitas Kos</h4>

                        <div class="detail-facilities">

                            @forelse ($fasilitasKos as $fasilitas)
                                <div class="facility-item">
                                    <i class="fas fa-check-circle"></i>
                                    {{ $fasilitas }}
                                </div>
                            @empty
                                <p>Informasi fasilitas belum tersedia.</p>
                            @endforelse

                        </div>

                        <hr>

                        <h4>Aturan Kos</h4>

                        <ul class="detail-rules">

                            @forelse ($aturanKos as $aturan)
                                <li>{{ $aturan }}</li>
                            @empty
                                <li>Informasi aturan kos belum tersedia.</li>
                            @endforelse

                        </ul>

                    </div>

                </div>


                <!-- CARD HARGA DAN AJUKAN SEWA -->
                <div class="col-lg-4">

                    <div class="detail-rent-card">

                        <span class="rent-label">Harga Sewa</span>

                        <h3>
                            Rp{{ number_format($kos->harga, 0, ',', '.') }}
                            <small>/ {{ strtolower($kos->periode_sewa) }}</small>
                        </h3>

                        <div class="rent-availability">

                            @if ($jumlahKamarTersedia > 0)

                                <span class="availability-available">
                                    <i class="fas fa-circle-check"></i>
                                    Tersedia {{ $jumlahKamarTersedia }} kamar
                                </span>

                            @else

                                <span class="availability-full">
                                    <i class="fas fa-circle-xmark"></i>
                                    Kos Penuh
                                </span>

                            @endif

                        </div>

                        @if ($jumlahKamarTersedia > 0)

                            <a href="{{ route('pengajuan.create', $kos->id) }}" class="btn btn-ajukan-sewa">
                                Ajukan Sewa
                            </a>

                        @else

                            <button class="btn btn-kos-penuh" disabled>
                                Kos Penuh
                            </button>

                            <p class="full-message">
                                Maaf, saat ini kamar kos sudah penuh.
                            </p>

                        @endif

                        <a href="{{ url('/daftar-kos') }}"
                            class="btn btn-lihat-kos">
                            <i class="fas fa-arrow-left me-2"></i>
                            Lihat Kos Lainnya
                        </a>

                    </div>

                </div>

            </div>


           
<!-- ULASAN PENGHUNI -->
<div class="detail-review-section">

    <div class="review-heading">
        <div>
            <h3>Ulasan Penghuni</h3>
            <p>Pengalaman dari orang yang pernah menyewa kos ini.</p>
        </div>

        <div class="review-total">
            <i class="fas fa-star"></i>
            {{ number_format($rating, 1) }} / 5
            ({{ $jumlahUlasan }} ulasan)
        </div>
    </div>

    {{-- PESAN BERHASIL --}}
    @if (session('success_ulasan'))
        <div class="alert alert-success">
            {{ session('success_ulasan') }}
        </div>
    @endif

    {{-- PESAN GAGAL --}}
    @if (session('error_ulasan'))
        <div class="alert alert-danger">
            {{ session('error_ulasan') }}
        </div>
    @endif

    {{-- DAFTAR ULASAN --}}
    <div class="review-list">

        @forelse ($ulasan as $item)

            <div class="review-card mb-3">

                <div class="review-stars">
                    @for ($i = 1; $i <= 5; $i++)
                        @if ($i <= $item->rating)
                            <i class="fas fa-star"></i>
                        @else
                            <i class="far fa-star"></i>
                        @endif
                    @endfor
                </div>

                <p>{{ $item->komentar }}</p>

                <h5>
                    {{ $item->penyewa->name ?? 'Penyewa' }}
                </h5>

                <small>
                    {{ $item->created_at->format('d F Y') }}
                </small>

                @if ($item->balasan)
                    <div class="mt-3">
                        <strong>Balasan Pemilik:</strong>
                        <p>{{ $item->balasan }}</p>
                    </div>
                @endif

            </div>

        @empty

            <p>Belum ada ulasan untuk kos ini.</p>

        @endforelse

    </div>

    {{-- FORM TULIS ULASAN --}}
    @if (session('buka_form_ulasan') || $errors->any())

        @if ($bolehMengulas)

            <div class="write-review-form" id="form-ulasan">

                <h4>Tulis Ulasan</h4>
                <p>Bagikan pengalamanmu selama tinggal di kos ini.</p>

                <form action="{{ route('ulasan.store', $kos->id) }}"
                    method="POST">

                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Rating</label>

                        <select class="form-select" name="rating" required>
                            <option value="">Pilih rating</option>

                            <option value="5" {{ old('rating') == 5 ? 'selected' : '' }}>
                                5 - Sangat Baik
                            </option>

                            <option value="4" {{ old('rating') == 4 ? 'selected' : '' }}>
                                4 - Baik
                            </option>

                            <option value="3" {{ old('rating') == 3 ? 'selected' : '' }}>
                                3 - Cukup
                            </option>

                            <option value="2" {{ old('rating') == 2 ? 'selected' : '' }}>
                                2 - Kurang
                            </option>

                            <option value="1" {{ old('rating') == 1 ? 'selected' : '' }}>
                                1 - Buruk
                            </option>
                        </select>

                        @error('rating')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Ulasan</label>

                        <textarea
                            class="form-control"
                            name="komentar"
                            rows="4"
                            placeholder="Ceritakan pengalamanmu..."
                            required
                        >{{ old('komentar') }}</textarea>

                        @error('komentar')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-write-review">
                        Kirim Ulasan
                    </button>

                </form>

            </div>

        @endif

    @endif

    {{-- TOMBOL TULIS ULASAN --}}
    <div class="write-review-box">

        <div>
            <h5>Pernah tinggal di kos ini?</h5>
            <p>Bagikan pengalamanmu untuk membantu calon penyewa lainnya.</p>
        </div>

        @if (!Auth::check())

            <a href="{{ route('login') }}" class="btn btn-write-review">
                <i class="fas fa-sign-in-alt me-2"></i>
                Login untuk Mengulas
            </a>

        @elseif ($bolehMengulas)

            <a href="{{ route('ulasan.create', $kos->id) }}"
                class="btn btn-write-review">
                <i class="fas fa-pen me-2"></i>
                Tulis Ulasan
            </a>

        @elseif ($sudahMengulas)

            <button class="btn btn-write-review" disabled>
                <i class="fas fa-check me-2"></i>
                Sudah Mengulas
            </button>

        @else

            <button class="btn btn-write-review" disabled>
                <i class="fas fa-lock me-2"></i>
                Khusus Penyewa
            </button>

        @endif

    </div>

</div>


        </div>
    </section>
    <!-- LIGHTBOX GALERI -->
@if (count($fotoKosUrls) > 0)
    <div class="gallery-lightbox" id="galleryLightbox">

        <button class="lightbox-close" onclick="tutupLightbox()">
            <i class="fas fa-times"></i>
        </button>

        <button class="lightbox-prev" onclick="fotoSebelumnya()">
            <i class="fas fa-chevron-left"></i>
        </button>

        <div class="lightbox-image-wrapper">
            <img
                src="{{ $fotoKosUrls[0] }}"
                id="lightboxImage"
                class="lightbox-image"
                alt="Foto detail {{ $kos->nama_kos }}"
            >
        </div>

        <button class="lightbox-next" onclick="fotoBerikutnya()">
            <i class="fas fa-chevron-right"></i>
        </button>

        <div class="lightbox-controls">

            <button class="lightbox-zoom" onclick="zoomOut()">
                <i class="fas fa-minus"></i>
            </button>

            <button class="lightbox-zoom" onclick="zoomIn()">
                <i class="fas fa-plus"></i>
            </button>

            <button class="lightbox-zoom" onclick="resetZoom()">
                <i class="fas fa-undo"></i>
            </button>

            <span class="lightbox-counter" id="lightboxCounter">
                1 / {{ count($fotoKosUrls) }}
            </span>

        </div>

    </div>
@endif

    <!-- FOOTER -->
    <!-- FOOTER SEWASINI -->
    <div class="container-fluid sewasini-footer" id="kontak">

        <div class="container">

            <div class="row footer-main align-items-center">

                <!-- LOGO DAN SOSIAL MEDIA -->
                <div class="col-lg-3 col-md-6 footer-brand">

                    <h2 class="footer-logo">
                        <i class="fas fa-house-user"></i> SewaSini
                    </h2>

                    <p>Cari kos, lebih mudah bersama SewaSini!</p>

                    <div class="footer-social">
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                        <a href="#"><i class="fab fa-tiktok"></i></a>
                    </div>

                </div>


                <!-- NAVIGASI -->
                <div class="col-lg-2 col-md-6 footer-navigation">

                    <h6>Navigasi</h6>

                    <a href="{{ $homeUrl }}">Beranda</a>

                    <a href="{{ route('tentang.kami') }}">Tentang Kami</a>

                    <a href="{{ route('kos.public') }}">Daftar Kos</a>

                    <a href="{{ route('kontak') }}">Kontak</a>

                </div>


                <!-- KONTAK -->
                <div class="col-lg-3 col-md-6 footer-contact">

                    <h6>Kontak Kami</h6>

                    <p>
                        <i class="fas fa-envelope"></i>
                        support@sewasini.id
                    </p>

                    <p>
                        <i class="fas fa-phone"></i>
                        +62 812 3456 7890
                    </p>

                    <p>
                        <i class="fas fa-map-marker-alt"></i>
                        Pekanbaru, Riau
                    </p>

                </div>


                <!-- ILUSTRASI RUMAH -->
                <div class="col-lg-4 col-md-6">

                    <div class="footer-illustration">

                        <div class="footer-landscape">

                            <div class="footer-sun"></div>

                            <i class="fas fa-home footer-house"></i>

                            <i class="fas fa-tree footer-tree tree-one"></i>
                            <i class="fas fa-tree footer-tree tree-two"></i>

                            <i class="fas fa-star footer-star star-one"></i>
                            <i class="fas fa-star footer-star star-two"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        <!-- COPYRIGHT -->
        <div class="footer-copyright">
            <p>© 2026 SewaSini. Semua hak dilindungi.</p>
        </div>

    </div>
    <!-- FOOTER END -->


    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <script>
    const daftarFoto = @json($fotoKosUrls);

    let fotoAktif = 0;
    let zoomLevel = 1;

    const lightbox = document.getElementById('galleryLightbox');
    const lightboxImage = document.getElementById('lightboxImage');
    const fotoUtama = document.getElementById('fotoUtama');
    const counter = document.getElementById('lightboxCounter');

    // Mengganti foto utama melalui thumbnail
    function gantiFoto(index) {
        fotoAktif = index;

        fotoUtama.src = daftarFoto[index];

        document.querySelectorAll('.gallery-thumb').forEach((thumb, i) => {
            thumb.classList.toggle('active', i === index);
        });
    }

    // Membuka lightbox
    function bukaLightbox(index) {
        fotoAktif = index;

        lightbox.classList.add('active');
        document.body.style.overflow = 'hidden';

        tampilkanFotoLightbox();
    }

    // Menampilkan foto dalam lightbox
    function tampilkanFotoLightbox() {
        lightboxImage.src = daftarFoto[fotoAktif];

        counter.textContent =
            (fotoAktif + 1) + ' / ' + daftarFoto.length;

        resetZoom();
    }

    // Menutup lightbox
    function tutupLightbox() {
        lightbox.classList.remove('active');
        document.body.style.overflow = '';
    }

    // Foto berikutnya
    function fotoBerikutnya() {
        fotoAktif = (fotoAktif + 1) % daftarFoto.length;

        tampilkanFotoLightbox();
        gantiFoto(fotoAktif);
    }

    // Foto sebelumnya
    function fotoSebelumnya() {
        fotoAktif =
            (fotoAktif - 1 + daftarFoto.length) % daftarFoto.length;

        tampilkanFotoLightbox();
        gantiFoto(fotoAktif);
    }

    // Zoom in
    function zoomIn() {
        zoomLevel = Math.min(zoomLevel + 0.25, 3);
        perbaruiZoom();
    }

    // Zoom out
    function zoomOut() {
        zoomLevel = Math.max(zoomLevel - 0.25, 1);
        perbaruiZoom();
    }

    // Reset zoom
    function resetZoom() {
        zoomLevel = 1;
        perbaruiZoom();
    }

    function perbaruiZoom() {
        lightboxImage.style.transform = `scale(${zoomLevel})`;

        lightboxImage.classList.toggle(
            'zoomed',
            zoomLevel > 1
        );
    }

    // Navigasi menggunakan keyboard
    document.addEventListener('keydown', function(event) {
        if (!lightbox || !lightbox.classList.contains('active')) return;

        if (event.key === 'Escape') {
            tutupLightbox();
        }

        if (event.key === 'ArrowRight') {
            fotoBerikutnya();
        }

        if (event.key === 'ArrowLeft') {
            fotoSebelumnya();
        }

        if (event.key === '+') {
            zoomIn();
        }

        if (event.key === '-') {
            zoomOut();
        }
    });
</script>
</body>
</html>
