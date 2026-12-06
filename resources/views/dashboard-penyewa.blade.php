
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Penyewa - SewaSini</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/sewasini.css') }}">
</head>

<body class="tenant-dashboard">

    <div class="tenant-layout">

        <!-- SIDEBAR -->
        <aside class="tenant-sidebar">

            <a href="{{ route('home.public') }}" class="tenant-brand">
                <i class="fas fa-house"></i>
                <span>SewaSini</span>
            </a>

            <div class="tenant-sidebar-label">
                MENU UTAMA
            </div>

            <nav class="tenant-navigation">

                <a href="{{ route('dashboard.penyewa') }}"
                    class="tenant-menu-link active">
                    <i class="fas fa-house"></i>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('pengajuan.penyewa') }}" class="tenant-menu-link">
                    <i class="fas fa-file-signature"></i>
                    <span>Pengajuan Sewa</span>
                </a>

                <a href="{{ route('pembayaran.penyewa') }}"
                    class="tenant-menu-link">
                        <i class="fas fa-wallet"></i>
                        <span>Pembayaran</span>
                    </a>

                <div class="tenant-sidebar-label tenant-sidebar-label-account">
                    AKUN
                </div>

                <a href="{{ route('profile.edit') }}" class="tenant-menu-link">
                    <i class="fas fa-user-pen"></i>
                    <span>Edit Profil</span>
                </a>

                <a href="#pengaturan" class="tenant-menu-link">
                    <i class="fas fa-gear"></i>
                    <span>Pengaturan</span>
                </a>

            </nav>

            <div class="tenant-sidebar-bottom">

                <div class="tenant-help-card">
                    <div class="tenant-help-icon">
                        <i class="fas fa-headset"></i>
                    </div>

                    <h6>Butuh Bantuan?</h6>
                    <p>Hubungi kami jika kamu mengalami kendala.</p>

                    <a href="{{ route('kontak') }}">
                        Hubungi Kami
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <a href="{{ route('home.public') }}" class="tenant-logout-button">
                        <i class="fas fa-home"></i>
                        <span>Kembali ke Home</span>
                    </a>
                </form>

            </div>

        </aside>


        <!-- MAIN CONTENT -->
        <main class="tenant-main">

            <!-- TOPBAR -->
            <header class="tenant-topbar">

                <div>
                    <p class="tenant-topbar-subtitle">HALO, PENYEWA!</p>
                    <h2>Dashboard Saya</h2>
                </div>

                <div class="tenant-profile">

                    <div class="tenant-profile-avatar">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>

                    <div class="tenant-profile-info">
                        <span class="tenant-profile-name">
                            {{ Auth::user()->name }}
                        </span>

                        <span class="tenant-profile-role">
                            Penyewa
                        </span>
                    </div>

                </div>

            </header>


            <!-- CONTENT -->
            <div class="tenant-content">

                <!-- WELCOME -->
                <section class="tenant-welcome">

                    <div class="tenant-welcome-text">
                        <span class="tenant-welcome-label">
                            DASHBOARD PENYEWA
                        </span>

                        <h1>Selamat datang, {{ Auth::user()->name }}!</h1>

                        <p>
                            Pantau pengajuan sewa, informasi kos, dan pembayaranmu
                            dengan lebih mudah melalui SewaSini.
                        </p>
                    </div>

                    <div class="tenant-welcome-icon">
                        <i class="fas fa-house-user"></i>
                    </div>

                </section>


                <!-- RINGKASAN -->
                <section class="tenant-summary-grid">

                    <div class="tenant-summary-card">
                        <div class="tenant-summary-icon mint">
                            <i class="fas fa-file-circle-check"></i>
                        </div>

                        <div class="tenant-summary-info">
                            <p>Status Pengajuan</p>

                            <h3>
                                @if($pengajuan)
                                    @if($pengajuan->status === 'menunggu')
                                        Menunggu
                                    @elseif($pengajuan->status === 'disetujui')
                                        Disetujui
                                    @elseif($pengajuan->status === 'ditolak')
                                        Ditolak
                                    @else
                                        {{ ucfirst($pengajuan->status) }}
                                    @endif
                                @else
                                    Belum Ada
                                @endif
                            </h3>
                        </div>
                    </div>


                    <div class="tenant-summary-card">
                        <div class="tenant-summary-icon brown">
                            <i class="fas fa-house"></i>
                        </div>

                        <div class="tenant-summary-info">
                            <p>Kos yang Diajukan</p>

                            <h3>
                                {{ $pengajuan && $pengajuan->kos ? $pengajuan->kos->nama_kos : '-' }}
                            </h3>
                        </div>
                    </div>


                    <div class="tenant-summary-card">
                        <div class="tenant-summary-icon orange">
                            <i class="fas fa-wallet"></i>
                        </div>

                        <div class="tenant-summary-info">
                            <p>Tagihan Berikutnya</p>

                            <h3>
                                @if($tagihanBerikutnya)
                                    Rp{{ number_format($tagihanBerikutnya->nominal, 0, ',', '.') }}
                                @else
                                    -
                                @endif
                            </h3>
                        </div>
                    </div>


                    <div class="tenant-summary-card">
                        <div class="tenant-summary-icon green">
                            <i class="fas fa-calendar-days"></i>
                        </div>

                        <div class="tenant-summary-info">
                            <p>Jatuh Tempo</p>

                            <h3>
                                @if($tagihanBerikutnya && $tagihanBerikutnya->tanggal_jatuh_tempo)
                                    {{ $tagihanBerikutnya->tanggal_jatuh_tempo->format('d M Y') }}
                                @else
                                    -
                                @endif
                            </h3>
                        </div>
                    </div>

                </section>


                <!-- PENGAJUAN SEWA -->
                <section class="tenant-section" id="pengajuan-sewa">

                    <div class="tenant-section-heading">
                        <div>
                            <span class="tenant-section-label">INFORMASI SEWA</span>
                            <h3>Pengajuan Sewa</h3>
                            <p>Informasi lengkap mengenai pengajuan kos kamu.</p>
                        </div>

                        <i class="fas fa-file-contract tenant-heading-icon"></i>
                    </div>


                    @if($pengajuan)

                        <div class="tenant-card">

                            <div class="tenant-card-header">
                                <div>
                                    <h4>Detail Pengajuan</h4>
                                    <span>
                                        Diajukan pada
                                        {{ $pengajuan->created_at->format('d M Y') }}
                                    </span>
                                </div>

                                <span class="tenant-status
                                    @if($pengajuan->status === 'disetujui') status-approved
                                    @elseif($pengajuan->status === 'ditolak') status-rejected
                                    @else status-pending
                                    @endif">

                                    @if($pengajuan->status === 'menunggu')
                                        Menunggu Konfirmasi
                                    @elseif($pengajuan->status === 'disetujui')
                                        Disetujui
                                    @elseif($pengajuan->status === 'ditolak')
                                        Ditolak
                                    @else
                                        {{ ucfirst($pengajuan->status) }}
                                    @endif

                                </span>
                            </div>


                            <div class="tenant-application-content">

                                <div class="tenant-property-icon">
                                    <i class="fas fa-house"></i>
                                </div>

                                <div class="tenant-property-information">
                                    <h4>
                                        {{ $pengajuan->kos->nama_kos ?? 'Kos tidak ditemukan' }}
                                    </h4>

                                    <p>
                                        <i class="fas fa-location-dot"></i>
                                        {{ $pengajuan->kos->lokasi ?? 'Lokasi tidak tersedia' }}
                                    </p>
                                </div>

                            </div>


                            <div class="tenant-detail-grid">

                                <div class="tenant-detail-item">
                                    <span>Nama Penyewa</span>
                                    <strong>{{ Auth::user()->name }}</strong>
                                </div>

                                <div class="tenant-detail-item">
                                    <span>Nomor Telepon</span>
                                    <strong>{{ $pengajuan->nomor_telepon }}</strong>
                                </div>

                                <div class="tenant-detail-item">
                                    <span>Tanggal Mulai Sewa</span>
                                    <strong>
                                        {{ $pengajuan->tanggal_mulai->format('d M Y') }}
                                    </strong>
                                </div>

                                <div class="tenant-detail-item">
                                    <span>Durasi Sewa</span>
                                    <strong>
                                        {{ $pengajuan->durasi_sewa }}
                                        {{ ($pengajuan->kos->periode_sewa ?? 'bulanan') === 'tahunan' ? 'Tahun' : 'Bulan' }}
                                    </strong>
                                </div>

                                <div class="tenant-detail-item">
                                    <span>Harga Sewa</span>
                                    <strong>
                                        Rp{{ number_format($pengajuan->kos->harga ?? 0, 0, ',', '.') }}
                                        /
                                        {{ ($pengajuan->kos->periode_sewa ?? 'bulanan') === 'tahunan' ? 'tahun' : 'bulan' }}
                                    </strong>
                                </div>

                                <div class="tenant-detail-item">
                                    <span>Tanggal Pengajuan</span>
                                    <strong>
                                        {{ $pengajuan->created_at->format('d M Y') }}
                                    </strong>
                                </div>

                            </div>


                            @if($pengajuan->catatan)
                                <div class="tenant-note">
                                    <strong>Catatan Pengajuan</strong>
                                    <p>{{ $pengajuan->catatan }}</p>
                                </div>
                            @endif


                            @if($pengajuan->status === 'menunggu')
                                <div class="tenant-information-message">
                                    <i class="fas fa-clock"></i>
                                    <div>
                                        <strong>Pengajuan sedang diproses</strong>
                                        <p>
                                            Silakan tunggu pemilik kos memeriksa dan
                                            memberikan konfirmasi terhadap pengajuanmu.
                                        </p>
                                    </div>
                                </div>

                            @elseif($pengajuan->status === 'disetujui')
                                <div class="tenant-information-message success">
                                    <i class="fas fa-circle-check"></i>
                                    <div>
                                        <strong>Pengajuan berhasil disetujui!</strong>
                                        <p>
                                            Pengajuan sewa kamu telah disetujui.
                                            Silakan periksa bagian pembayaran untuk
                                            melihat informasi tagihan.
                                        </p>
                                    </div>
                                </div>

                            @elseif($pengajuan->status === 'ditolak')
                                <div class="tenant-information-message danger">
                                    <i class="fas fa-circle-exclamation"></i>
                                    <div>
                                        <strong>Pengajuan belum dapat diterima</strong>
                                        <p>
                                            Pengajuan sewa kamu ditolak oleh pemilik kos.
                                        </p>
                                    </div>
                                </div>
                            @endif

                        </div>

                    @else

                        <div class="tenant-empty-card">

                            <div class="tenant-empty-icon">
                                <i class="fas fa-house-circle-xmark"></i>
                            </div>

                            <h4>Belum Ada Pengajuan Sewa</h4>

                            <p>
                                Kamu belum mengajukan sewa kos. Yuk, temukan kos
                                yang sesuai dengan kebutuhanmu!
                            </p>

                            <a href="{{ route('kos.public') }}" class="tenant-primary-button">
                                <i class="fas fa-search"></i>
                                Cari Kos Sekarang
                            </a>

                        </div>

                    @endif

                </section>


                <!-- PEMBAYARAN -->
                <section class="tenant-section" id="pembayaran">

                    <div class="tenant-section-heading">
                        <div>
                            <span class="tenant-section-label">TRANSAKSI</span>
                            <h3>Pembayaran</h3>
                            <p>Pantau tagihan dan riwayat pembayaran kos kamu.</p>
                        </div>

                        <i class="fas fa-wallet tenant-heading-icon"></i>
                    </div>


                    @if($pengajuan && $pengajuan->status === 'disetujui')

                        <div class="tenant-card">

                            <div class="tenant-card-header">
                                <div>
                                    <h4>Tagihan Berikutnya</h4>
                                    <span>Informasi pembayaran sewa kos</span>
                                </div>

                                @if($tagihanBerikutnya)
                                    <span class="tenant-status
                                        @if($tagihanBerikutnya->status === 'berhasil') status-approved
                                        @elseif($tagihanBerikutnya->status === 'menunggu_konfirmasi') status-pending
                                        @elseif($tagihanBerikutnya->status === 'ditolak') status-rejected
                                        @else status-unpaid
                                        @endif">

                                        @if($tagihanBerikutnya->status === 'belum_dibayar')
                                            Belum Dibayar
                                        @elseif($tagihanBerikutnya->status === 'menunggu_konfirmasi')
                                            Menunggu Konfirmasi
                                        @elseif($tagihanBerikutnya->status === 'ditolak')
                                            Pembayaran Ditolak
                                        @elseif($tagihanBerikutnya->status === 'berhasil')
                                            Berhasil
                                        @else
                                            {{ ucfirst($tagihanBerikutnya->status) }}
                                        @endif

                                    </span>
                                @endif
                            </div>


                            @if($tagihanBerikutnya)

                                <div class="tenant-bill-content">

                                    <div class="tenant-bill-amount">
                                        <span>Jumlah Tagihan</span>

                                        <h2>
                                            Rp{{ number_format($tagihanBerikutnya->nominal, 0, ',', '.') }}
                                        </h2>
                                    </div>

                                    <div class="tenant-bill-details">

                                        <div>
                                            <span>Periode Tagihan</span>
                                            <strong>
                                                Periode ke-{{ $tagihanBerikutnya->periode_ke }}
                                            </strong>
                                        </div>

                                        <div>
                                            <span>Jatuh Tempo</span>
                                            <strong>
                                                {{ $tagihanBerikutnya->tanggal_jatuh_tempo->format('d M Y') }}
                                            </strong>
                                        </div>

                                    </div>

                                    @if(in_array($tagihanBerikutnya->status, ['belum_dibayar', 'ditolak']))

    <div class="tenant-information-message">
        <i class="fas fa-info-circle"></i>

        <div>
            <strong>Tagihan siap dibayar</strong>
            <p>
                Silakan lanjutkan pembayaran dan unggah bukti transfer
                agar pemilik kos dapat memeriksanya.
            </p>
        </div>
    </div>

    <a href="{{ route('pembayaran.form', $tagihanBerikutnya->id) }}"
       class="tenant-primary-button tenant-dashboard-pay-button">

        <i class="fas fa-wallet"></i>

        {{ $tagihanBerikutnya->status === 'ditolak' ? 'Bayar Ulang' : 'Bayar Sekarang' }}

    </a>

@elseif($tagihanBerikutnya->status === 'menunggu_konfirmasi')

    <div class="tenant-information-message">
        <i class="fas fa-clock"></i>
        <div>
            <strong>Menunggu Konfirmasi Pemilik</strong>
            <p>
                Bukti transfer sudah dikirim. Silakan tunggu
                pemilik kos memeriksa pembayaranmu.
            </p>
        </div>
    </div>

@endif

                                </div>

                            @else

                                <div class="tenant-empty-payment">
                                    <i class="fas fa-circle-check"></i>
                                    <h4>Belum Ada Tagihan</h4>
                                    <p>
                                        Belum ada tagihan yang perlu dibayarkan saat ini.
                                    </p>
                                </div>

                            @endif

                        </div>

                    @elseif($pengajuan && $pengajuan->status === 'menunggu')

                        <div class="tenant-empty-card tenant-payment-not-ready">
                            <div class="tenant-empty-icon">
                                <i class="fas fa-hourglass-half"></i>
                            </div>

                            <h4>Menunggu Persetujuan Pemilik</h4>

                            <p>
                                Pembayaran akan tersedia setelah pemilik kos menyetujui
                                pengajuan sewa kamu.
                            </p>
                        </div>

                    @elseif($pengajuan && $pengajuan->status === 'ditolak')

                        <div class="tenant-empty-card tenant-payment-not-ready">
                            <div class="tenant-empty-icon">
                                <i class="fas fa-circle-exclamation"></i>
                            </div>

                            <h4>Pembayaran Belum Tersedia</h4>

                            <p>
                                Pengajuan sewa kamu belum disetujui sehingga belum
                                ada tagihan pembayaran.
                            </p>
                        </div>

                    @else

                        <div class="tenant-empty-card tenant-payment-not-ready">
                            <div class="tenant-empty-icon">
                                <i class="fas fa-wallet"></i>
                            </div>

                            <h4>Belum Ada Pembayaran</h4>

                            <p>
                                Informasi pembayaran akan muncul setelah kamu
                                mengajukan sewa dan mendapatkan persetujuan.
                            </p>
                        </div>

                    @endif


                    <!-- RIWAYAT PEMBAYARAN -->
                    <div class="tenant-card tenant-history-card">

                        <div class="tenant-card-header">
                            <div>
                                <h4>Riwayat Pembayaran Terakhir</h4>
                                <span>Aktivitas pembayaran kamu</span>
                            </div>
                        </div>

                        @if($pembayaranTerakhir)

                            <div class="tenant-history-item">

                                <div class="tenant-history-icon">
                                    <i class="fas fa-receipt"></i>
                                </div>

                                <div class="tenant-history-information">
                                    <strong>
                                        Pembayaran Periode ke-{{ $pembayaranTerakhir->periode_ke }}
                                    </strong>

                                    <span>
                                        {{ $pembayaranTerakhir->updated_at->format('d M Y') }}
                                    </span>
                                </div>

                                <div class="tenant-history-amount">
                                    <strong>
                                        Rp{{ number_format($pembayaranTerakhir->nominal, 0, ',', '.') }}
                                    </strong>

                                    <span class="tenant-history-status">
                                        {{ str_replace('_', ' ', ucfirst($pembayaranTerakhir->status)) }}
                                    </span>
                                </div>

                            </div>

                        @else

                            <div class="tenant-history-empty">
                                <i class="fas fa-receipt"></i>
                                <p>Belum ada riwayat pembayaran.</p>
                            </div>

                        @endif

                    </div>

                </section>


                <!-- PENGATURAN -->
                <section class="tenant-section" id="pengaturan">

                    <div class="tenant-section-heading">
                        <div>
                            <span class="tenant-section-label">PREFERENSI</span>
                            <h3>Pengaturan</h3>
                            <p>Informasi pengaturan akun SewaSini.</p>
                        </div>

                        <i class="fas fa-gear tenant-heading-icon"></i>
                    </div>


                    <div class="tenant-card tenant-setting-card">

                        <div class="tenant-setting-item">

                            <div class="tenant-setting-icon">
                                <i class="fas fa-user-gear"></i>
                            </div>

                            <div class="tenant-setting-information">
                                <h4>Informasi Akun</h4>
                                <p>
                                    Periksa dan perbarui informasi profil akun kamu.
                                </p>
                            </div>

                            <a href="{{ route('profile.edit') }}" class="tenant-outline-button">
                                Edit Profil
                            </a>

                        </div>


                        <div class="tenant-setting-divider"></div>


                        <div class="tenant-setting-item">

                            <div class="tenant-setting-icon">
                                <i class="fas fa-lock"></i>
                            </div>

                            <div class="tenant-setting-information">
                                <h4>Keamanan Akun</h4>
                                <p>
                                    Jaga keamanan informasi akun SewaSini kamu.
                                </p>
                            </div>

                            <span class="tenant-coming-soon">Segera Hadir</span>

                        </div>

                    </div>

                </section>


                <!-- FOOTER -->
                <footer class="tenant-footer">
                    <p>
                        © {{ date('Y') }} SewaSini.
                        Cari kos, lebih mudah bersama SewaSini!
                    </p>
                </footer>

            </div>

        </main>

    </div>

</body>
</html>
