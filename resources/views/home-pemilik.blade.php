
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SewaSini - Home Pemilik Kos</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <!-- Libraries Stylesheet -->
    <link rel="stylesheet" href="{{ asset('assets/lib/lightbox/css/lightbox.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/lib/owlcarousel/assets/owl.carousel.min.css') }}">

    <!-- Stylesheet -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/sewasini.css') }}">
</head>

<body>

    {{-- DATA DEFAULT ULASAN WEBSITE --}}
    @php
        $user = auth()->user();
        $ulasanWebsite = $ulasanWebsite ?? collect();

        if ($user && $user->jenis_akun === 'pemilik') {
            $homeUrl = route('home.pemilik');
        } elseif ($user && $user->jenis_akun === 'penyewa') {
            $homeUrl = \Illuminate\Support\Facades\Route::has('dashboard.penyewa')
                ? route('dashboard.penyewa')
                : route('home.public');
        } else {
            $homeUrl = route('home.public');
        }
    @endphp

    <!-- Spinner -->
    <div id="spinner" class="show w-100 vh-100 bg-white position-fixed translate-middle top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-grow text-primary" role="status"></div>
    </div>

    <!-- NAVBAR -->
    <div class="container-fluid fixed-top bg-white shadow-sm">
        <div class="container px-0">

            <nav class="navbar navbar-expand navbar-light bg-white py-3">

                <!-- Logo -->
                <a href="{{ $homeUrl }}" class="navbar-brand">
                    <h1 class="m-0 d-flex align-items-center"
                        style="color: #75452F; font-weight: 700;">
                        <i class="fas fa-home me-2" style="color: #8FB99A;"></i>
                        SewaSini
                    </h1>
                </a>

                <!-- Menu Navbar -->
                <div class="navbar-collapse">

                    <div class="navbar-nav mx-auto">

                        <a href="{{ $homeUrl }}" class="nav-item nav-link active">
                            Home
                        </a>

                        <a href="{{ route('tentang.kami') }}" class="nav-item nav-link">
                            Tentang Kami
                        </a>

                        <a href="{{ route('kos.public') }}" class="nav-item nav-link">
                            Daftar Kos
                        </a>

                        <a href="{{ route('kontak') }}" class="nav-item nav-link">
                            Kontak
                        </a>

                    </div>

                    <!-- Jika Sudah Login -->
                    @auth

                        <!-- Dropdown Profil Pengguna -->
                        <div class="dropdown">

                            <button class="btn d-flex align-items-center gap-2 rounded-pill px-3"
                                type="button"
                                data-bs-toggle="dropdown"
                                aria-expanded="false"
                                style="background-color: #EAF3EC; border: 1px solid #8FB99A; color: #75452F;">

                                <i class="fas fa-user-circle" style="font-size: 23px;"></i>
                                <span>{{ $user->name }}</span>
                                <i class="fas fa-chevron-down" style="font-size: 11px;"></i>

                            </button>

                            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2"
                                style="min-width: 250px; border-radius: 12px;">

                                @if ($user->jenis_akun === 'pemilik')
                                    <li>
                                        <a class="dropdown-item py-2" href="{{ route('dashboard.pemilik') }}">
                                            <i class="fas fa-th-large me-2" style="color: #8FB99A;"></i>
                                            Dashboard Pemilik
                                        </a>
                                    </li>

                                @elseif ($user->jenis_akun === 'penyewa')

                                    @if (\Illuminate\Support\Facades\Route::has('dashboard.penyewa'))
                                        <li>
                                            <a class="dropdown-item py-2" href="{{ route('dashboard.penyewa') }}">
                                                <i class="fas fa-th-large me-2" style="color: #8FB99A;"></i>
                                                Dashboard Penyewa
                                            </a>
                                        </li>
                                    @endif

                                @endif

                                <li>
                                    <div class="dropdown-item py-2 text-muted"
                                        style="font-size: 12px; white-space: normal; cursor: default;">

                                        <i class="fas fa-clock me-2" style="color: #8FB99A;"></i>
                                        Login terakhir:

                                        <div class="ms-4 mt-1" style="color: #75452F;">
                                            @if ($user->last_login_at)
                                                {{ \Illuminate\Support\Carbon::parse($user->last_login_at)->format('d-m-Y H:i') }}
                                            @else
                                                Belum ada informasi login
                                            @endif
                                        </div>

                                    </div>
                                </li>

                                <li>
                                    <hr class="dropdown-divider">
                                </li>

                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item py-2 text-danger">
                                            <i class="fas fa-sign-out-alt me-2"></i>
                                            Logout
                                        </button>
                                    </form>
                                </li>

                            </ul>

                        </div>

                    @else

                        <!-- Jika Belum Login -->
                        <div class="d-flex align-items-center gap-2">

                            <a href="{{ route('login') }}" class="btn btn-login-home">
                                Login
                            </a>

                            <a href="{{ url('/daftar-akun') }}" class="btn btn-sewasini">
                                Daftar Akun
                            </a>

                        </div>

                    @endauth

                </div>

            </nav>

        </div>
    </div>
    <!-- NAVBAR END -->


    <!-- Hero SewaSini Start -->
    <section class="sewasini-hero">
        <div class="container">
            <div class="row align-items-center">

                <!-- Bagian Kiri: Judul dan Deskripsi -->
                <div class="col-lg-7">
                    <div class="hero-content">

                        <span class="hero-label">
                            <i class="fas fa-home me-2"></i>
                            Selamat Datang di SewaSini
                        </span>

                        <h1>
                            Temukan Kos Nyaman,
                            <span>Mulai Cerita Barumu!</span>
                        </h1>

                        <p>
                            Cari kos sesuai kebutuhanmu dengan lebih mudah.
                            Temukan informasi kos, lokasi, harga, dan fasilitas
                            yang sesuai dengan keinginanmu bersama SewaSini.
                        </p>

                        <a href="{{ route('kos.public') }}" class="btn btn-sewasini">
                            Cari Kos Sekarang
                            <i class="fas fa-arrow-right ms-2"></i>
                        </a>

                    </div>
                </div>

                <!-- Bagian Kanan: Foto Kos -->
                <div class="col-lg-5">
                    <div class="hero-photo-wrapper">

                        <img
                            src="{{ asset('assets/img/kos-1.png') }}"
                            alt="Foto Kos SewaSini"
                            class="hero-photo"
                        >

                        <div class="hero-info-card">
                            <i class="fas fa-map-marker-alt"></i>

                            <div>
                                <strong>Temukan Kos Impianmu</strong>
                                <small>Lebih mudah bersama SewaSini</small>
                            </div>
                        </div>

                    </div>
                </div>

            </div>

            <!-- Pencarian Kos -->
            <div class="hero-search" id="daftar-kos">

                <div class="search-heading">
                    <h4>Cari Kos yang Kamu Inginkan</h4>
                    <p>Temukan kos sesuai kebutuhan dan anggaranmu.</p>
                </div>

                <div class="row g-3 align-items-end">

                    <div class="col-lg-4">
                        <label class="form-label">Nama Kos</label>
                        <div class="search-input">
                            <i class="fas fa-search"></i>
                            <input type="text" class="form-control"
                                placeholder="Masukkan nama kos">
                        </div>
                    </div>

                    <div class="col-lg-3">
                        <label class="form-label">Lokasi</label>
                        <div class="search-input">
                            <i class="fas fa-map-marker-alt"></i>
                            <input type="text" class="form-control"
                                placeholder="Masukkan lokasi">
                        </div>
                    </div>

                    <div class="col-lg-3">
                        <label class="form-label">Rentang Harga</label>
                        <select class="form-select">
                            <option value="">Pilih rentang harga</option>
                            <option>Di bawah Rp500.000</option>
                            <option>Rp500.000 - Rp1.000.000</option>
                            <option>Rp1.000.000 - Rp1.500.000</option>
                            <option>Di atas Rp1.500.000</option>
                        </select>
                    </div>

                    <div class="col-lg-2">
                        <button type="button" class="btn btn-sewasini w-100">
                            Cari Kos
                        </button>
                    </div>

                </div>
            </div>

        </div>
    </section>
    <!-- Hero SewaSini End -->


    <!-- KEUNGGULAN -->
    <div class="container-fluid py-5">
        <div class="container">

            <div class="row g-4">

                <div class="col-md-6 col-lg-3">
                    <div class="benefit-card text-center">
                        <div class="benefit-icon">
                            <i class="fas fa-info-circle"></i>
                        </div>
                        <h5>Informasi Kos Lebih Jelas</h5>
                        <p>
                            Dapatkan informasi harga, fasilitas,
                            lokasi, dan kondisi kos dengan lebih jelas.
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="benefit-card text-center">
                        <div class="benefit-icon">
                            <i class="fas fa-search-location"></i>
                        </div>
                        <h5>Pencarian Kos Lebih Mudah</h5>
                        <p>
                            Temukan pilihan kos yang sesuai
                            dengan kebutuhan dan anggaranmu.
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="benefit-card text-center">
                        <div class="benefit-icon">
                            <i class="fas fa-bed"></i>
                        </div>
                        <h5>Informasi Ketersediaan Kamar</h5>
                        <p>
                            Ketahui informasi kamar kos yang
                            tersedia sebelum menentukan pilihan.
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="benefit-card text-center">
                        <div class="benefit-icon">
                            <i class="fas fa-star"></i>
                        </div>
                        <h5>Ulasan dari Penghuni</h5>
                        <p>
                            Lihat pengalaman penghuni sebelumnya
                            sebagai bahan pertimbangan memilih kos.
                        </p>
                    </div>
                </div>

            </div>

        </div>
    </div>
    <!-- KEUNGGULAN END -->


    <!-- REKOMENDASI KOS -->
    @include('partials.rekomendasi-kos')
    <!-- REKOMENDASI KOS END -->


    <!-- TENTANG KAMI -->
    <div class="container-fluid py-5" id="tentang">
        <div class="container py-5">

            <div class="row align-items-center g-5">

                <div class="col-lg-5">
                    <div class="about-illustration">
                        <i class="fas fa-house-user"></i>
                        <span class="about-decoration">
                            <i class="fas fa-key"></i>
                        </span>
                    </div>
                </div>

                <div class="col-lg-7">
                    <h5 class="sewasini-subtitle">Tentang Kami</h5>

                    <h1 class="mb-4">Kenali SewaSini Lebih Dekat</h1>

                    <p class="mb-4">
                        SewaSini merupakan platform pencarian kos yang
                        membantu calon penyewa menemukan tempat tinggal
                        sesuai kebutuhan dengan lebih mudah dan praktis.
                    </p>

                    <p class="mb-4">
                        Kami menyediakan informasi kos yang mencakup
                        lokasi, harga, fasilitas, kondisi kamar, serta
                        ulasan penghuni agar calon penyewa dapat
                        memperoleh gambaran sebelum memilih kos.
                    </p>

                    <div class="row g-3 mb-4">

                        <div class="col-sm-6">
                            <div class="about-point">
                                <i class="fas fa-check-circle"></i>
                                Informasi kos lebih jelas
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="about-point">
                                <i class="fas fa-check-circle"></i>
                                Pencarian lebih praktis
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="about-point">
                                <i class="fas fa-check-circle"></i>
                                Informasi fasilitas kos
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="about-point">
                                <i class="fas fa-check-circle"></i>
                                Ulasan penghuni
                            </div>
                        </div>

                    </div>

                    <a href="{{ route('kos.public') }}" class="btn btn-sewasini">
                        Temukan Kos
                    </a>

                </div>

            </div>

        </div>
    </div>
    <!-- TENTANG KAMI END -->


    <!-- ULASAN PENGHUNI START -->
    <div class="container-fluid sewasini-public-review" id="ulasan">
        <div class="container pt-5 pb-0">

            <div class="text-center mx-auto mb-5" style="max-width: 700px;">
                <h5 class="sewasini-subtitle">Ulasan Penghuni</h5>
                <h1 class="mb-3">Pengalaman Mereka Menemukan Kos</h1>
                <p class="text-muted">
                    Lihat pengalaman pengguna dalam menggunakan SewaSini.
                </p>
            </div>


            {{-- TIGA ULASAN CONTOH --}}
            <div class="row g-4">

                <div class="col-lg-4">
                    <div class="review-card">
                        <div class="review-stars">★★★★★</div>
                        <p>
                            Informasi kos yang ditampilkan cukup jelas,
                            sehingga saya lebih mudah membandingkan kos
                            sebelum memilih tempat tinggal.
                        </p>
                        <h5>Nama Penghuni 1</h5>
                        <span>Penghuni Kos</span>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="review-card">
                        <div class="review-stars">★★★★★</div>
                        <p>
                            Saya terbantu dengan informasi lokasi,
                            harga, dan fasilitas kos yang tersedia.
                            Pencarian kos jadi lebih praktis.
                        </p>
                        <h5>Nama Penghuni 2</h5>
                        <span>Penghuni Kos</span>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="review-card">
                        <div class="review-stars">★★★★★</div>
                        <p>
                            Adanya ulasan dari penghuni lain membantu
                            saya mendapatkan gambaran mengenai kos
                            sebelum memutuskan untuk menyewa.
                        </p>
                        <h5>Nama Penghuni 3</h5>
                        <span>Penghuni Kos</span>
                    </div>
                </div>

            </div>


            {{-- FORM KIRIM ULASAN WEBSITE --}}
            <div class="public-review-form-wrapper" id="form-ulasan-website">

                @if(session('success_ulasan'))
                    <div class="alert alert-success mb-2">
                        {{ session('success_ulasan') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger mb-2">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @auth
                    <form action="{{ route('ulasan.website.store') }}"
                          method="POST"
                          class="public-review-form">

                        @csrf

                        <div class="public-review-form-top">

                            <div class="public-review-user">
                                <div class="public-review-user-icon">
                                    <i class="fas fa-user"></i>
                                </div>

                                <div>
                                    <strong>{{ auth()->user()->name }}</strong>
                                    <span>Bagikan pengalamanmu di SewaSini</span>
                                </div>
                            </div>

                            <div class="public-review-rating">
                                <label for="rating-website">Rating</label>

                                <select name="rating" id="rating-website" required>
                                    <option value="">Pilih</option>

                                    @for($i = 5; $i >= 1; $i--)
                                        <option value="{{ $i }}"
                                            {{ old('rating') == $i ? 'selected' : '' }}>
                                            {{ $i }} Bintang
                                        </option>
                                    @endfor

                                </select>
                            </div>

                        </div>

                        <div class="public-review-form-bottom">

                            <textarea
                                name="komentar"
                                rows="1"
                                maxlength="1000"
                                placeholder="Tulis ulasanmu tentang SewaSini..."
                                required>{{ old('komentar') }}</textarea>

                            <button type="submit" class="public-review-submit">
                                <i class="fas fa-paper-plane"></i>
                                Kirim
                            </button>

                        </div>

                    </form>

               @else

                    <div class="public-review-login">

                        <div class="public-review-login-info">
                            <div class="public-review-login-icon">
                                <i class="fas fa-lock"></i>
                            </div>

                            <div>
                                <strong>Ingin membagikan pengalamanmu?</strong>
                                <span>Login terlebih dahulu untuk menulis ulasan tentang SewaSini.</span>
                            </div>
                        </div>

                        <a href="{{ route('login') }}" class="public-review-login-btn">
                            <i class="fas fa-sign-in-alt"></i>
                            Login Sekarang
                        </a>

                    </div>

                @endauth

            </div>

        </div>
    </div>
    <!-- ULASAN PENGHUNI END -->


    <!-- FOOTER SEWASINI START -->
    <div class="container-fluid sewasini-footer" id="kontak">
        <div class="container">
            <div class="row footer-main align-items-center">

                <!-- Logo dan Sosial Media -->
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

                <!-- Navigasi -->
                <div class="col-lg-2 col-md-6 footer-navigation">
                    <h6>Navigasi</h6>

                    <a href="{{ $homeUrl }}">Beranda</a>
                    <a href="{{ route('tentang.kami') }}">Tentang Kami</a>
                    <a href="{{ route('kos.public') }}">Daftar Kos</a>
                    <a href="{{ route('kontak') }}">Kontak</a>
                </div>

                <!-- Kontak -->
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

                <!-- Ilustrasi Rumah -->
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

        <!-- Copyright -->
        <div class="footer-copyright">
            <p>© 2026 SewaSini. Semua hak dilindungi.</p>
        </div>
    </div>
    <!-- FOOTER SEWASINI END -->


    <!-- Back to Top -->
    <a href="#" class="btn btn-primary border-3 border-primary rounded-circle back-to-top">
        <i class="fa fa-arrow-up"></i>
    </a>


    <!-- JavaScript Libraries -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>

    <script src="{{ asset('assets/lib/easing/easing.min.js') }}"></script>
    <script src="{{ asset('assets/lib/waypoints/waypoints.min.js') }}"></script>
    <script src="{{ asset('assets/lib/lightbox/js/lightbox.min.js') }}"></script>
    <script src="{{ asset('assets/lib/owlcarousel/owl.carousel.min.js') }}"></script>

    <!-- Template Javascript -->
    <script src="{{ asset('assets/js/main.js') }}"></script>

</body>
</html>
