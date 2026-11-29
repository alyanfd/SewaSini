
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
        $fotoKos = $kos->foto ?? [];
        $fasilitasKos = $kos->fasilitas ?? [];
        $aturanKos = $kos->aturan ?? [];

        $fotoUtama = is_array($fotoKos) ? ($fotoKos[0] ?? null) : null;
        $jumlahKamarTersedia = (int) ($kos->kamar_tersedia ?? 0);
        $jumlahUlasan = 0;
        $rating = 0;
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


            <!-- FOTO KOS -->
            <div class="detail-image-wrapper">

                @if ($fotoUtama)
                    <img src="{{ asset('storage/' . $fotoUtama) }}"
                        alt="{{ $kos->nama_kos }}">
                @else
                    <div class="d-flex align-items-center justify-content-center"
                        style="min-height: 300px; background-color: #EAF3EC; color: #75452F;">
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
                    </div>
                </div>

                <div class="review-list">

                    <p>Belum ada ulasan untuk kos ini.</p>

                </div>
                @if (session('buka_form_ulasan'))
                    <div class="write-review-form" id="form-ulasan">
                        <h4>Tulis Ulasan</h4>

                        <p>Bagikan pengalamanmu selama tinggal di kos ini.</p>

                        <form>
                            <div class="mb-3">
                                <label class="form-label">Rating</label>
                                <select class="form-select" name="rating">
                                    <option value="">Pilih rating</option>
                                    <option value="5">5 - Sangat Baik</option>
                                    <option value="4">4 - Baik</option>
                                    <option value="3">3 - Cukup</option>
                                    <option value="2">2 - Kurang</option>
                                    <option value="1">1 - Buruk</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Ulasan</label>
                                <textarea class="form-control" name="komentar"
                                    rows="4" placeholder="Ceritakan pengalamanmu..."></textarea>
                            </div>

                            <button type="button" class="btn btn-write-review" disabled>
                                Kirim Ulasan
                            </button>
                            <small class="d-block mt-2 text-muted">
                                Pengiriman ulasan belum dihubungkan ke database.
                            </small>
                        </form>
                    </div>
                @endif


                <!-- TOMBOL TULIS ULASAN -->
                <div class="write-review-box">
                    <div>
                        <h5>Pernah tinggal di kos ini?</h5>
                        <p>Bagikan pengalamanmu untuk membantu calon penyewa lainnya.</p>
                    </div>

                    <a href="{{ route('ulasan.create', $kos->id) }}" class="btn btn-write-review">
                        <i class="fas fa-pen me-2"></i>
                        Tulis Ulasan
                    </a>
                </div>

            </div>

        </div>
    </section>


    <!-- FOOTER -->
    <footer class="detail-footer">
        <div class="container">
            <div class="row align-items-center">

                <div class="col-md-6">
                    <h3>
                        <i class="fas fa-home"></i>
                        SewaSini
                    </h3>

                    <p>
                        Temukan kos yang nyaman dan sesuai dengan kebutuhanmu.
                    </p>
                </div>

                <div class="col-md-6 text-md-end">
                    <p class="mb-0">
                        © 2026 SewaSini. All Rights Reserved.
                    </p>
                </div>

            </div>
        </div>
    </footer>


    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>

</body>
</html>
