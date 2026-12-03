
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Penyewa - SewaSini</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Roboto', Arial, sans-serif;
            background: #F0F5F1;
            color: #34483A;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        .dashboard-container {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 245px;
            background: #FFFFFF;
            border-right: 1px solid #E5EBE6;
            padding: 25px 18px;
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0 12px;
            margin-bottom: 38px;
        }

        .brand-icon {
            width: 38px;
            height: 38px;
            background: #8FB99A;
            color: white;
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .brand-name {
            font-size: 22px;
            font-weight: 700;
            color: #75452F;
        }

        .menu-label {
            font-size: 11px;
            font-weight: 700;
            color: #9AA99D;
            letter-spacing: 1px;
            padding: 0 13px;
            margin-bottom: 12px;
        }

        .sidebar-menu {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px 14px;
            border-radius: 9px;
            color: #68786C;
            font-size: 14px;
            font-weight: 500;
            transition: 0.2s;
        }

        .sidebar-link i {
            width: 18px;
            text-align: center;
            font-size: 15px;
        }

        .sidebar-link:hover,
        .sidebar-link.active {
            background: #EAF3EC;
            color: #527B5C;
        }

        .sidebar-link.active {
            font-weight: 700;
        }

        .sidebar-bottom {
            margin-top: auto;
        }

        .help-card {
            background: #F0F5F1;
            border-radius: 12px;
            padding: 15px;
            margin: 20px 0;
        }

        .help-card i {
            color: #8FB99A;
            font-size: 20px;
            margin-bottom: 10px;
        }

        .help-card h4 {
            font-size: 13px;
            margin-bottom: 6px;
            color: #75452F;
        }

        .help-card p {
            font-size: 11px;
            color: #78877C;
            line-height: 1.5;
            margin-bottom: 10px;
        }

        .help-card a {
            font-size: 12px;
            color: #648B6D;
            font-weight: 700;
        }

        .account-info {
            border-top: 1px solid #E5EBE6;
            padding: 17px 5px 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .account-avatar {
            width: 38px;
            height: 38px;
            background: #EAF3EC;
            color: #648B6D;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .account-text {
            min-width: 0;
        }

        .account-text h4 {
            font-size: 13px;
            color: #35483A;
            margin-bottom: 4px;
        }

        .account-text p {
            font-size: 11px;
            color: #8A998E;
        }

        /* MAIN CONTENT */
        .main-content {
            margin-left: 245px;
            width: calc(100% - 245px);
            padding: 30px 35px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
        }

        .page-heading h1 {
            font-size: 25px;
            color: #75452F;
            margin-bottom: 7px;
        }

        .page-heading p {
            color: #839087;
            font-size: 13px;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .date-info {
            background: white;
            border: 1px solid #E5EBE6;
            padding: 10px 14px;
            border-radius: 9px;
            font-size: 12px;
            color: #748277;
        }

        .date-info i {
            color: #8FB99A;
            margin-right: 6px;
        }

        /* GREETING */
        .welcome-card {
            background: linear-gradient(110deg, #E1EEE4, #F7F9F6);
            border-radius: 15px;
            padding: 27px 30px;
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border: 1px solid #DCE9DF;
        }

        .welcome-card h2 {
            font-size: 21px;
            color: #75452F;
            margin-bottom: 9px;
        }

        .welcome-card p {
            color: #718175;
            font-size: 13px;
            line-height: 1.6;
        }

        .welcome-icon {
            width: 65px;
            height: 65px;
            border-radius: 18px;
            background: white;
            color: #8FB99A;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 29px;
        }

        /* SUMMARY CARDS */
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 17px;
            margin-bottom: 25px;
        }

        .summary-card {
            background: white;
            border: 1px solid #E5EBE6;
            border-radius: 12px;
            padding: 19px;
        }

        .summary-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 17px;
        }

        .summary-icon {
            width: 39px;
            height: 39px;
            background: #EAF3EC;
            color: #719A7A;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
        }

        .summary-card h3 {
            font-size: 12px;
            font-weight: 500;
            color: #87948A;
            margin-bottom: 8px;
        }

        .summary-card .value {
            font-size: 17px;
            font-weight: 700;
            color: #75452F;
            overflow-wrap: anywhere;
        }

        .summary-card .small-text {
            font-size: 11px;
            color: #9AA69D;
            margin-top: 6px;
        }

        /* CONTENT GRID */
        .content-grid {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 20px;
        }

        .content-card {
            background: white;
            border: 1px solid #E5EBE6;
            border-radius: 12px;
            padding: 22px;
            margin-bottom: 20px;
        }

        .card-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .card-heading h3 {
            font-size: 15px;
            color: #75452F;
        }

        .card-heading a {
            color: #719A7A;
            font-size: 12px;
            font-weight: 600;
        }

        .empty-state {
            text-align: center;
            padding: 30px 15px;
        }

        .empty-icon {
            width: 65px;
            height: 65px;
            background: #EAF3EC;
            color: #8FB99A;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            margin: 0 auto 16px;
        }

        .empty-state h4 {
            font-size: 15px;
            color: #75452F;
            margin-bottom: 8px;
        }

        .empty-state p {
            font-size: 12px;
            color: #89968C;
            line-height: 1.6;
            max-width: 330px;
            margin: 0 auto 18px;
        }

        .btn-primary {
            display: inline-block;
            background: #75452F;
            color: white;
            padding: 11px 19px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            transition: 0.2s;
        }

        .btn-primary:hover {
            background: #603824;
            color: white;
        }

        .info-list {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .info-item {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding-bottom: 13px;
            border-bottom: 1px solid #EEF1EE;
            font-size: 12px;
        }

        .info-item:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .info-item span:first-child {
            color: #87948A;
        }

        .info-item span:last-child {
            color: #48594C;
            font-weight: 600;
            text-align: right;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }

        .status-menunggu {
            background: #FFF4DC;
            color: #B48632;
        }

        .status-disetujui {
            background: #E5F3E8;
            color: #54835D;
        }

        .status-ditolak {
            background: #FBE9E7;
            color: #BD655A;
        }

        .payment-empty {
            text-align: center;
            padding: 22px 10px;
            color: #8B988E;
        }

        .payment-empty i {
            font-size: 25px;
            color: #A2BDA7;
            margin-bottom: 12px;
        }

        .payment-empty p {
            font-size: 12px;
            line-height: 1.6;
        }

        .payment-detail {
            background: #F6F9F6;
            border-radius: 10px;
            padding: 15px;
        }

        .payment-detail p {
            font-size: 12px;
            color: #87948A;
            margin-bottom: 8px;
        }

        .payment-detail h3 {
            color: #75452F;
            font-size: 20px;
            margin-bottom: 12px;
        }

        .payment-detail a {
            display: inline-block;
            color: #648B6D;
            font-size: 12px;
            font-weight: 700;
            margin-top: 12px;
        }

        .logout-form {
            margin-top: 8px;
        }

        .logout-button {
            width: 100%;
            border: none;
            background: transparent;
            text-align: left;
            cursor: pointer;
            font-family: inherit;
        }

        /* RESPONSIVE */
        @media (max-width: 1100px) {
            .summary-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 850px) {
            .sidebar {
                width: 75px;
                padding: 22px 10px;
            }

            .brand {
                justify-content: center;
                padding: 0;
            }

            .brand-name,
            .menu-label,
            .sidebar-link span,
            .help-card,
            .account-text {
                display: none;
            }

            .sidebar-link {
                justify-content: center;
                padding: 13px 5px;
            }

            .sidebar-link i {
                font-size: 18px;
            }

            .account-info {
                justify-content: center;
            }

            .main-content {
                margin-left: 75px;
                width: calc(100% - 75px);
                padding: 25px 20px;
            }

            .content-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 550px) {
            .main-content {
                padding: 20px 13px;
            }

            .topbar {
                align-items: flex-start;
                gap: 12px;
                flex-direction: column;
            }

            .summary-grid {
                grid-template-columns: 1fr 1fr;
                gap: 10px;
            }

            .summary-card {
                padding: 14px;
            }

            .summary-card .value {
                font-size: 14px;
            }

            .welcome-card {
                padding: 20px;
            }

            .welcome-card h2 {
                font-size: 17px;
            }

            .welcome-icon {
                width: 48px;
                height: 48px;
                font-size: 21px;
            }

            .content-card {
                padding: 17px;
            }
        }
    </style>
</head>

<body>

<div class="dashboard-container">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <a href="{{ route('dashboard.penyewa') }}" class="brand">
            <div class="brand-icon">
                <i class="fas fa-house"></i>
            </div>
            <span class="brand-name">SewaSini</span>
        </a>

        <p class="menu-label">MENU UTAMA</p>

        <nav class="sidebar-menu">

            <a href="{{ route('dashboard.penyewa') }}" class="sidebar-link active">
                <i class="fas fa-house"></i>
                <span>Dashboard</span>
            </a>

            <a href="#pengajuan-sewa" class="sidebar-link">
                <i class="fas fa-file-signature"></i>
                <span>Pengajuan Sewa</span>
            </a>

            <a href="#pembayaran" class="sidebar-link">
                <i class="fas fa-wallet"></i>
                <span>Pembayaran</span>
            </a>

            <a href="{{ route('profile.edit') }}" class="tenant-menu-link">
                <i class="fas fa-user-edit"></i>
                <span>Edit Profil</span>
            </a>

            <a href="#pengaturan" class="sidebar-link">
                <i class="fas fa-gear"></i>
                <span>Pengaturan</span>
            </a>

        </nav>

        <div class="sidebar-bottom">

            <div class="help-card">
                <i class="fas fa-circle-question"></i>
                <h4>Butuh Bantuan?</h4>
                <p>Hubungi kami jika kamu mengalami kendala saat menggunakan SewaSini.</p>
                <a href="{{ route('kontak') }}">Hubungi Kami →</a>
            </div>

            <div class="account-info">
                <div class="account-avatar">
                    <i class="fas fa-user"></i>
                </div>

                <div class="account-text">
                    <h4>{{ Auth::user()->name }}</h4>
                    <p>Penyewa</p>
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST" class="logout-form">
                @csrf
                <button type="submit" class="sidebar-link logout-button">
                    <i class="fas fa-right-from-bracket"></i>
                    <span>Keluar</span>
                </button>
            </form>

        </div>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">

        <div class="topbar">
            <div class="page-heading">
                <h1>Dashboard Penyewa</h1>
                <p>Kelola informasi sewa kos dan pembayaranmu di sini.</p>
            </div>

            <div class="topbar-right">
                <div class="date-info">
                    <i class="far fa-calendar"></i>
                    {{ now()->translatedFormat('d F Y') }}
                </div>
            </div>
        </div>

        <!-- WELCOME -->
        <section class="welcome-card">
            <div>
                <h2>Halo, {{ Auth::user()->name }}! 👋</h2>
                <p>
                    Selamat datang di dashboard SewaSini.
                    Pantau pengajuan sewa dan informasi pembayaranmu dengan mudah.
                </p>
            </div>

            <div class="welcome-icon">
                <i class="fas fa-house-user"></i>
            </div>
        </section>

        <!-- SUMMARY -->
        <section class="summary-grid">

            <div class="summary-card">
                <div class="summary-top">
                    <div class="summary-icon">
                        <i class="fas fa-file-circle-check"></i>
                    </div>
                </div>

                <h3>Status Pengajuan</h3>

                <div class="value">
                    @if (!$pengajuan)
                        Belum Ada
                    @elseif ($pengajuan->status === 'menunggu')
                        Menunggu
                    @elseif ($pengajuan->status === 'disetujui')
                        Disetujui
                    @elseif ($pengajuan->status === 'ditolak')
                        Ditolak
                    @else
                        {{ ucfirst($pengajuan->status) }}
                    @endif
                </div>

                <p class="small-text">Status pengajuan kosmu</p>
            </div>

            <div class="summary-card">
                <div class="summary-top">
                    <div class="summary-icon">
                        <i class="fas fa-house"></i>
                    </div>
                </div>

                <h3>Kos yang Diajukan</h3>
                <div class="value">
                    {{ $pengajuan?->kos?->nama_kos ?? '-' }}
                </div>
                <p class="small-text">Informasi kos pilihanmu</p>
            </div>

            <div class="summary-card">
                <div class="summary-top">
                    <div class="summary-icon">
                        <i class="fas fa-wallet"></i>
                    </div>
                </div>

                <h3>Tagihan Berikutnya</h3>
                <div class="value">
                    @if ($tagihanBerikutnya)
                        Rp{{ number_format($tagihanBerikutnya->nominal, 0, ',', '.') }}
                    @else
                        -
                    @endif
                </div>
                <p class="small-text">Tagihan pembayaran kos</p>
            </div>

            <div class="summary-card">
                <div class="summary-top">
                    <div class="summary-icon">
                        <i class="far fa-calendar-check"></i>
                    </div>
                </div>

                <h3>Jatuh Tempo</h3>
                <div class="value">
                    @if ($tagihanBerikutnya)
                        {{ \Carbon\Carbon::parse($tagihanBerikutnya->tanggal_jatuh_tempo)->translatedFormat('d M Y') }}
                    @else
                        -
                    @endif
                </div>
                <p class="small-text">Tanggal pembayaran berikutnya</p>
            </div>

        </section>

        <!-- MAIN INFORMATION -->
        <section class="content-grid">

            <div>

                <!-- PENGAJUAN SEWA -->
                <div class="content-card" id="pengajuan-sewa">

                    <div class="card-heading">
                        <h3>Informasi Pengajuan Sewa</h3>
                    </div>

                    @if ($pengajuan)

                        <div class="info-list">

                            <div class="info-item">
                                <span>Nama Kos</span>
                                <span>{{ $pengajuan->kos->nama_kos ?? '-' }}</span>
                            </div>

                            <div class="info-item">
                                <span>Lokasi Kos</span>
                                <span>{{ $pengajuan->kos->lokasi ?? '-' }}</span>
                            </div>

                            <div class="info-item">
                                <span>Tanggal Mulai Sewa</span>
                                <span>{{ $pengajuan->tanggal_mulai->translatedFormat('d F Y') }}</span>
                            </div>

                            <div class="info-item">
                                <span>Durasi Sewa</span>
                                <span>
                                    {{ $pengajuan->durasi_sewa }}
                                    {{ ($pengajuan->kos->periode_sewa ?? 'bulanan') === 'tahunan' ? 'Tahun' : 'Bulan' }}
                                </span>
                            </div>

                            <div class="info-item">
                                <span>Nomor Telepon</span>
                                <span>{{ $pengajuan->nomor_telepon }}</span>
                            </div>

                            <div class="info-item">
                                <span>Status</span>
                                <span>
                                    @if ($pengajuan->status === 'menunggu')
                                        <span class="status status-menunggu">Menunggu Konfirmasi</span>
                                    @elseif ($pengajuan->status === 'disetujui')
                                        <span class="status status-disetujui">Disetujui</span>
                                    @else
                                        <span class="status status-ditolak">{{ ucfirst($pengajuan->status) }}</span>
                                    @endif
                                </span>
                            </div>

                        </div>

                    @else

                        <div class="empty-state">
                            <div class="empty-icon">
                                <i class="fas fa-house-circle-exclamation"></i>
                            </div>

                            <h4>Anda Belum Memiliki Pengajuan Sewa</h4>

                            <p>
                                Yuk, temukan kos yang sesuai dengan kebutuhanmu.
                                Ajukan sewa dan pantau prosesnya melalui dashboard ini.
                            </p>

                            <a href="{{ route('kos.public') }}" class="btn-primary">
                                <i class="fas fa-search"></i>
                                Cari Kos Sekarang
                            </a>
                        </div>

                    @endif

                </div>

                <!-- PEMBAYARAN -->
                <div class="content-card" id="pembayaran">

                    <div class="card-heading">
                        <h3>Informasi Pembayaran</h3>
                    </div>

                    @if ($pengajuan && $pengajuan->status === 'disetujui')

                        @if ($tagihanBerikutnya)

                            <div class="payment-detail">
                                <p>Tagihan yang perlu diperhatikan</p>

                                <h3>
                                    Rp{{ number_format($tagihanBerikutnya->nominal, 0, ',', '.') }}
                                </h3>

                                <div class="info-list">
                                    <div class="info-item">
                                        <span>Jatuh Tempo</span>
                                        <span>
                                            {{ \Carbon\Carbon::parse($tagihanBerikutnya->tanggal_jatuh_tempo)->translatedFormat('d F Y') }}
                                        </span>
                                    </div>

                                    <div class="info-item">
                                        <span>Status Pembayaran</span>
                                        <span>{{ str_replace('_', ' ', ucfirst($tagihanBerikutnya->status)) }}</span>
                                    </div>
                                </div>

                                <a href="#pembayaran">
                                    Lihat Informasi Pembayaran →
                                </a>
                            </div>

                        @else

                            <div class="payment-empty">
                                <i class="fas fa-receipt"></i>
                                <p>
                                    Belum ada informasi tagihan pembayaran.
                                    Informasi tagihan akan muncul setelah tersedia.
                                </p>
                            </div>

                        @endif

                    @else

                        <div class="payment-empty">
                            <i class="fas fa-wallet"></i>
                            <p>
                                Informasi pembayaran akan tersedia setelah pengajuan sewamu disetujui oleh pemilik kos.
                            </p>
                        </div>

                    @endif

                </div>

            </div>

            <!-- RIGHT COLUMN -->
            <div>

                <div class="content-card">
                    <div class="card-heading">
                        <h3>Informasi Akun</h3>
                    </div>

                    <div class="info-list">

                        <div class="info-item">
                            <span>Nama</span>
                            <span>{{ Auth::user()->name }}</span>
                        </div>

                        <div class="info-item">
                            <span>Email</span>
                            <span>{{ Auth::user()->email }}</span>
                        </div>

                        <div class="info-item">
                            <span>Nomor Telepon</span>
                            <span>{{ Auth::user()->phone ?? '-' }}</span>
                        </div>

                        <div class="info-item">
                            <span>Jenis Akun</span>
                            <span>Penyewa</span>
                        </div>

                    </div>
                </div>

                <div class="content-card">
                    <div class="card-heading">
                        <h3>Aktivitas Pembayaran Terakhir</h3>
                    </div>

                    @if ($pembayaranTerakhir && $pembayaranTerakhir->tanggal_transfer)

                        <div class="info-list">
                            <div class="info-item">
                                <span>Jumlah</span>
                                <span>
                                    Rp{{ number_format($pembayaranTerakhir->nominal, 0, ',', '.') }}
                                </span>
                            </div>

                            <div class="info-item">
                                <span>Tanggal Transfer</span>
                                <span>
                                    {{ \Carbon\Carbon::parse($pembayaranTerakhir->tanggal_transfer)->translatedFormat('d M Y') }}
                                </span>
                            </div>

                            <div class="info-item">
                                <span>Status</span>
                                <span>
                                    {{ str_replace('_', ' ', ucfirst($pembayaranTerakhir->status)) }}
                                </span>
                            </div>
                        </div>

                    @else

                        <div class="payment-empty">
                            <i class="fas fa-clock-rotate-left"></i>
                            <p>Belum ada aktivitas pembayaran.</p>
                        </div>

                    @endif
                </div>

                <div class="content-card" id="pengaturan">
                    <div class="card-heading">
                        <h3>Pengaturan</h3>
                    </div>

                    <p style="font-size: 12px; color: #87948A; line-height: 1.6; margin-bottom: 15px;">
                        Perbarui informasi akunmu agar data tetap sesuai.
                    </p>

                    <a href="{{ route('profile.edit') }}" class="tenant-menu-link">
                        <i class="fas fa-user-edit"></i>
                        <span>Edit Profil</span>
                    </a>
                </div>

            </div>

        </section>

    </main>

</div>

</body>
</html>
