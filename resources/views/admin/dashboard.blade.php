
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - SewaSini</title>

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

            <a href="{{ route('admin.dashboard') }}" class="active">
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

            <a href="{{ route('admin.pengajuan.index') }}">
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
                    SewaSini / Dashboard Admin
                </div>

                <h1 class="admin-page-title">Dashboard Admin</h1>

                <p class="admin-subtitle">
                    Pantau dan kelola seluruh aktivitas platform SewaSini.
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


        <!-- SUCCESS MESSAGE -->
        @if(session('success'))
            <div class="admin-alert admin-alert-success">
                <i class="fas fa-check-circle"></i>
                {{ session('success') }}
            </div>
        @endif


        <!-- WELCOME -->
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
        @endphp

        <section class="admin-welcome">
            <div>
                <h2>{{ $sapaan }}, {{ auth()->user()->name }}!</h2>
                <p>
                    Selamat datang kembali. Berikut ringkasan aktivitas SewaSini hari ini.
                </p>
            </div>

            <div class="admin-welcome-icon">
                <i class="fas fa-chart-line"></i>
            </div>
        </section>


        <!-- STATISTICS -->
        <h2 class="admin-section-title">Ringkasan Platform</h2>

        <section class="admin-stats">

            <div class="admin-stat-card">
                <div class="admin-stat-top">
                    <span class="admin-stat-label">Total Kos Terdaftar</span>
                    <div class="admin-stat-icon">
                        <i class="fas fa-building"></i>
                    </div>
                </div>

                <div class="admin-stat-number">
                    {{ number_format($totalKos) }}
                </div>
            </div>


            <div class="admin-stat-card">
                <div class="admin-stat-top">
                    <span class="admin-stat-label">Total Pengguna</span>
                    <div class="admin-stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                </div>

                <div class="admin-stat-number">
                    {{ number_format($totalPengguna) }}
                </div>
            </div>


            <div class="admin-stat-card">
                <div class="admin-stat-top">
                    <span class="admin-stat-label">Total Pemilik</span>
                    <div class="admin-stat-icon">
                        <i class="fas fa-user-tie"></i>
                    </div>
                </div>

                <div class="admin-stat-number">
                    {{ number_format($totalPemilik) }}
                </div>
            </div>


            <div class="admin-stat-card">
                <div class="admin-stat-top">
                    <span class="admin-stat-label">Total Penyewa</span>
                    <div class="admin-stat-icon">
                        <i class="fas fa-user"></i>
                    </div>
                </div>

                <div class="admin-stat-number">
                    {{ number_format($totalPenyewa) }}
                </div>
            </div>

        </section>


        <!-- CONTENT PANELS -->
        <section class="admin-content-grid">

            <!-- KOS TERBARU -->
            <div class="admin-panel">

                <div class="admin-panel-heading">
                    <h3>Kos Terbaru Terdaftar</h3>
                    <span>Data terbaru</span>
                </div>

                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Nama Kos</th>
                            <th>Lokasi</th>
                            <th>Harga</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($kosTerbaru as $item)
                            <tr>
                                <td>{{ $item->nama_kos }}</td>
                                <td>{{ $item->lokasi }}</td>
                                <td>
                                    Rp{{ number_format($item->harga, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="admin-empty">
                                    Belum ada kos yang terdaftar.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>


            <!-- AKTIVITAS -->
            <div class="admin-panel">

                <div class="admin-panel-heading">
                    <h3>Informasi Platform</h3>
                    <span>Ringkasan</span>
                </div>

                <div class="admin-activity">
                    <div class="admin-activity-icon">
                        <i class="fas fa-building"></i>
                    </div>

                    <div>
                        <strong>{{ $totalKos }} Kos Terdaftar</strong>
                        <small>Jumlah seluruh kos di SewaSini.</small>
                    </div>
                </div>

                <div class="admin-activity">
                    <div class="admin-activity-icon">
                        <i class="fas fa-user-tie"></i>
                    </div>

                    <div>
                        <strong>{{ $totalPemilik }} Akun Pemilik</strong>
                        <small>Pengguna yang mendaftarkan kos.</small>
                    </div>
                </div>

                <div class="admin-activity">
                    <div class="admin-activity-icon">
                        <i class="fas fa-user"></i>
                    </div>

                    <div>
                        <strong>{{ $totalPenyewa }} Akun Penyewa</strong>
                        <small>Pengguna pencari kos.</small>
                    </div>
                </div>

                <div class="admin-activity">
                    <div class="admin-activity-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>

                    <div>
                        <strong>Admin SewaSini</strong>
                        <small>Panel pengelolaan platform.</small>
                    </div>
                </div>

            </div>

        </section>

        <p style="text-align:center; color:#A49A93; font-size:11px; margin-top:30px;">
            © {{ date('Y') }} SewaSini. All Rights Reserved.
        </p>

    </main>

</div>

</body>
</html>
