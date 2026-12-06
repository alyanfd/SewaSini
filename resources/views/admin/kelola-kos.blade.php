
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kos - Admin SewaSini</title>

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

            <a href="{{ route('admin.kos.index') }}" class="active">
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


    {{-- MAIN CONTENT --}}
    <main class="admin-main">

        {{-- TOPBAR --}}
        <div class="admin-topbar">

            <div>
                <div class="admin-breadcrumb">
                    SewaSini / Kelola Kos
                </div>

                <h1 class="admin-page-title">Kelola Kos</h1>

                <p class="admin-subtitle">
                    Lihat dan pantau seluruh kos yang terdaftar di platform SewaSini.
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


        {{-- RINGKASAN --}}
        <section class="admin-stats admin-kos-stats">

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
                    <span class="admin-stat-label">Data Ditampilkan</span>

                    <div class="admin-stat-icon">
                        <i class="fas fa-list"></i>
                    </div>
                </div>

                <div class="admin-stat-number">
                    {{ $kos->total() }}
                </div>
            </div>

        </section>


        {{-- TABEL KELOLA KOS --}}
        <section class="admin-panel admin-kos-panel">

            <div class="admin-panel-heading">
                <div>
                    <h3>Daftar Kos</h3>
                    <p class="admin-kos-description">
                        Seluruh data kos yang didaftarkan oleh pemilik.
                    </p>
                </div>

                <span>Data Kos</span>
            </div>


            {{-- PENCARIAN --}}
            <form action="{{ route('admin.kos.index') }}"
                  method="GET"
                  class="admin-kos-filter">

                <div class="admin-kos-search">
                    <i class="fas fa-search"></i>

                    <input
                        type="text"
                        name="q"
                        value="{{ request('q') }}"
                        placeholder="Cari nama kos, lokasi, atau pemilik..."
                    >
                </div>

                <select name="kategori" class="admin-kos-select">
                    <option value="">Semua Kategori</option>
                    <option value="putra" {{ request('kategori') == 'putra' ? 'selected' : '' }}>
                        Putra
                    </option>
                    <option value="putri" {{ request('kategori') == 'putri' ? 'selected' : '' }}>
                        Putri
                    </option>
                    <option value="campur" {{ request('kategori') == 'campur' ? 'selected' : '' }}>
                        Campur
                    </option>
                </select>

                <button type="submit" class="admin-button">
                    <i class="fas fa-search"></i>
                    Cari
                </button>

                <a href="{{ route('admin.kos.index') }}" class="admin-kos-reset">
                    Reset
                </a>

            </form>


            {{-- TABEL --}}
            <div class="admin-kos-table-wrapper">

                <table class="admin-table admin-kos-table">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Kos</th>
                            <th>Pemilik</th>
                            <th>Lokasi</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Kamar</th>
                            <th>Status</th>
                            <th>Detail</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($kos as $index => $item)

                            <tr>
                                <td>
                                    {{ $kos->firstItem() + $index }}
                                </td>

                                <td>
                                    <strong>{{ $item->nama_kos }}</strong>
                                </td>

                                <td>
                                    <div class="admin-kos-owner">
                                        <div class="admin-kos-owner-avatar">
                                            {{ strtoupper(substr($item->user->name ?? '-', 0, 1)) }}
                                        </div>

                                        <span>
                                            {{ $item->user->name ?? 'Pemilik tidak ditemukan' }}
                                        </span>
                                    </div>
                                </td>

                                <td>
                                    {{ $item->lokasi }}
                                </td>

                                <td>
                                    <span class="admin-kos-category">
                                        {{ ucfirst($item->kategori ?? '-') }}
                                    </span>
                                </td>

                                <td>
                                    <strong>
                                        Rp{{ number_format($item->harga, 0, ',', '.') }}
                                    </strong>
                                </td>

                                <td>
                                    {{ $item->kamar_tersedia ?? 0 }}
                                    / {{ $item->jumlah_kamar ?? 0 }}
                                </td>

                                <td>
                                    @if(($item->kamar_tersedia ?? 0) > 0)
                                        <span class="admin-kos-status available">
                                            Tersedia
                                        </span>
                                    @else
                                        <span class="admin-kos-status full">
                                            Penuh
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <a href="{{ route('kos.show', $item->id) }}"
                                       target="_blank"
                                       class="admin-kos-detail">
                                        <i class="fas fa-eye"></i>
                                        Lihat
                                    </a>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="9" class="admin-empty">
                                    <i class="fas fa-building"></i>
                                    <p>
                                        Tidak ada data kos yang ditemukan.
                                    </p>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            {{-- PAGINATION --}}
            @if($kos->hasPages())
                <div class="admin-kos-pagination">
                    {{ $kos->links() }}
                </div>
            @endif

        </section>


        <p class="admin-footer">
            © {{ date('Y') }} SewaSini. All Rights Reserved.
        </p>

    </main>

</div>

</body>
</html>
