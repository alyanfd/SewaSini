
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengajuan Sewa - SewaSini</title>

    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/sewasini.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>

<body class="tenant-page">

    <div class="tenant-layout">

        <aside class="tenant-sidebar">
            <a href="{{ route('home.public') }}" class="tenant-brand">
                <i class="fas fa-house"></i>
                <span>SewaSini</span>
            </a>

            <div class="tenant-profile">
                <div class="tenant-avatar">
                    <i class="fas fa-user"></i>
                </div>
                <div>
                    <h6>{{ Auth::user()->name }}</h6>
                    <span>Penyewa</span>
                </div>
            </div>

            <p class="tenant-menu-title">MENU UTAMA</p>

            <nav class="tenant-menu">
                <a href="{{ route('dashboard.penyewa') }}" class="tenant-menu-link">
                    <i class="fas fa-house"></i>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('pengajuan.penyewa') }}" class="tenant-menu-link active">
                    <i class="fas fa-file-signature"></i>
                    <span>Pengajuan Sewa</span>
                </a>

                <a href="{{ route('pembayaran.penyewa') }}"
                    class="tenant-menu-link">
                        <i class="fas fa-wallet"></i>
                        <span>Pembayaran</span>
                    </a>

                <a href="{{ route('profile.edit') }}" class="tenant-menu-link">
                    <i class="fas fa-user-edit"></i>
                    <span>Edit Profil</span>
                </a>

                <a href="#" class="tenant-menu-link">
                    <i class="fas fa-gear"></i>
                    <span>Pengaturan</span>
                </a>
            </nav>

            <div class="tenant-sidebar-bottom">
                <div class="tenant-help">
                    <i class="fas fa-circle-question"></i>
                    <h6>Butuh Bantuan?</h6>
                    <p>Hubungi kami jika mengalami kendala saat menggunakan SewaSini.</p>
                    <a href="{{ route('kontak') }}">Hubungi Kami</a>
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

        <main class="tenant-main">

            <header class="tenant-topbar">
                <div>
                    <h4>Pengajuan Sewa</h4>
                    <p>Informasi dan perkembangan pengajuan kos kamu.</p>
                </div>

                <div class="tenant-topbar-user">
                    <div class="tenant-topbar-avatar">
                        <i class="fas fa-user"></i>
                    </div>
                    <span>{{ Auth::user()->name }}</span>
                </div>
            </header>

            <section class="tenant-content">

                <div class="tenant-page-heading">
                    <div>
                        <h3>Pengajuan Sewa Saya</h3>
                        <p>Pantau status pengajuan dan detail kos yang kamu pilih.</p>
                    </div>

                    <a href="{{ route('kos.public') }}" class="tenant-browse-button">
                        <i class="fas fa-search"></i>
                        Cari Kos
                    </a>
                </div>

                @if (session('success'))
                    <div class="tenant-alert success">
                        <i class="fas fa-circle-check"></i>
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="tenant-alert error">
                        <i class="fas fa-circle-exclamation"></i>
                        {{ session('error') }}
                    </div>
                @endif

                @if ($pengajuan)

                    @php
                        $status = $pengajuan->status;

                        $statusInfo = [
                            'menunggu' => [
                                'label' => 'Menunggu Konfirmasi',
                                'class' => 'waiting',
                                'icon' => 'fa-clock'
                            ],
                            'disetujui' => [
                                'label' => 'Disetujui',
                                'class' => 'approved',
                                'icon' => 'fa-circle-check'
                            ],
                            'ditolak' => [
                                'label' => 'Ditolak',
                                'class' => 'rejected',
                                'icon' => 'fa-circle-xmark'
                            ],
                        ];

                        $info = $statusInfo[$status] ?? [
                            'label' => ucfirst($status),
                            'class' => 'waiting',
                            'icon' => 'fa-circle-info'
                        ];

                        $fotoKos = $pengajuan->kos->foto[0] ?? null;
                    @endphp

                    <div class="tenant-application-card">

                        <div class="tenant-application-header">
                            <div>
                                <span class="tenant-section-label">PENGAJUAN SAYA</span>
                                <h5>Detail Pengajuan Kos</h5>
                            </div>

                            <span class="tenant-status {{ $info['class'] }}">
                                <i class="fas {{ $info['icon'] }}"></i>
                                {{ $info['label'] }}
                            </span>
                        </div>

                        <div class="tenant-kos-preview">

                            <div class="tenant-kos-image">
                                @if ($fotoKos)
                                    <img src="{{ asset('storage/' . ltrim($fotoKos, '/')) }}"
                                        alt="Foto {{ $pengajuan->kos->nama_kos }}">
                                @else
                                    <div class="tenant-kos-no-image">
                                        <i class="fas fa-house"></i>
                                        <span>Foto kos belum tersedia</span>
                                    </div>
                                @endif
                            </div>

                            <div class="tenant-kos-information">
                                <span class="tenant-kos-category">
                                    {{ ucfirst($pengajuan->kos->kategori ?? 'Kos') }}
                                </span>

                                <h3>{{ $pengajuan->kos->nama_kos }}</h3>

                                <p>
                                    <i class="fas fa-location-dot"></i>
                                    {{ $pengajuan->kos->lokasi }}
                                </p>

                                <div class="tenant-kos-price">
                                    Rp{{ number_format($pengajuan->kos->harga, 0, ',', '.') }}
                                    <span>/ {{ $pengajuan->kos->periode_sewa === 'tahunan' ? 'tahun' : 'bulan' }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="tenant-application-divider"></div>

                        <div class="tenant-detail-heading">
                            <i class="fas fa-clipboard-list"></i>
                            <h6>Informasi Pengajuan</h6>
                        </div>

                        <div class="tenant-detail-grid">

                            <div class="tenant-detail-item">
                                <span><i class="fas fa-calendar-plus"></i> Tanggal Pengajuan</span>
                                <strong>{{ $pengajuan->created_at->format('d F Y') }}</strong>
                            </div>

                            <div class="tenant-detail-item">
                                <span><i class="fas fa-calendar-check"></i> Tanggal Mulai Sewa</span>
                                <strong>{{ $pengajuan->tanggal_mulai->format('d F Y') }}</strong>
                            </div>

                            <div class="tenant-detail-item">
                                <span><i class="fas fa-hourglass-half"></i> Durasi Sewa</span>
                                <strong>
                                    {{ $pengajuan->durasi_sewa }}
                                    {{ $pengajuan->kos->periode_sewa === 'tahunan' ? 'Tahun' : 'Bulan' }}
                                </strong>
                            </div>

                            <div class="tenant-detail-item">
                                <span><i class="fas fa-phone"></i> Nomor Telepon</span>
                                <strong>{{ $pengajuan->nomor_telepon }}</strong>
                            </div>

                        </div>

                        <div class="tenant-note-box">
                            <span><i class="fas fa-comment-dots"></i> Catatan untuk Pemilik</span>
                            <p>
                                {{ $pengajuan->catatan ?: 'Tidak ada catatan yang diberikan.' }}
                            </p>
                        </div>

                        <div class="tenant-application-status-info {{ $info['class'] }}">
                            <div class="status-info-icon">
                                <i class="fas {{ $info['icon'] }}"></i>
                            </div>

                            <div>
                                <h6>{{ $info['label'] }}</h6>

                                @if ($status === 'menunggu')
                                    <p>Pengajuan kamu sedang menunggu konfirmasi dari pemilik kos. Silakan cek kembali halaman ini secara berkala.</p>
                                @elseif ($status === 'disetujui')
                                    <p>Selamat! Pengajuan kos kamu telah disetujui. Silakan lanjutkan proses pembayaran melalui halaman Pembayaran.</p>
                                @elseif ($status === 'ditolak')
                                    <p>Mohon maaf, pengajuan kos kamu belum dapat diterima oleh pemilik kos.</p>
                                @else
                                    <p>Status pengajuan kamu sedang diperbarui.</p>
                                @endif
                            </div>
                        </div>

                    </div>

                @else

                    <div class="tenant-empty-application">
                        <div class="tenant-empty-icon">
                            <i class="fas fa-file-circle-question"></i>
                        </div>

                        <h4>Belum Ada Pengajuan Sewa</h4>

                        <p>
                            Kamu belum mengajukan kos. Yuk, temukan kos yang sesuai
                            dengan kebutuhan dan mulai perjalanan barumu!
                        </p>

                        <a href="{{ route('kos.public') }}" class="tenant-browse-button">
                            <i class="fas fa-search"></i>
                            Cari Kos Sekarang
                        </a>
                    </div>

                @endif

            </section>
        </main>
    </div>

</body>
</html>
