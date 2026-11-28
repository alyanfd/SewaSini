
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Pemilik | SewaSini</title>

    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/sewasini.css') }}">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

<div class="dashboard-pemilik">

    <!-- SIDEBAR -->
    <aside class="sidebar-pemilik">

        <!-- LOGO SEWASINI -->
        <div class="sidebar-logo">

            <svg class="logo-rumah" viewBox="0 0 48 42"
                 xmlns="http://www.w3.org/2000/svg">

                <path d="M8 18 L24 6 L40 18 V38 H28 V27 H20 V38 H8 Z"
                      fill="#8FB99A"/>

                <path d="M3 19 L24 3 L45 19"
                      fill="none"
                      stroke="#8FB99A"
                      stroke-width="4"
                      stroke-linecap="round"
                      stroke-linejoin="round"/>

                <path d="M36 7 V14"
                      fill="none"
                      stroke="#8FB99A"
                      stroke-width="4"
                      stroke-linecap="round"/>
            </svg>

            <span>SewaSini</span>

        </div>

        <!-- MENU -->
        <div class="sidebar-menu">

            <p class="sidebar-label">MENU UTAMA</p>

            <a href="{{ route('dashboard.pemilik') }}" class="sidebar-link active">
                <i class="fas fa-chart-pie"></i>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('profile.edit') }}" class="sidebar-link">
                <i class="fas fa-user-edit"></i>
                <span>Edit Profil Saya</span>
            </a>

            <a href="{{ route('kos.index') }}" class="sidebar-link">
                <i class="fas fa-building"></i>
                <span>Kelola Kos</span>
            </a>

            <a href="#" class="sidebar-link">
                <i class="fas fa-wallet"></i>
                <span>Keuangan</span>
            </a>

            <a href="#" class="sidebar-link">
                <i class="fas fa-star"></i>
                <span>Ulasan</span>
            </a>

            <p class="sidebar-label mt-4">LAINNYA</p>

            <a href="#" class="sidebar-link">
                <i class="fas fa-gear"></i>
                <span>Pengaturan</span>
            </a>

        </div>

        <!-- LOGOUT -->
        <div class="sidebar-bottom">

            <a href="{{ route('logout') }}"
               class="sidebar-link"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">

                <i class="fas fa-right-from-bracket"></i>
                <span>Logout</span>
            </a>

            <form id="logout-form"
                  action="{{ route('logout') }}"
                  method="POST"
                  class="d-none">
                @csrf
            </form>

        </div>

    </aside>


    <!-- KONTEN UTAMA -->
    <main class="dashboard-main">

        <!-- HEADER -->
        <header class="dashboard-header">

            <div>
                <h4>Dashboard</h4>
                <p>Selamat datang kembali, {{ Auth::user()->name }}!</p>
            </div>

            <div class="dashboard-profile">

                <div class="profile-avatar">
                    <i class="fas fa-user"></i>
                </div>

                <div>
                    <strong>{{ Auth::user()->name }}</strong>
                    <small>Pemilik Kos</small>
                </div>

            </div>

        </header>


        <!-- ISI DASHBOARD -->
        <section class="dashboard-content">

            @if ($totalKos == 0)

                <div class="dashboard-empty">

                    <div class="empty-icon">
                        <i class="fas fa-house-circle-exclamation"></i>
                    </div>

                    <h3>Belum Ada Kos yang Dikelola</h3>

                    <p>
                        Anda belum mendaftarkan kos untuk dikelola.
                        Daftarkan kos pertama Anda untuk mulai mengelola
                        informasi, kamar, keuangan, dan ulasan penyewa.
                    </p>

                    <a href="{{ route('kos.create') }}" class="btn-daftarkan-kos">
                        <i class="fas fa-plus me-2"></i>
                        Daftarkan Kos Anda
                    </a>

                </div>

            @else

                <!-- RINGKASAN -->
                <div class="dashboard-welcome">

                    <div>
                        <h5>Ringkasan Kos Anda</h5>
                        <p>Berikut informasi singkat seluruh kos yang Anda kelola.</p>
                    </div>

                    <a href="{{ route('kos.index') }}" class="btn-kelola-kos">
                        <i class="fas fa-building me-2"></i>
                        Kelola Kos
                    </a>

                </div>


                <!-- STATISTIK -->
                <div class="row g-3 dashboard-statistik">

                    <div class="col-md-6 col-xl-3">
                        <div class="stat-card">
                            <div class="stat-icon mint">
                                <i class="fas fa-building"></i>
                            </div>
                            <div>
                                <p>Total Kos</p>
                                <h3>{{ $totalKos }}</h3>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-xl-3">
                        <div class="stat-card">
                            <div class="stat-icon brown">
                                <i class="fas fa-door-open"></i>
                            </div>
                            <div>
                                <p>Total Kamar</p>
                                <h3>{{ $totalKamar }}</h3>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-xl-3">
                        <div class="stat-card">
                            <div class="stat-icon mint">
                                <i class="fas fa-key"></i>
                            </div>
                            <div>
                                <p>Kamar Tersedia</p>
                                <h3>{{ $kamarTersedia }}</h3>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-xl-3">
                        <div class="stat-card">
                            <div class="stat-icon brown">
                                <i class="fas fa-users"></i>
                            </div>
                            <div>
                                <p>Kamar Terisi</p>
                                <h3>{{ $kamarTerisi }}</h3>
                            </div>
                        </div>
                    </div>

                </div>


                <!-- DAFTAR KOS -->
                <div class="dashboard-section">

                    <div class="section-heading">
                        <div>
                            <h5>Kos yang Anda Kelola</h5>
                            <p>Informasi singkat seluruh properti kos Anda.</p>
                        </div>

                        <a href="{{ route('kos.index') }}">Lihat Semua</a>
                    </div>

                    <div class="row g-3">

                        @foreach ($kos as $item)

                            <div class="col-md-6 col-xl-4">

                                <div class="dashboard-kos-card">

                                    @if (!empty($item->foto))
                                        <img src="{{ asset('storage/' . $item->foto[0]) }}"
                                             alt="{{ $item->nama_kos }}">
                                    @else
                                        <div class="kos-no-image">
                                            <i class="fas fa-house"></i>
                                        </div>
                                    @endif

                                    <div class="dashboard-kos-info">

                                        <h6>{{ $item->nama_kos }}</h6>

                                        <p>
                                            <i class="fas fa-location-dot"></i>
                                            {{ $item->lokasi }}
                                        </p>

                                        <div class="kos-status">

                                            @if ($item->kamar_tersedia > 0)
                                                <span class="status-tersedia">
                                                    {{ $item->kamar_tersedia }} Kamar Tersedia
                                                </span>
                                            @else
                                                <span class="status-penuh">
                                                    Kos Penuh
                                                </span>
                                            @endif

                                        </div>

                                        <a href="{{ route('kos.index') }}"
                                           class="btn-detail-kos">
                                            Kelola Kos
                                            <i class="fas fa-arrow-right ms-1"></i>
                                        </a>

                                    </div>

                                </div>

                            </div>

                        @endforeach

                    </div>

                </div>


                <!-- KEUANGAN DAN ULASAN -->
                <div class="row g-3">

                    <div class="col-lg-7">
                        <div class="dashboard-placeholder">

                            <div class="section-heading">
                                <div>
                                    <h5>Grafik Keuangan</h5>
                                    <p>Ringkasan pemasukan kos Anda.</p>
                                </div>
                                <i class="fas fa-chart-line"></i>
                            </div>

                            <div class="placeholder-content">
                                <i class="fas fa-chart-column"></i>
                                <p>Grafik keuangan akan ditampilkan di sini.</p>
                                <small>
                                    Menunggu sistem pembayaran online terintegrasi.
                                </small>
                            </div>

                        </div>
                    </div>

                    <div class="col-lg-5">
                        <div class="dashboard-placeholder">

                            <div class="section-heading">
                                <div>
                                    <h5>Ulasan Terbaru</h5>
                                    <p>Ulasan dari seluruh kos Anda.</p>
                                </div>
                                <i class="fas fa-star"></i>
                            </div>

                            <div class="placeholder-content">
                                <i class="fas fa-comments"></i>
                                <p>Belum ada ulasan yang ditampilkan.</p>
                                <small>
                                    Ulasan penyewa akan muncul di sini.
                                </small>
                            </div>

                        </div>
                    </div>

                </div>

            @endif

        </section>

    </main>

</div>

</body>
</html>
