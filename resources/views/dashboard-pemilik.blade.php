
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

    <style>
        :root {
            --mint: #8FB99A;
            --mint-light: #EAF3EC;
            --mint-bg: #F0F5F1;
            --brown: #75452F;
            --dark: #30483B;
            --text: #53675B;
            --muted: #8A9A90;
            --border: #E5EBE6;
            --white: #FFFFFF;
        }

        body {
            margin: 0;
            background: var(--mint-bg);
            font-family: 'Roboto', Arial, sans-serif;
            color: var(--dark);
        }

        .dashboard-pemilik {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar-pemilik {
            width: 245px;
            min-width: 245px;
            background: var(--white);
            min-height: 100vh;
            padding: 25px 18px 20px;
            display: flex;
            flex-direction: column;
            border-right: 1px solid var(--border);
        }

        .sidebar-logo {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 0 3px;
            margin-bottom: 48px;
        }

        .logo-rumah {
            width: 39px;
            height: 39px;
        }

        .sidebar-logo span {
            color: var(--mint);
            font-size: 25px;
            font-weight: 700;
        }

        .sidebar-tagline {
            font-size: 8px;
            color: var(--muted);
            margin-top: -42px;
            margin-bottom: 38px;
            letter-spacing: .3px;
        }

        .sidebar-label {
            color: #84958A;
            font-size: 10px;
            font-weight: 600;
            margin: 0 0 14px 8px;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px 12px;
            margin-bottom: 5px;
            color: #64766A;
            text-decoration: none;
            font-size: 13px;
            border-radius: 9px;
            transition: .2s;
        }

        .sidebar-link i {
            width: 17px;
            text-align: center;
            font-size: 15px;
        }

        .sidebar-link:hover,
        .sidebar-link.active {
            background: #E7F0E9;
            color: #527A5F;
        }

        .sidebar-link.active {
            font-weight: 600;
        }

        .sidebar-spacer {
            flex: 1;
        }

        .sidebar-help {
            background: #F2F6F1;
            border-radius: 13px;
            padding: 17px 14px;
            margin: 25px 0;
            color: #52695A;
        }

        .sidebar-help i {
            color: #648B70;
            font-size: 17px;
            margin-bottom: 9px;
        }

        .sidebar-help h6 {
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .sidebar-help p {
            color: var(--muted);
            font-size: 10px;
            margin-bottom: 10px;
        }

        .sidebar-help a {
            color: #648B70;
            font-size: 10px;
            font-weight: 600;
            text-decoration: none;
        }

        .sidebar-account {
            border-top: 1px solid var(--border);
            padding-top: 15px;
        }

        .sidebar-account small {
            display: block;
            font-size: 10px;
            color: var(--muted);
            margin-bottom: 5px;
        }

        .sidebar-account a {
            color: var(--dark);
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
        }

        .sidebar-account i {
            float: right;
            color: var(--muted);
        }

        /* MAIN */
        .dashboard-main {
            flex: 1;
            min-width: 0;
            padding: 28px 30px;
        }

        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 27px;
        }

        .dashboard-header small {
            color: #648B70;
            font-size: 10px;
            font-weight: 600;
            letter-spacing: .5px;
            text-transform: uppercase;
        }

        .dashboard-header h2 {
            color: var(--dark);
            font-size: 25px;
            font-weight: 700;
            margin: 7px 0 5px;
        }

        .dashboard-header p {
            color: var(--muted);
            font-size: 12px;
            margin: 0;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .notification-btn {
            width: 42px;
            height: 42px;
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 11px;
            color: #66866E;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            position: relative;
        }

        .notification-btn .notification-dot {
            width: 6px;
            height: 6px;
            background: #DDAF55;
            border-radius: 50%;
            position: absolute;
            top: 9px;
            right: 9px;
        }

        .btn-tambah-kos {
            background: var(--brown);
            color: white;
            text-decoration: none;
            border-radius: 9px;
            padding: 12px 20px;
            font-size: 12px;
            font-weight: 600;
            transition: .2s;
        }

        .btn-tambah-kos:hover {
            background: #603923;
            color: white;
        }

        /* STATISTIK */
        .stat-card {
            height: 115px;
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 13px;
            padding: 16px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }

        .stat-card p {
            color: #819087;
            font-size: 11px;
            margin-bottom: 8px;
        }

        .stat-card h3 {
            color: var(--dark);
            font-size: 23px;
            font-weight: 700;
            margin: 0;
        }

        .stat-card small {
            display: block;
            color: #648B70;
            font-size: 9px;
            margin-top: 13px;
        }

        .stat-icon {
            width: 35px;
            height: 35px;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--mint-light);
            color: #648B70;
            font-size: 14px;
        }

        .stat-icon.warning {
            background: #FBF0D0;
            color: #A58A3E;
        }

        .stat-icon.brown {
            background: #F2EAE5;
            color: var(--brown);
        }

        /* KONTEN DASHBOARD */
        .dashboard-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.8fr) minmax(280px, .9fr);
            gap: 18px;
            margin-top: 20px;
        }

        .dashboard-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 13px;
            padding: 19px;
        }

        .card-heading {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            margin-bottom: 18px;
        }

        .card-heading h5 {
            color: var(--dark);
            font-size: 15px;
            font-weight: 700;
            margin: 0 0 6px;
        }

        .card-heading p {
            color: var(--muted);
            font-size: 10px;
            margin: 0;
        }

        .card-heading a {
            color: #648B70;
            font-size: 10px;
            text-decoration: none;
            white-space: nowrap;
        }

        /* TABEL PENGAJUAN */
        .table-pengajuan {
            width: 100%;
            border-collapse: collapse;
        }

        .table-pengajuan thead {
            background: #F5F7F4;
        }

        .table-pengajuan th {
            color: #87968C;
            font-size: 9px;
            font-weight: 600;
            text-transform: uppercase;
            padding: 13px 9px;
        }

        .table-pengajuan td {
            padding: 13px 9px;
            border-bottom: 1px solid var(--border);
            font-size: 10px;
            color: #64766A;
            vertical-align: middle;
        }

        .table-pengajuan td strong {
            display: block;
            color: var(--dark);
            font-size: 10px;
            margin-bottom: 5px;
        }

        .table-pengajuan td small {
            color: var(--muted);
            font-size: 9px;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 6px;
            font-size: 9px;
            white-space: nowrap;
        }

        .status-menunggu {
            background: #FBF0D0;
            color: #9A7B32;
        }

        .status-disetujui {
            background: #E5F0E7;
            color: #527A5F;
        }

        .status-ditolak {
            background: #F8E6E4;
            color: #B65B52;
        }

        .btn-tinjau {
            display: inline-block;
            padding: 7px 13px;
            background: var(--brown);
            color: white;
            border-radius: 7px;
            font-size: 9px;
            text-decoration: none;
            white-space: nowrap;
        }

        .btn-tinjau:hover {
            color: white;
            background: #603923;
        }

        .btn-lihat {
            display: inline-block;
            padding: 7px 13px;
            background: white;
            color: #648B70;
            border: 1px solid var(--border);
            border-radius: 7px;
            font-size: 9px;
            text-decoration: none;
            white-space: nowrap;
        }

        .table-empty {
            text-align: center;
            padding: 35px 10px !important;
            color: var(--muted) !important;
        }

        .table-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 15px;
        }

        .table-footer small {
            color: var(--muted);
            font-size: 9px;
        }

        /* KOLOM KANAN */
        .dashboard-right {
            display: flex;
            flex-direction: column;
            gap: 17px;
        }

        .rating-summary {
            display: flex;
            align-items: center;
            gap: 14px;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--border);
        }

        .rating-number {
            font-size: 30px;
            font-weight: 700;
            color: var(--dark);
        }

        .rating-stars {
            color: #D7A94E;
            font-size: 13px;
            letter-spacing: 1px;
        }

        .rating-summary small {
            color: var(--muted);
            font-size: 9px;
        }

        .rating-label {
            color: #648B70;
            font-size: 9px;
            margin-left: auto;
        }

        .review-item {
            padding-top: 13px;
        }

        .review-item h6 {
            font-size: 10px;
            font-weight: 700;
            color: var(--dark);
            margin: 0 0 6px;
        }

        .review-item p {
            font-size: 10px;
            color: #78877D;
            line-height: 1.6;
            margin-bottom: 7px;
        }

        .review-item small {
            color: var(--muted);
            font-size: 8px;
        }

        .review-item .review-stars {
            float: right;
            color: #D7A94E;
            font-size: 10px;
        }

        /* PROPERTI */
        .property-item {
            display: flex;
            gap: 12px;
            padding: 12px 0;
            border-bottom: 1px solid var(--border);
        }

        .property-item:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .property-icon {
            width: 42px;
            height: 42px;
            min-width: 42px;
            border-radius: 9px;
            background: var(--mint-light);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #648B70;
            font-size: 18px;
        }

        .property-info {
            flex: 1;
            min-width: 0;
        }

        .property-info h6 {
            font-size: 10px;
            font-weight: 700;
            color: var(--dark);
            margin: 0 0 5px;
            text-transform: uppercase;
        }

        .property-info p {
            color: var(--muted);
            font-size: 9px;
            margin: 0 0 7px;
        }

        .property-info small {
            color: #648B70;
            font-size: 9px;
        }

        .property-progress {
            height: 4px;
            background: #E8EEE9;
            border-radius: 10px;
            margin-top: 6px;
            overflow: hidden;
        }

        .property-progress span {
            display: block;
            height: 100%;
            background: #648B70;
            border-radius: 10px;
        }

        .empty-message {
            padding: 25px 10px;
            text-align: center;
            color: var(--muted);
            font-size: 11px;
        }

        .empty-message i {
            display: block;
            font-size: 25px;
            margin-bottom: 10px;
            color: var(--mint);
        }

        @media (max-width: 1100px) {
            .sidebar-pemilik {
                width: 210px;
                min-width: 210px;
            }

            .dashboard-main {
                padding: 25px 20px;
            }

            .dashboard-grid {
                grid-template-columns: 1fr;
            }

            .dashboard-right {
                display: grid;
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 700px) {
            .sidebar-pemilik {
                width: 75px;
                min-width: 75px;
                padding: 20px 10px;
            }

            .sidebar-logo span,
            .sidebar-tagline,
            .sidebar-label,
            .sidebar-link span,
            .sidebar-help,
            .sidebar-account {
                display: none;
            }

            .sidebar-logo {
                justify-content: center;
                margin-bottom: 35px;
            }

            .sidebar-link {
                justify-content: center;
                padding: 13px 5px;
            }

            .sidebar-link i {
                font-size: 17px;
            }

            .dashboard-main {
                padding: 20px 13px;
            }

            .dashboard-header h2 {
                font-size: 19px;
            }

            .dashboard-header p {
                font-size: 10px;
            }

            .btn-tambah-kos {
                padding: 10px;
                font-size: 10px;
            }

            .header-actions {
                gap: 6px;
            }

            .dashboard-right {
                grid-template-columns: 1fr;
            }

            .table-responsive {
                overflow-x: auto;
            }

            .table-pengajuan {
                min-width: 560px;
            }
        }
    </style>
</head>

<body>

@php
   
    $jam = now()->hour;

    if ($jam >= 5 && $jam < 11) {
        $sapaan = 'Selamat Pagi';
    } elseif ($jam >= 11 && $jam < 15) {
        $sapaan = 'Selamat Siang';
    } elseif ($jam >= 15 && $jam < 18) {
        $sapaan = 'Selamat Sore';
    } else {
        $sapaan = 'Selamat Malam';
    }


    $totalKos = $totalKos ?? 0;
    $totalKamar = $totalKamar ?? 0;
    $kamarTerisi = $kamarTerisi ?? 0;
    $kamarTersedia = $kamarTersedia ?? 0;
    $kos = $kos ?? collect();

    $jumlahPengajuanMenunggu = $jumlahPengajuanMenunggu ?? 0;
    $pendapatanBulanIni = $pendapatanBulanIni ?? 0;
@endphp

<div class="dashboard-pemilik">

    <!-- SIDEBAR -->
    <aside class="sidebar-pemilik">

        <div class="sidebar-logo">
            <svg class="logo-rumah" viewBox="0 0 48 42"
                 xmlns="http://www.w3.org/2000/svg">
                <path d="M8 18 L24 6 L40 18 V38 H28 V27 H20 V38 H8 Z"
                      fill="#8FB99A"/>
                <path d="M3 19 L24 3 L45 19"
                      fill="none" stroke="#8FB99A"
                      stroke-width="4" stroke-linecap="round"
                      stroke-linejoin="round"/>
                <path d="M36 7 V14"
                      fill="none" stroke="#8FB99A"
                      stroke-width="4" stroke-linecap="round"/>
            </svg>

            <span>SewaSini</span>
        </div>

        <div class="sidebar-tagline">RUANG NYAMAN, HIDUP TENANG</div>

        <div class="sidebar-menu">

            <p class="sidebar-label">MENU UTAMA</p>

            <a href="{{ route('dashboard.pemilik') }}"
               class="sidebar-link active">
                <i class="fas fa-th-large"></i>
                <span>Dashboard Pemilik</span>
            </a>

            <a href="{{ route('kos.create') }}" class="sidebar-link">
                <i class="fas fa-plus"></i>
                <span>Daftarkan Kos</span>
            </a>

            <a href="{{ route('kos.index') }}" class="sidebar-link">
                <i class="fas fa-building"></i>
                <span>Kelola Kos</span>
            </a>
            <a href="{{ route('pengajuan.pemilik') }}"
            class="kelola-link {{ request()->routeIs('pengajuan.pemilik') ? 'active' : '' }}">
                <i class="fas fa-file-alt"></i>
                <span>Pengajuan Sewa</span>
            </a>
            <a href="{{ route('ulasan.pemilik') }}" class="owner-menu-link">
                <i class="fas fa-star"></i>
                <span>Ulasan</span>
            </a>

            <a href="{{ route('keuangan.pemilik') }}" class="kelola-link">
                <i class="fas fa-wallet"></i>
                <span>Keuangan</span>
            </a>

        </div>

        <div class="sidebar-spacer"></div>

        <div class="sidebar-help">
            <i class="far fa-question-circle"></i>
            <h6>Butuh bantuan?</h6>
            <p>Kami siap membantu Anda.</p>
            <a href="{{ route('kontak') }}">
                Hubungi tim SewaSini
                <i class="fas fa-arrow-up-right-from-square ms-1"></i>
            </a>
        </div>

        <div class="sidebar-account">
            <small>Akun Pemilik</small>
            <a href="{{ route('profile.edit') }}">
                {{ $user->name }}
                <i class="fas fa-chevron-right"></i>
            </a>
        </div>

    </aside>


    <!-- KONTEN UTAMA -->
    <main class="dashboard-main">

        <!-- HEADER -->
        <header class="dashboard-header">

            <div>
                <small>Dashboard Pemilik</small>
                <h2>{{ $sapaan }}, {{ $user->name }} 👋</h2>
                <p>Pantau performa kos dan kelola penyewaan Anda hari ini.</p>
            </div>

            <div class="header-actions">

                <a href="#" class="notification-btn" title="Notifikasi">
                    <i class="far fa-bell"></i>
                    <span class="notification-dot"></span>
                </a>

                <a href="{{ route('kos.create') }}" class="btn-tambah-kos">
                    <i class="fas fa-plus me-2"></i>
                    Tambah Kos
                </a>

            </div>

        </header>


        <!-- STATISTIK -->
        <section class="row g-3">

            <div class="col-6 col-xl-3">
                <div class="stat-card">
                    <div>
                        <p>Total Kos Aktif</p>
                        <h3>{{ $totalKos }}</h3>
                        <small>Properti yang Anda kelola</small>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-building"></i>
                    </div>
                </div>
            </div>

            <div class="col-6 col-xl-3">
                <div class="stat-card">
                    <div>
                        <p>Kamar Terisi</p>
                        <h3>{{ $kamarTerisi }}</h3>
                        <small>Dari {{ $totalKamar }} kamar tersedia</small>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-bed"></i>
                    </div>
                </div>
            </div>

            <div class="col-6 col-xl-3">
                <div class="stat-card">
                    <div>
                        <p>Pengajuan Menunggu</p>
                        <h3>{{ $jumlahPengajuanMenunggu }}</h3>
                        <small>Pengajuan perlu ditinjau</small>
                    </div>
                    <div class="stat-icon warning">
                        <i class="far fa-clock"></i>
                    </div>
                </div>
            </div>

            <div class="col-6 col-xl-3">
                <div class="stat-card">
                    <div>
                        <p>Pendapatan Bulan Ini</p>
                        <h3 style="font-size: 19px;">
                            Rp{{ number_format($pendapatanBulanIni, 0, ',', '.') }}
                        </h3>
                        <small>Ringkasan pendapatan</small>
                    </div>
                    <div class="stat-icon brown">
                        <i class="fas fa-wallet"></i>
                    </div>
                </div>
            </div>

        </section>


        <!-- KONTEN BAWAH -->
        <section class="dashboard-grid">

            <!-- PENGAJUAN SEWA -->
            <div class="dashboard-card">

                <div class="card-heading">
                    <div>
                        <h5>Pengajuan Sewa Terbaru</h5>
                        <p>Kelola calon penghuni dengan lebih mudah.</p>
                    </div>

                    <a href="#">
                        Lihat semua <i class="fas fa-arrow-up-right-from-square ms-1"></i>
                    </a>
                </div>

                <div class="table-responsive">

                    <table class="table-pengajuan">

                        <thead>
                            <tr>
                                <th>Penyewa / Kos</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            @if(isset($pengajuanTerbaru) && $pengajuanTerbaru->count() > 0)

                                @foreach($pengajuanTerbaru as $pengajuan)

                                    @php
                                        $status = strtolower($pengajuan->status ?? 'menunggu');

                                        if ($status === 'disetujui') {
                                            $statusClass = 'status-disetujui';
                                        } elseif ($status === 'ditolak') {
                                            $statusClass = 'status-ditolak';
                                        } else {
                                            $statusClass = 'status-menunggu';
                                        }
                                    @endphp

                                    <tr>
                                        <td>
                                            <strong>
                                                {{ $pengajuan->nama_penyewa ?? 'Penyewa' }}
                                            </strong>
                                            <small>
                                                {{ $pengajuan->nama_kos ?? 'Kos' }}
                                            </small>
                                        </td>

                                        <td>
                                            {{ $pengajuan->created_at
                                                ? \Illuminate\Support\Carbon::parse($pengajuan->created_at)->format('d M Y')
                                                : '-' }}
                                        </td>

                                        <td>
                                            <span class="status-badge {{ $statusClass }}">
                                                {{ ucfirst($status) }}
                                            </span>
                                        </td>

                                        <td>
                                            <a href="{{ route('pengajuan.pemilik') }}" class="btn-tinjau">
                                                Tinjau
                                                <i class="fas fa-arrow-right ms-1"></i>
                                            </a>
                                            
                                        </td>
                                    </tr>

                                @endforeach

                            @else

                                <tr>
                                    <td colspan="4" class="table-empty">
                                        <i class="far fa-folder-open me-2"></i>
                                        Belum ada pengajuan sewa.
                                    </td>
                                </tr>

                            @endif

                        </tbody>

                    </table>

                </div>

                <div class="table-footer">
                    <small>
                        Menampilkan {{ isset($pengajuanTerbaru) ? $pengajuanTerbaru->count() : 0 }}
                        pengajuan terbaru
                    </small>
                    <a href="#" class="btn-lihat">Lihat lainnya</a>
                </div>

            </div>


            <!-- KOLOM KANAN -->
            <div class="dashboard-right">

                <!-- RATING DAN ULASAN -->
                <div class="dashboard-card">

                    <div class="card-heading">
                        <div>
                            <h5>Rating & Ulasan Terbaru</h5>
                            <p>Dari pengalaman penghuni Anda.</p>
                        </div>
                    </div>

                    <div class="rating-summary">

                        <div class="rating-number">
                            {{ number_format($ratingRataRata ?? 0, 1, ',', '.') }}
                        </div>

                        <div>
                            <div class="rating-stars">★★★★★</div>
                            <small>
                                dari {{ $jumlahUlasan ?? 0 }} ulasan
                            </small>
                        </div>

                        <span class="rating-label">Rating</span>

                    </div>

                    @if(isset($ulasanTerbaru) && $ulasanTerbaru->count() > 0)

                        @foreach($ulasanTerbaru as $ulasan)

                            <div class="review-item">

                                <h6>
                                    {{ $ulasan->nama_penyewa ?? 'Penghuni' }}
                                    <span class="review-stars">★★★★★</span>
                                </h6>

                                <p>
                                    "{{ $ulasan->komentar ?? 'Belum ada komentar.' }}"
                                </p>

                                <small>
                                    {{ $ulasan->nama_kos ?? 'Kos' }}
                                </small>

                            </div>

                        @endforeach

                    @else

                        <div class="empty-message">
                            <i class="far fa-comment-dots"></i>
                            Belum ada ulasan terbaru.
                        </div>

                    @endif

                </div>


                <!-- PROPERTI MILIK ANDA -->
                <div class="dashboard-card">

                    <div class="card-heading">
                        <div>
                            <h5>Properti Milik Anda</h5>
                            <p>{{ $totalKos }} kos yang dikelola</p>
                        </div>

                        <a href="{{ route('kos.index') }}">
                            Lihat semua <i class="fas fa-arrow-up-right-from-square ms-1"></i>
                        </a>
                    </div>

                    @forelse($kos->take(4) as $item)

                        <div class="property-item">

                            <div class="property-icon">
                                <i class="far fa-building"></i>
                            </div>

                            <div class="property-info">

                                <h6>{{ $item->nama_kos }}</h6>

                                <p>{{ $item->lokasi }}</p>

                                <small>
                                    {{ $item->kamar_tersedia ?? 0 }} kamar tersedia
                                </small>

                                <div class="property-progress">
                                    <span style="width: 100%;"></span>
                                </div>

                            </div>

                        </div>

                    @empty

                        <div class="empty-message">
                            <i class="fas fa-house"></i>
                            Anda belum mendaftarkan kos.
                            <br>
                            <a href="{{ route('kos.create') }}"
                               style="color: #648B70; text-decoration: none;">
                                Daftarkan kos sekarang
                            </a>
                        </div>

                    @endforelse

                </div>

            </div>

        </section>

    </main>

</div>

<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>

</body>
</html>
