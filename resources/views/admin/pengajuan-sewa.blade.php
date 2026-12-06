
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengajuan Sewa - Admin SewaSini</title>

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

            <a href="{{ route('admin.dashboard') }}">
                <i class="fas fa-chart-pie"></i>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('admin.kos.index') }}">
                <i class="fas fa-building"></i>
                <span>Kelola Kos</span>
            </a>

            <a href="{{ route('admin.pengguna.index') }}">
                <i class="fas fa-users"></i>
                <span>Kelola Pengguna</span>
            </a>

            <a href="{{ route('admin.ulasan.index') }}">
                <i class="fas fa-star"></i>
                <span>Ulasan</span>
            </a>

            <a href="{{ route('admin.pengajuan.index') }}" class="active">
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
                    SewaSini / Dashboard Admin / Pengajuan Sewa
                </div>

                <h1 class="admin-page-title">Pengajuan Sewa</h1>

                <p class="admin-subtitle">
                    Pantau seluruh pengajuan sewa yang dikirim oleh penyewa.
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


        <!-- ALERT -->
        @if(session('success'))
            <div class="admin-alert admin-alert-success">
                <i class="fas fa-check-circle"></i>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="admin-alert admin-alert-error">
                <i class="fas fa-exclamation-circle"></i>
                {{ session('error') }}
            </div>
        @endif


        <!-- STATISTIK -->
        <h2 class="admin-section-title">Ringkasan Pengajuan</h2>

        <section class="admin-stats admin-application-stats">

            <div class="admin-stat-card">
                <div class="admin-stat-top">
                    <span class="admin-stat-label">Total Pengajuan</span>
                    <div class="admin-stat-icon">
                        <i class="fas fa-file-alt"></i>
                    </div>
                </div>

                <div class="admin-stat-number">
                    {{ number_format($jumlahPengajuan) }}
                </div>
            </div>

            <div class="admin-stat-card">
                <div class="admin-stat-top">
                    <span class="admin-stat-label">Menunggu</span>
                    <div class="admin-stat-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                </div>

                <div class="admin-stat-number">
                    {{ number_format($jumlahMenunggu) }}
                </div>
            </div>

            <div class="admin-stat-card">
                <div class="admin-stat-top">
                    <span class="admin-stat-label">Disetujui</span>
                    <div class="admin-stat-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>

                <div class="admin-stat-number">
                    {{ number_format($jumlahDisetujui) }}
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


        <!-- DAFTAR PENGAJUAN -->
        <section class="admin-panel admin-application-panel">

            <div class="admin-panel-heading">
                <div>
                    <h3>Daftar Pengajuan Sewa</h3>
                    <p class="admin-application-description">
                        Seluruh pengajuan dari penyewa yang terdaftar di SewaSini.
                    </p>
                </div>

                <span>{{ $pengajuan->total() }} data</span>
            </div>


            <!-- PENCARIAN DAN FILTER -->
            <form action="{{ route('admin.pengajuan.index') }}"
                  method="GET"
                  class="admin-application-filter">

                <div class="admin-application-search">
                    <i class="fas fa-search"></i>
                    <input
                        type="text"
                        name="q"
                        value="{{ request('q') }}"
                        placeholder="Cari nama penyewa, nomor telepon, atau nama kos..."
                    >
                </div>

                <select name="status" class="admin-application-select">
                    <option value="">Semua Status</option>
                    <option value="menunggu" {{ request('status') == 'menunggu' ? 'selected' : '' }}>
                        Menunggu
                    </option>
                    <option value="disetujui" {{ request('status') == 'disetujui' ? 'selected' : '' }}>
                        Disetujui
                    </option>
                    <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>
                        Ditolak
                    </option>
                </select>

                <button type="submit" class="admin-application-search-button">
                    <i class="fas fa-search"></i>
                    Cari
                </button>

                <a href="{{ route('admin.pengajuan.index') }}"
                   class="admin-application-reset">
                    Reset
                </a>

            </form>


            <!-- TABEL -->
            <div class="admin-application-table-wrapper">

                <table class="admin-table admin-application-table">

                    <thead>
                        <tr>
                            <th>PENYEWA</th>
                            <th>INFORMASI KOS</th>
                            <th>TANGGAL MULAI</th>
                            <th>DURASI</th>
                            <th>STATUS PENGAJUAN</th>
                            <th>PEMBATALAN</th>
                            <th>DETAIL</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($pengajuan as $item)

                            @php
                                $statusClass = match($item->status) {
                                    'menunggu' => 'waiting',
                                    'disetujui' => 'approved',
                                    'ditolak' => 'rejected',
                                    default => 'other',
                                };

                                $statusPembatalan = $item->status_pembatalan ?? 'tidak_ada';

                                $labelPembatalan = ucwords(
                                    str_replace('_', ' ', $statusPembatalan)
                                );
                            @endphp

                            <tr>

                                <!-- PENYEWA -->
                                <td>
                                    <div class="admin-application-person">
                                        <div class="admin-application-avatar">
                                            {{ strtoupper(substr($item->user->name ?? '?', 0, 1)) }}
                                        </div>

                                        <div>
                                            <strong>{{ $item->user->name ?? 'Pengguna tidak tersedia' }}</strong>
                                            <small>{{ $item->nomor_telepon }}</small>
                                        </div>
                                    </div>
                                </td>


                                <!-- KOS -->
                                <td>
                                    <strong class="admin-application-kos">
                                        {{ $item->kos->nama_kos ?? 'Kos tidak tersedia' }}
                                    </strong>
                                </td>


                                <!-- TANGGAL MULAI -->
                                <td>
                                    {{ $item->tanggal_mulai
                                        ? $item->tanggal_mulai->format('d M Y')
                                        : '-' }}
                                </td>


                                <!-- DURASI -->
                                <td>
                                    {{ $item->durasi_sewa }} bulan
                                </td>


                                <!-- STATUS -->
                                <td>
                                    <span class="admin-application-status {{ $statusClass }}">
                                        {{ ucfirst($item->status) }}
                                    </span>
                                </td>


                                <!-- STATUS PEMBATALAN -->
                                <td>
                                    <span class="admin-application-cancellation">
                                        {{ $labelPembatalan }}
                                    </span>
                                </td>


                                <!-- DETAIL -->
                                <td>
                                    <details class="admin-application-details">
                                        <summary>
                                            <i class="fas fa-eye"></i>
                                            Lihat
                                        </summary>

                                        <div class="admin-application-detail-box">

                                            <h4>Detail Pengajuan</h4>

                                            <div>
                                                <strong>Nama Penyewa</strong>
                                                <p>{{ $item->user->name ?? '-' }}</p>
                                            </div>

                                            <div>
                                                <strong>Email</strong>
                                                <p>{{ $item->user->email ?? '-' }}</p>
                                            </div>

                                            <div>
                                                <strong>Nomor Telepon</strong>
                                                <p>{{ $item->nomor_telepon }}</p>
                                            </div>

                                            <div>
                                                <strong>Nama Kos</strong>
                                                <p>{{ $item->kos->nama_kos ?? '-' }}</p>
                                            </div>

                                            <div>
                                                <strong>Tanggal Pengajuan</strong>
                                                <p>{{ $item->created_at->format('d M Y, H:i') }}</p>
                                            </div>

                                            <div>
                                                <strong>Catatan Penyewa</strong>
                                                <p>{{ $item->catatan ?: 'Tidak ada catatan.' }}</p>
                                            </div>

                                            <div>
                                                <strong>Alasan Pembatalan</strong>
                                                <p>{{ $item->alasan_pembatalan ?: 'Tidak ada pembatalan.' }}</p>
                                            </div>

                                            @if($item->diajukan_pembatalan_pada)
                                                <div>
                                                    <strong>Waktu Pengajuan Pembatalan</strong>
                                                    <p>{{ $item->diajukan_pembatalan_pada->format('d M Y, H:i') }}</p>
                                                </div>
                                            @endif

                                            @if($item->diproses_pembatalan_pada)
                                                <div>
                                                    <strong>Waktu Pembatalan Diproses</strong>
                                                    <p>{{ $item->diproses_pembatalan_pada->format('d M Y, H:i') }}</p>
                                                </div>
                                            @endif

                                        </div>
                                    </details>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7">
                                    <div class="admin-application-empty">
                                        <i class="fas fa-folder-open"></i>
                                        <h4>Belum Ada Pengajuan Sewa</h4>
                                        <p>
                                            Data pengajuan sewa akan muncul di halaman ini
                                            setelah penyewa mengirimkan pengajuan.
                                        </p>
                                    </div>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            <!-- PAGINATION -->
            @if($pengajuan->hasPages())
                <div class="admin-application-pagination">
                    {{ $pengajuan->links() }}
                </div>
            @endif

        </section>


        <p class="admin-application-footer">
            © {{ date('Y') }} SewaSini. All Rights Reserved.
        </p>

    </main>

</div>

</body>
</html>
