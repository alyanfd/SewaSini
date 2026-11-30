
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tentang Kami - SewaSini</title>

    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/sewasini.css') }}">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body class="tentang-kami-page">

    @php
        $user = auth()->user();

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

    <!-- NAVBAR -->
    <div class="container-fluid fixed-top bg-white shadow-sm">
        <div class="container px-0">
            <nav class="navbar navbar-expand navbar-light bg-white py-3">

                <!-- LOGO -->
                <a href="{{ $homeUrl }}" class="navbar-brand">
                    <h1 class="m-0 d-flex align-items-center"
                        style="color: #75452F; font-weight: 700;">
                        <i class="fas fa-home me-2" style="color: #8FB99A;"></i>
                        SewaSini
                    </h1>
                </a>

                <div class="navbar-collapse">

                    <!-- NAVIGASI -->
                    <div class="navbar-nav mx-auto">

                        <a href="{{ $homeUrl }}" class="nav-item nav-link">
                            Home
                        </a>

                        <a href="{{ route('tentang.kami') }}"
                            class="nav-item nav-link active">
                            Tentang Kami
                        </a>

                        <a href="{{ route('kos.public') }}"
                            class="nav-item nav-link">
                            Daftar Kos
                        </a>

                        <a href="{{ route('kontak') }}"
                            class="nav-item nav-link">
                            Kontak
                        </a>

                    </div>

                    <!-- AKUN PENGGUNA -->
                    <div class="d-flex align-items-center gap-2">

                        @auth

                            <span style="color: #75452F;">
                                <i class="fas fa-user-circle me-1"></i>
                                {{ $user->name }}
                            </span>

                        @else

                            <a href="{{ route('login') }}"
                                class="btn btn-login-home rounded-pill px-4">
                                Login
                            </a>

                            <a href="{{ url('/daftar-akun') }}"
                                class="btn rounded-pill px-4"
                                style="background-color: #75452F; color: white;">
                                Daftar Akun
                            </a>

                        @endauth

                    </div>
                </div>

            </nav>
        </div>
    </div>
    <!-- NAVBAR END -->


    <!-- HERO TENTANG KAMI -->
    <section class="about-hero">
        <div class="container">
            <div class="about-hero-content">

                <span class="about-label">TENTANG SEWASINI</span>

                <h1>
                    Kenali Lebih Dekat
                    <span>SewaSini</span>
                </h1>

                <p>
                    Temukan tempat tinggal yang nyaman dengan cara yang lebih
                    mudah, praktis, dan terpercaya bersama SewaSini.
                </p>

                <a href="{{ route('kos.public') }}" class="btn about-hero-button">
                    Jelajahi Kos
                    <i class="fas fa-arrow-right ms-2"></i>
                </a>

            </div>
        </div>
    </section>


    <!-- TENTANG SEWASINI -->
    <section class="about-introduction">
        <div class="container">
            <div class="row align-items-center g-5">

                <div class="col-lg-6">
                    <div class="about-illustration">

                        <img src="{{ asset('assets/img/GAMBARKOS.png') }}"
                            alt="Foto kos SewaSini"
                            class="about-illustration-bg">

                        <div class="about-illustration-overlay"></div>

                        <div class="about-illustration-icon">
                            <i class="fas fa-house"></i>
                        </div>

                        <div class="about-illustration-text">
                            <span>Selamat Datang di</span>
                            <h2>SewaSini</h2>
                            <p>Temukan kos, temukan kenyamanan.</p>
                        </div>

                    </div>
                </div>

                <div class="col-lg-6">
                    <span class="about-section-label">SIAPA KAMI?</span>

                    <h2 class="about-section-title">
                        Satu Tempat untuk Menemukan Kos Impianmu
                    </h2>

                    <p>
                        SewaSini merupakan platform pencarian dan pengelolaan
                        kos yang membantu calon penghuni menemukan tempat
                        tinggal sesuai kebutuhan.
                    </p>

                    <p>
                        Melalui SewaSini, calon penghuni dapat melihat berbagai
                        informasi kos, mulai dari lokasi, harga, fasilitas,
                        hingga ketersediaan kamar. Pemilik kos juga dapat
                        mengelola informasi kosnya dengan lebih mudah.
                    </p>

                    <p>
                        Kami ingin membuat proses mencari dan mengelola kos
                        menjadi lebih sederhana bagi semua pihak.
                    </p>
                </div>

            </div>
        </div>
    </section>


    <!-- VISI DAN MISI -->
    <section class="about-vision-mission">
        <div class="container">

            <div class="about-heading-center">
                <span class="about-section-label">TUJUAN KAMI</span>
                <h2 class="about-section-title">Visi dan Misi SewaSini</h2>
                <p>
                    Menjadi bagian dari pengalaman mencari dan mengelola
                    tempat tinggal yang lebih baik.
                </p>
            </div>

            <div class="row g-4 mt-3">

                <div class="col-md-6">
                    <div class="about-purpose-card">

                        <div class="about-purpose-icon">
                            <i class="fas fa-eye"></i>
                        </div>

                        <h3>Visi</h3>

                        <p>
                            Menjadi platform pencarian dan pengelolaan kos
                            yang memudahkan masyarakat mendapatkan informasi
                            tempat tinggal secara praktis dan jelas.
                        </p>

                    </div>
                </div>

                <div class="col-md-6">
                    <div class="about-purpose-card">

                        <div class="about-purpose-icon">
                            <i class="fas fa-bullseye"></i>
                        </div>

                        <h3>Misi</h3>

                        <ul>
                            <li>Menyediakan informasi kos yang mudah diakses.</li>
                            <li>Memudahkan calon penghuni mencari kos sesuai kebutuhan.</li>
                            <li>Membantu pemilik mengelola informasi kos.</li>
                            <li>Mendukung pengalaman mencari kos yang lebih nyaman.</li>
                        </ul>

                    </div>
                </div>

            </div>
        </div>
    </section>


    <!-- KEUNGGULAN -->
    <section class="about-benefits">
        <div class="container">

            <div class="about-heading-center">
                <span class="about-section-label">KENAPA SEWASINI?</span>

                <h2 class="about-section-title">
                    Mencari Kos Jadi Lebih Mudah
                </h2>

                <p>
                    Berbagai kemudahan untuk membantu proses pencarian kos.
                </p>
            </div>

            <div class="row g-4 mt-3">

                <div class="col-md-6 col-lg-3">
                    <div class="about-benefit-card">

                        <div class="about-benefit-icon">
                            <i class="fas fa-circle-info"></i>
                        </div>

                        <h4>Informasi Lebih Jelas</h4>

                        <p>
                            Lihat informasi kos seperti harga, lokasi,
                            fasilitas, dan deskripsi dalam satu tempat.
                        </p>

                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="about-benefit-card">

                        <div class="about-benefit-icon">
                            <i class="fas fa-magnifying-glass"></i>
                        </div>

                        <h4>Pencarian Lebih Mudah</h4>

                        <p>
                            Temukan pilihan kos berdasarkan informasi
                            yang sesuai dengan kebutuhanmu.
                        </p>

                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="about-benefit-card">

                        <div class="about-benefit-icon">
                            <i class="fas fa-bed"></i>
                        </div>

                        <h4>Informasi Kamar</h4>

                        <p>
                            Ketahui informasi jumlah kamar dan
                            ketersediaan kamar pada kos.
                        </p>

                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="about-benefit-card">

                        <div class="about-benefit-icon">
                            <i class="fas fa-star"></i>
                        </div>

                        <h4>Ulasan Penghuni</h4>

                        <p>
                            Lihat pengalaman penghuni sebagai bahan
                            pertimbangan sebelum memilih kos.
                        </p>

                    </div>
                </div>

            </div>
        </div>
    </section>


    <!-- CARA KERJA -->
    <section class="about-how-it-works">

        <img src="{{ asset('assets/img/kos-2.png') }}"
            alt=""
            aria-hidden="true"
            class="about-how-bg">

        <div class="container">

            <div class="about-heading-center">
                <span class="about-section-label">CARA KERJA</span>

                <h2 class="about-section-title">
                    Mulai Temukan Kos dengan Mudah
                </h2>

                <p>
                    Hanya dengan beberapa langkah, kamu bisa mulai mencari
                    tempat tinggal yang sesuai.
                </p>
            </div>

            <div class="row g-4 mt-3">

                <div class="col-md-4">
                    <div class="about-step-card">

                        <div class="about-step-number">01</div>

                        <div class="about-step-icon">
                            <i class="fas fa-search"></i>
                        </div>

                        <h4>Cari Kos</h4>

                        <p>
                            Buka halaman daftar kos dan temukan berbagai
                            pilihan kos yang tersedia.
                        </p>

                    </div>
                </div>

                <div class="col-md-4">
                    <div class="about-step-card">

                        <div class="about-step-number">02</div>

                        <div class="about-step-icon">
                            <i class="fas fa-clipboard-list"></i>
                        </div>

                        <h4>Lihat Detail</h4>

                        <p>
                            Periksa informasi harga, lokasi, fasilitas,
                            dan ketersediaan kamar.
                        </p>

                    </div>
                </div>

                <div class="col-md-4">
                    <div class="about-step-card">

                        <div class="about-step-number">03</div>

                        <div class="about-step-icon">
                            <i class="fas fa-house-user"></i>
                        </div>

                        <h4>Pilih Kos</h4>

                        <p>
                            Tentukan pilihan kos yang sesuai dan lanjutkan
                            proses pengajuan sewa.
                        </p>

                    </div>
                </div>

            </div>
        </div>
    </section>


    <!-- CTA -->
    <section class="about-cta">
        <div class="container">
            <div class="about-cta-content">

                <h2>Sudah Siap Menemukan Kos yang Tepat?</h2>

                <p>
                    Mulai perjalanan mencari tempat tinggal yang nyaman
                    bersama SewaSini.
                </p>

                <a href="{{ route('kos.public') }}" class="btn about-cta-button">
                    Cari Kos Sekarang
                    <i class="fas fa-arrow-right ms-2"></i>
                </a>

            </div>
        </div>
    </section>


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

</body>
</html>
