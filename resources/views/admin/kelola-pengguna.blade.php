
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pengguna - Admin SewaSini</title>

    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
</head>

<body class="admin-body">

<div class="admin-container">

    {{-- SIDEBAR --}}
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

            <a href="{{ route('admin.pengguna.index') }}" class="active">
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


    {{-- KONTEN UTAMA --}}
    <main class="admin-main">

        {{-- TOPBAR --}}
        <div class="admin-topbar">

            <div>
                <div class="admin-breadcrumb">
                    SewaSini / Kelola Pengguna
                </div>

                <h1 class="admin-page-title">Kelola Pengguna</h1>

                <p class="admin-subtitle">
                    Pantau seluruh akun pemilik dan penyewa yang terdaftar di SewaSini.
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


        {{-- NOTIFIKASI --}}
        @if(session('success'))
            <div class="admin-alert admin-alert-success">
                <i class="fas fa-check-circle"></i>
                {{ session('success') }}
            </div>
        @endif


        {{-- RINGKASAN PENGGUNA --}}
        <h2 class="admin-section-title">Ringkasan Pengguna</h2>

        <section class="admin-stats admin-user-stats">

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


        {{-- DAFTAR PENGGUNA --}}
        <section class="admin-panel admin-user-panel">

            <div class="admin-panel-heading">
                <div>
                    <h3>Daftar Pengguna</h3>
                    <p class="admin-user-description">
                        Data seluruh pemilik dan penyewa yang memiliki akun SewaSini.
                    </p>
                </div>

                <span>{{ $pengguna->total() }} Data</span>
            </div>


            {{-- PENCARIAN DAN FILTER --}}
            <form action="{{ route('admin.pengguna.index') }}"
                  method="GET"
                  class="admin-user-filter">

                <div class="admin-user-search">
                    <i class="fas fa-search"></i>

                    <input
                        type="text"
                        name="q"
                        value="{{ request('q') }}"
                        placeholder="Cari nama, email, atau nomor telepon..."
                    >
                </div>

                <select name="jenis_akun" class="admin-user-select">
                    <option value="">Semua Jenis Akun</option>

                    <option value="pemilik"
                        {{ request('jenis_akun') == 'pemilik' ? 'selected' : '' }}>
                        Pemilik
                    </option>

                    <option value="penyewa"
                        {{ request('jenis_akun') == 'penyewa' ? 'selected' : '' }}>
                        Penyewa
                    </option>
                </select>

                <button type="submit" class="admin-button">
                    <i class="fas fa-search"></i>
                    Cari
                </button>

                <a href="{{ route('admin.pengguna.index') }}"
                   class="admin-user-reset">
                    Reset
                </a>

            </form>


            {{-- TABEL PENGGUNA --}}
            <div class="admin-user-table-wrapper">

                <table class="admin-table admin-user-table">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Pengguna</th>
                            <th>Email</th>
                            <th>Nomor Telepon</th>
                            <th>Jenis Akun</th>
                            <th>Tanggal Bergabung</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($pengguna as $index => $user)

                            <tr>

                                <td>
                                    {{ $pengguna->firstItem() + $index }}
                                </td>

                                <td>
                                    <div class="admin-user-name">
                                        <div class="admin-user-avatar">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </div>

                                        <strong>{{ $user->name }}</strong>
                                    </div>
                                </td>

                                <td>
                                    {{ $user->email }}
                                </td>

                                <td>
                                    {{ $user->phone ?: '-' }}
                                </td>

                                <td>
                                    @if($user->jenis_akun === 'pemilik')
                                        <span class="admin-user-role owner">
                                            <i class="fas fa-user-tie"></i>
                                            Pemilik
                                        </span>
                                    @else
                                        <span class="admin-user-role tenant">
                                            <i class="fas fa-user"></i>
                                            Penyewa
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    {{ $user->created_at?->format('d M Y') ?? '-' }}
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="admin-empty">
                                    <i class="fas fa-users"></i>
                                    <p>Pengguna tidak ditemukan.</p>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            {{-- PAGINATION --}}
            @if($pengguna->hasPages())
                <div class="admin-user-pagination">
                    {{ $pengguna->links() }}
                </div>
            @endif

        </section>


        <p class="admin-user-footer">
            © {{ date('Y') }} SewaSini. All Rights Reserved.
        </p>

    </main>

</div>

</body>
</html>
