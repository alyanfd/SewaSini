
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran - Admin SewaSini</title>

    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
</head>
<body class="admin-body">

<div class="admin-container">

    <!-- SIDEBAR -->
    <aside class="admin-sidebar">

        <a href="{{ route('admin.dashboard') }}" class="admin-brand">
            <i class="fas fa-home"></i>
            <span>SewaSini</span>
        </a>

        <div class="admin-sidebar-label">ADMIN PANEL</div>

        <nav class="admin-menu">

            <a href="{{ route('admin.dashboard') }}"
                class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fas fa-chart-pie"></i>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('admin.kos.index') }}"
                class="{{ request()->routeIs('admin.kos.*') ? 'active' : '' }}">
                <i class="fas fa-building"></i>
                <span>Kelola Kos</span>
            </a>

            <a href="{{ route('admin.pengguna.index') }}"
                class="{{ request()->routeIs('admin.pengguna.*') ? 'active' : '' }}">
                <i class="fas fa-users"></i>
                <span>Kelola Pengguna</span>
            </a>

            <a href="{{ route('admin.ulasan.index') }}"
                class="{{ request()->routeIs('admin.ulasan.*') ? 'active' : '' }}">
                <i class="fas fa-star"></i>
                <span>Ulasan</span>
            </a>

            <a href="{{ route('admin.pengajuan.index') }}"
                class="{{ request()->routeIs('admin.pengajuan.*') ? 'active' : '' }}">
                <i class="fas fa-file-alt"></i>
                <span>Pengajuan Sewa</span>
            </a>

            <a href="{{ route('admin.pembayaran.index') }}"
                class="{{ request()->routeIs('admin.pembayaran.*') ? 'active' : '' }}">
                <i class="fas fa-wallet"></i>
                <span>Pembayaran</span>
            </a>

            <a href="{{ route('admin.laporan.index') }}"
                class="{{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}">
                <i class="fas fa-chart-bar"></i>
                <span>Laporan</span>
            </a>

            <a href="{{ route('admin.register') }}">
                <i class="fas fa-user-plus"></i>
                <span>Daftarkan Admin</span>
            </a>

        </nav>

        <div class="admin-sidebar-bottom">
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="admin-logout">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </button>
            </form>
        </div>

    </aside>


    <!-- MAIN CONTENT -->
    <main class="admin-main">

        <!-- TOPBAR -->
        <div class="admin-topbar">
            <div>
                <div class="admin-breadcrumb">
                    SewaSini / Pembayaran
                </div>

                <h1 class="admin-page-title">Pembayaran</h1>

                <p class="admin-subtitle">
                    Pantau seluruh transaksi pembayaran penyewa di SewaSini.
                </p>
            </div>

            <div class="admin-profile">
                <div class="admin-avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

                <div>
                    <div class="admin-profile-name">
                        {{ auth()->user()->name }}
                    </div>

                    <div class="admin-profile-role">
                        Administrator
                    </div>
                </div>
            </div>
        </div>


        <!-- STATISTIK -->
        <h2 class="admin-section-title">Ringkasan Pembayaran</h2>

        <section class="admin-stats admin-payment-stats">

            <div class="admin-stat-card">
                <div class="admin-stat-top">
                    <span class="admin-stat-label">Total Transaksi</span>
                    <div class="admin-stat-icon">
                        <i class="fas fa-receipt"></i>
                    </div>
                </div>
                <div class="admin-stat-number">
                    {{ number_format($jumlahPembayaran) }}
                </div>
            </div>

            <div class="admin-stat-card">
                <div class="admin-stat-top">
                    <span class="admin-stat-label">Belum Dibayar</span>
                    <div class="admin-stat-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                </div>
                <div class="admin-stat-number">
                    {{ number_format($jumlahBelumDibayar) }}
                </div>
            </div>

            <div class="admin-stat-card">
                <div class="admin-stat-top">
                    <span class="admin-stat-label">Menunggu Konfirmasi</span>
                    <div class="admin-stat-icon">
                        <i class="fas fa-hourglass-half"></i>
                    </div>
                </div>
                <div class="admin-stat-number">
                    {{ number_format($jumlahMenunggu) }}
                </div>
            </div>

            <div class="admin-stat-card">
                <div class="admin-stat-top">
                    <span class="admin-stat-label">Berhasil</span>
                    <div class="admin-stat-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>
                <div class="admin-stat-number">
                    {{ number_format($jumlahBerhasil) }}
                </div>
            </div>

            <div class="admin-stat-card">
                <div class="admin-stat-top">
                    <span class="admin-stat-label">Ditolak</span>
                    <div class="admin-stat-icon">
                        <i class="fas fa-times-circle"></i>
                    </div>
                </div>
                <div class="admin-stat-number">
                    {{ number_format($jumlahDitolak) }}
                </div>
            </div>

        </section>


        <!-- TOTAL PENDAPATAN -->
        <section class="admin-payment-income">
            <div class="admin-payment-income-icon">
                <i class="fas fa-money-bill-wave"></i>
            </div>

            <div>
                <span>Total Pembayaran Berhasil</span>
                <h2>
                    Rp{{ number_format($totalPendapatan, 0, ',', '.') }}
                </h2>
                <small>
                    Akumulasi transaksi yang sudah dikonfirmasi pemilik kos.
                </small>
            </div>
        </section>


        <!-- DAFTAR TRANSAKSI -->
        <section class="admin-panel admin-payment-panel">

            <div class="admin-panel-heading">
                <div>
                    <h3>Daftar Transaksi Pembayaran</h3>
                    <p class="admin-payment-description">
                        Seluruh riwayat pembayaran penyewa.
                    </p>
                </div>

                <span>{{ $pembayaran->total() }} transaksi</span>
            </div>


            <!-- PENCARIAN DAN FILTER -->
            <form action="{{ route('admin.pembayaran.index') }}"
                method="GET"
                class="admin-payment-filter">

                <div class="admin-payment-search">
                    <i class="fas fa-search"></i>
                    <input
                        type="text"
                        name="q"
                        value="{{ request('q') }}"
                        placeholder="Cari penyewa, nomor telepon, atau nama kos..."
                    >
                </div>

                <select name="status" class="admin-payment-select">
                    <option value="">Semua Status</option>
                    <option value="belum_dibayar"
                        {{ request('status') === 'belum_dibayar' ? 'selected' : '' }}>
                        Belum Dibayar
                    </option>
                    <option value="menunggu_konfirmasi"
                        {{ request('status') === 'menunggu_konfirmasi' ? 'selected' : '' }}>
                        Menunggu Konfirmasi
                    </option>
                    <option value="berhasil"
                        {{ request('status') === 'berhasil' ? 'selected' : '' }}>
                        Berhasil
                    </option>
                    <option value="ditolak"
                        {{ request('status') === 'ditolak' ? 'selected' : '' }}>
                        Ditolak
                    </option>
                </select>

                <button type="submit" class="admin-payment-search-button">
                    <i class="fas fa-filter"></i>
                    Filter
                </button>

                <a href="{{ route('admin.pembayaran.index') }}"
                    class="admin-payment-reset">
                    Reset
                </a>

            </form>


            <!-- TABEL -->
            <div class="admin-payment-table-wrapper">

                <table class="admin-table admin-payment-table">
                    <thead>
                        <tr>
                            <th>PENYEWA</th>
                            <th>NAMA KOS</th>
                            <th>PERIODE</th>
                            <th>NOMINAL</th>
                            <th>JATUH TEMPO</th>
                            <th>TANGGAL TRANSFER</th>
                            <th>STATUS</th>
                            <th>BUKTI</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($pembayaran as $item)

                            @php
                                $statusClass = [
                                    'belum_dibayar' => 'unpaid',
                                    'menunggu_konfirmasi' => 'waiting',
                                    'berhasil' => 'success',
                                    'ditolak' => 'rejected',
                                ][$item->status] ?? 'unpaid';

                                $statusLabel = [
                                    'belum_dibayar' => 'Belum Dibayar',
                                    'menunggu_konfirmasi' => 'Menunggu Konfirmasi',
                                    'berhasil' => 'Berhasil',
                                    'ditolak' => 'Ditolak',
                                ][$item->status] ?? ucfirst($item->status);
                            @endphp

                            <tr>
                                <td>
                                    <div class="admin-payment-person">
                                        <div class="admin-payment-avatar">
                                            {{ strtoupper(substr($item->pengajuanSewa->user->name ?? '?', 0, 1)) }}
                                        </div>

                                        <div>
                                            <strong>
                                                {{ $item->pengajuanSewa->user->name ?? 'Pengguna tidak tersedia' }}
                                            </strong>
                                            <small>
                                                {{ $item->pengajuanSewa->nomor_telepon ?? '-' }}
                                            </small>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <strong>
                                        {{ $item->pengajuanSewa->kos->nama_kos ?? 'Kos tidak tersedia' }}
                                    </strong>
                                </td>

                                <td>
                                    Periode {{ $item->periode_ke }}
                                    <small class="admin-payment-date">
                                        {{ $item->tanggal_mulai?->format('d/m/Y') }}
                                        -
                                        {{ $item->tanggal_selesai?->format('d/m/Y') }}
                                    </small>
                                </td>

                                <td class="admin-payment-amount">
                                    Rp{{ number_format($item->nominal, 0, ',', '.') }}
                                </td>

                                <td>
                                    {{ $item->tanggal_jatuh_tempo?->format('d/m/Y') ?? '-' }}
                                </td>

                                <td>
                                    {{ $item->tanggal_transfer?->format('d/m/Y H:i') ?? '-' }}
                                </td>

                                <td>
                                    <span class="admin-payment-status {{ $statusClass }}">
                                        {{ $statusLabel }}
                                    </span>

                                    @if($item->status === 'ditolak' && $item->catatan_pemilik)
                                        <small class="admin-payment-note">
                                            Alasan: {{ $item->catatan_pemilik }}
                                        </small>
                                    @endif
                                </td>

                                <td>
                                    @if($item->bukti_transfer)
                                        <a
                                            href="{{ asset('storage/' . $item->bukti_transfer) }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="admin-payment-proof"
                                        >
                                            <i class="fas fa-image"></i>
                                            Lihat Bukti
                                        </a>
                                    @else
                                        <span class="admin-payment-no-proof">
                                            Belum ada
                                        </span>
                                    @endif
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="8" class="admin-payment-empty">
                                    <i class="fas fa-receipt"></i>
                                    <strong>Belum ada transaksi pembayaran</strong>
                                    <span>
                                        Data pembayaran akan muncul setelah penyewa memiliki tagihan.
                                    </span>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>


            <!-- PAGINATION -->
            @if($pembayaran->hasPages())
                <div class="admin-payment-pagination">
                    {{ $pembayaran->links() }}
                </div>
            @endif

        </section>


        <p class="admin-payment-footer">
            © {{ date('Y') }} SewaSini. All Rights Reserved.
        </p>

    </main>
</div>

</body>
</html>
