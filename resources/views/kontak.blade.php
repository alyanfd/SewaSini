
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kontak Kami - SewaSini</title>

    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/sewasini.css') }}">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body class="kontak-page">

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
                        <a href="{{ url('/tentang-kami') }}" class="nav-item nav-link">Tentang Kami</a>
                        <a href="{{ url('/daftar-kos') }}" class="nav-item nav-link">Daftar Kos</a>
                        <a href="{{ url('/kontak') }}" class="nav-item nav-link active">Kontak</a>
                    </div>

                    <div class="d-flex align-items-center gap-2">
                        <a href="{{ url('/login') }}"
                            class="btn btn-login-home rounded-pill px-4">
                            Login
                        </a>

                        <a href="{{ url('/daftar-akun') }}"
                            class="btn rounded-pill px-4"
                            style="background-color: #75452F; color: white;">
                            Daftar Akun
                        </a>
                    </div>
                </div>

            </nav>
        </div>
    </div>


    <!-- HERO -->
    <section class="contact-hero">
        <div class="container">
            <div class="contact-hero-content">
                <span class="contact-label">HUBUNGI KAMI</span>

                <h1>
                    Ada yang Ingin
                    <span>Ditanyakan?</span>
                </h1>

                <p>
                    Kami siap mendengarkan pertanyaan, saran, dan masukanmu
                    untuk membantu memberikan pengalaman yang lebih baik
                    bersama SewaSini.
                </p>
            </div>
        </div>
    </section>


    <!-- INFORMASI KONTAK DAN FORM -->
    <section class="contact-main">
        <div class="container">

            <div class="row g-4">

                <!-- INFORMASI KONTAK -->
                <div class="col-lg-5">

                    <div class="contact-information">
                        <span class="contact-section-label">INFORMASI KONTAK</span>

                        <h2>Mari Terhubung dengan Kami</h2>

                        <p class="contact-information-description">
                            Punya pertanyaan atau membutuhkan bantuan?
                            Silakan hubungi kami melalui informasi kontak
                            yang tersedia.
                        </p>

                        <div class="contact-information-item">
                            <div class="contact-information-icon">
                                <i class="fas fa-envelope"></i>
                            </div>

                            <div>
                                <h5>Email</h5>
                                <p>Informasi email akan ditambahkan.</p>
                            </div>
                        </div>

                        <div class="contact-information-item">
                            <div class="contact-information-icon">
                                <i class="fas fa-phone"></i>
                            </div>

                            <div>
                                <h5>Telepon</h5>
                                <p>Informasi nomor telepon akan ditambahkan.</p>
                            </div>
                        </div>

                        <div class="contact-information-item">
                            <div class="contact-information-icon">
                                <i class="fas fa-location-dot"></i>
                            </div>

                            <div>
                                <h5>Alamat</h5>
                                <p>Informasi alamat akan ditambahkan.</p>
                            </div>
                        </div>

                        <div class="contact-decoration">
                            <i class="fas fa-house"></i>
                        </div>

                    </div>

                </div>


                <!-- FORM PESAN -->
                <div class="col-lg-7">

                    <div class="contact-form-card">

                        <span class="contact-section-label">KIRIM PESAN</span>

                        <h2>Hubungi SewaSini</h2>

                        <p>
                            Isi formulir berikut untuk menyampaikan
                            pertanyaan atau pesan kepada kami.
                        </p>

                        <form>

                            <div class="row g-3">

                                <div class="col-md-6">
                                    <label for="nama" class="contact-form-label">
                                        Nama Lengkap
                                    </label>

                                    <input type="text"
                                        id="nama"
                                        class="form-control contact-input"
                                        placeholder="Masukkan nama lengkap">
                                </div>

                                <div class="col-md-6">
                                    <label for="email" class="contact-form-label">
                                        Email
                                    </label>

                                    <input type="email"
                                        id="email"
                                        class="form-control contact-input"
                                        placeholder="Masukkan email">
                                </div>

                                <div class="col-12">
                                    <label for="subjek" class="contact-form-label">
                                        Subjek
                                    </label>

                                    <input type="text"
                                        id="subjek"
                                        class="form-control contact-input"
                                        placeholder="Masukkan subjek pesan">
                                </div>

                                <div class="col-12">
                                    <label for="pesan" class="contact-form-label">
                                        Pesan
                                    </label>

                                    <textarea id="pesan"
                                        class="form-control contact-input"
                                        rows="5"
                                        placeholder="Tuliskan pesanmu di sini"></textarea>
                                </div>

                                <div class="col-12">
                                    <button type="button"
                                        class="btn contact-submit-button"
                                        disabled>
                                        Kirim Pesan
                                        <i class="fas fa-paper-plane ms-2"></i>
                                    </button>

                                    <small class="contact-form-note">
                                        Formulir pengiriman pesan belum diaktifkan.
                                    </small>
                                </div>

                            </div>

                        </form>

                    </div>

                </div>

            </div>

        </div>
    </section>


    <!-- CTA -->
    <section class="contact-cta">
        <div class="container">
            <div class="contact-cta-content">

                <div class="contact-cta-icon">
                    <i class="fas fa-house"></i>
                </div>

                <h2>Temukan Kos yang Tepat Bersama SewaSini</h2>

                <p>
                    Jelajahi berbagai pilihan kos dan temukan tempat tinggal
                    yang sesuai dengan kebutuhanmu.
                </p>

                <a href="{{ url('/daftar-kos') }}" class="btn contact-cta-button">
                    Jelajahi Daftar Kos
                    <i class="fas fa-arrow-right ms-2"></i>
                </a>

            </div>
        </div>
    </section>


    <!-- FOOTER -->
    <footer class="contact-footer">
        <div class="container">

            <div class="row g-4">

                <div class="col-lg-5">
                    <h3>
                        <i class="fas fa-house me-2"></i>
                        SewaSini
                    </h3>

                    <p>
                        Cari kos, lebih mudah bersama SewaSini!
                    </p>
                </div>

                <div class="col-lg-3 col-md-6">
                    <h5>Halaman</h5>

                    <a href="{{ url('/') }}">Home</a>
                    <a href="{{ url('/tentang-kami') }}">Tentang Kami</a>
                    <a href="{{ url('/daftar-kos') }}">Daftar Kos</a>
                    <a href="{{ url('/kontak') }}">Kontak</a>
                </div>

                <div class="col-lg-4 col-md-6">
                    <h5>Akun</h5>

                    <a href="{{ url('/login') }}">Login</a>
                    <a href="{{ url('/daftar-akun') }}">Daftar Akun</a>
                </div>

            </div>

            <div class="contact-footer-bottom">
                <p class="mb-0">
                    © 2026 SewaSini. All Rights Reserved.
                </p>
            </div>

        </div>
    </footer>


    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>

</body>
</html>
