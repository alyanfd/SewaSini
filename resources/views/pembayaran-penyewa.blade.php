
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran - SewaSini</title>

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

            <a href="{{ route('pengajuan.penyewa') }}" class="tenant-menu-link">
                <i class="fas fa-file-signature"></i>
                <span>Pengajuan Sewa</span>
            </a>

            <a href="{{ route('pembayaran.penyewa') }}" class="tenant-menu-link active">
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
                <h4>Pembayaran</h4>
                <p>Kelola tagihan dan pantau riwayat pembayaran kos.</p>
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
                    <h3>Pembayaran Saya</h3>
                    <p>Pantau tagihan dan status pembayaran sewa kos kamu.</p>
                </div>
            </div>

            @if (!$pengajuan)

                <div class="tenant-empty-application">
                    <div class="tenant-empty-icon">
                        <i class="fas fa-wallet"></i>
                    </div>

                    <h4>Belum Ada Tagihan Pembayaran</h4>

                    <p>
                        Tagihan pembayaran akan tersedia setelah pengajuan sewa
                        kamu disetujui oleh pemilik kos.
                    </p>

                    <a href="{{ route('pengajuan.penyewa') }}" class="tenant-browse-button">
                        <i class="fas fa-file-signature"></i>
                        Lihat Pengajuan Sewa
                    </a>
                </div>

            @else

                <div class="tenant-payment-summary">

                    <div class="tenant-payment-total">
                        <div class="tenant-payment-total-icon">
                            <i class="fas fa-wallet"></i>
                        </div>

                        <div>
                            <span>Total Pembayaran Berhasil</span>
                            <h3>Rp{{ number_format($totalBerhasil, 0, ',', '.') }}</h3>
                            <small>Akumulasi pembayaran yang telah dikonfirmasi</small>
                        </div>
                    </div>

                    <div class="tenant-payment-stat">
                        <div class="tenant-payment-stat-icon unpaid">
                            <i class="fas fa-file-invoice-dollar"></i>
                        </div>
                        <div>
                            <span>Belum Dibayar</span>
                            <h3>{{ $jumlahBelumDibayar }}</h3>
                            <small>Tagihan perlu dibayar</small>
                        </div>
                    </div>

                    <div class="tenant-payment-stat">
                        <div class="tenant-payment-stat-icon pending">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div>
                            <span>Menunggu Konfirmasi</span>
                            <h3>{{ $jumlahMenunggu }}</h3>
                            <small>Menunggu pemeriksaan pemilik</small>
                        </div>
                    </div>

                </div>

                <div class="tenant-payment-kos">
                    <div class="tenant-payment-kos-icon">
                        <i class="fas fa-house"></i>
                    </div>

                    <div>
                        <span>KOS YANG SEDANG DISEWA</span>
                        <h5>{{ $pengajuan->kos->nama_kos }}</h5>
                        <p>
                            <i class="fas fa-location-dot"></i>
                            {{ $pengajuan->kos->lokasi }}
                        </p>
                    </div>

                    <div class="tenant-payment-kos-price">
                        <span>Harga Sewa</span>
                        <strong>Rp{{ number_format($pengajuan->kos->harga, 0, ',', '.') }}</strong>
                        <small>
                            / {{ $pengajuan->kos->periode_sewa === 'tahunan' ? 'tahun' : 'bulan' }}
                        </small>
                    </div>
                </div>

                @if ($tagihanBerikutnya)
                    <div class="tenant-next-bill">
                        <div class="tenant-next-bill-icon">
                            <i class="fas fa-bell"></i>
                        </div>

                        <div class="tenant-next-bill-info">
                            <span>TAGIHAN YANG PERLU DIPERHATIKAN</span>
                            <h5>Rp{{ number_format($tagihanBerikutnya->nominal, 0, ',', '.') }}</h5>
                            <p>
                                Jatuh tempo:
                                {{ $tagihanBerikutnya->tanggal_jatuh_tempo
                                    ? $tagihanBerikutnya->tanggal_jatuh_tempo->format('d F Y')
                                    : '-' }}
                            </p>
                        </div>

                        <span class="tenant-payment-status unpaid">
                            {{ $tagihanBerikutnya->status === 'ditolak' ? 'Pembayaran Ditolak' : 'Belum Dibayar' }}
                        </span>
                    </div>
                @endif

                <div class="tenant-payment-history">

                    <div class="tenant-payment-history-heading">
                        <div>
                            <h5>Jadwal dan Riwayat Pembayaran</h5>
                            <p>Daftar tagihan sewa dan status pembayarannya.</p>
                        </div>

                        <span class="tenant-payment-count">
                            {{ $pembayarans->count() }} Tagihan
                        </span>
                    </div>

                    @if ($pembayarans->count() > 0)

                        <div class="tenant-payment-table-wrapper">
                            <table class="tenant-payment-table">
                               <thead>
                                    <tr>
                                        <th>Periode</th>
                                        <th>Tanggal Jatuh Tempo</th>
                                        <th>Nominal</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($pembayarans as $pembayaran)

                                        @php
                                            $paymentStatus = [
                                                'belum_dibayar' => [
                                                    'label' => 'Belum Dibayar',
                                                    'class' => 'unpaid'
                                                ],
                                                'menunggu_konfirmasi' => [
                                                    'label' => 'Menunggu Konfirmasi',
                                                    'class' => 'pending'
                                                ],
                                                'berhasil' => [
                                                    'label' => 'Berhasil',
                                                    'class' => 'success'
                                                ],
                                                'ditolak' => [
                                                    'label' => 'Ditolak',
                                                    'class' => 'rejected'
                                                ],
                                            ];

                                            $paymentInfo = $paymentStatus[$pembayaran->status] ?? [
                                                'label' => ucfirst($pembayaran->status),
                                                'class' => 'pending'
                                            ];
                                        @endphp

                                        <tr>
                                            <td>
                                                <strong>Periode {{ $pembayaran->periode_ke }}</strong>
                                                <small>
                                                    {{ $pembayaran->tanggal_mulai?->format('d M Y') ?? '-' }}
                                                    -
                                                    {{ $pembayaran->tanggal_selesai?->format('d M Y') ?? '-' }}
                                                </small>
                                            </td>

                                            <td>
                                                {{ $pembayaran->tanggal_jatuh_tempo?->format('d M Y') ?? '-' }}
                                            </td>

                                            <td>
                                                <strong>
                                                    Rp{{ number_format($pembayaran->nominal, 0, ',', '.') }}
                                                </strong>
                                            </td>

                                            <td>
                                                <span class="tenant-payment-status {{ $paymentInfo['class'] }}">
                                                    {{ $paymentInfo['label'] }}
                                                </span>

                                                @if ($pembayaran->status === 'ditolak' && $pembayaran->catatan_pemilik)
                                                    <small class="tenant-payment-rejection">
                                                        {{ $pembayaran->catatan_pemilik }}
                                                    </small>
                                                @endif
                                            </td>
                                            <td>
                                                @if(in_array($pembayaran->status, ['belum_dibayar', 'ditolak']))

                                                    <a href="{{ route('pembayaran.form', $pembayaran->id) }}"
                                                    class="tenant-pay-button">

                                                        <i class="fas fa-wallet"></i>

                                                        {{ $pembayaran->status === 'ditolak' ? 'Bayar Ulang' : 'Bayar Sekarang' }}

                                                    </a>

                                                @elseif($pembayaran->status === 'menunggu_konfirmasi')

                                                    <span class="tenant-payment-status pending">
                                                        Sedang Diperiksa
                                                    </span>

                                                @else

                                                    <span class="tenant-payment-status success">
                                                        <i class="fas fa-check-circle"></i>
                                                        Selesai
                                                    </span>

                                                @endif
                                            </td>
                                        </tr>

                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                    @else

                        <div class="tenant-payment-empty">
                            <i class="fas fa-calendar-xmark"></i>
                            <h6>Jadwal Pembayaran Belum Tersedia</h6>
                            <p>
                                Jadwal tagihan akan muncul setelah pemilik kos
                                membuat tagihan sewa kamu.
                            </p>
                        </div>

                    @endif

                </div>

            @endif

        </section>
    </main>

</div>

</body>
</html>
