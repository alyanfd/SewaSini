
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ulasan Website - Admin SewaSini</title>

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

            <a href="#">
                <i class="fas fa-building"></i>
                <span>Kelola Kos</span>
            </a>

            <a href="{{ route('admin.pengguna.index') }}">
                <i class="fas fa-users"></i>
                <span>Kelola Pengguna</span>
            </a>

            <a href="{{ route('admin.ulasan.index') }}" class="active">
                <i class="fas fa-star"></i>
                <span>Ulasan Website</span>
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
                    SewaSini / Ulasan Website
                </div>

                <h1 class="admin-page-title">Ulasan Website</h1>

                <p class="admin-subtitle">
                    Lihat dan pantau penilaian pengguna terhadap pengalaman menggunakan SewaSini.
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


        {{-- PESAN NOTIFIKASI --}}
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif


        {{-- RINGKASAN ULASAN --}}
        <h2 class="admin-section-title">Ringkasan Ulasan</h2>

        <section class="admin-stats admin-review-stats">

            {{-- TOTAL ULASAN --}}
            <div class="admin-stat-card">

                <div class="admin-stat-top">
                    <span class="admin-stat-label">
                        Total Ulasan Website
                    </span>

                    <div class="admin-stat-icon">
                        <i class="fas fa-comments"></i>
                    </div>
                </div>

                <div class="admin-stat-number">
                    {{ number_format($jumlahUlasan) }}
                </div>

                <small>Ulasan yang dikirim oleh pengguna</small>

            </div>


            {{-- RATA-RATA RATING --}}
            <div class="admin-stat-card">

                <div class="admin-stat-top">
                    <span class="admin-stat-label">
                        Rata-rata Rating
                    </span>

                    <div class="admin-stat-icon">
                        <i class="fas fa-star"></i>
                    </div>
                </div>

                <div class="admin-stat-number">
                    {{ number_format((float) $ratingRataRata, 1, ',', '.') }}
                    <small>/ 5</small>
                </div>

                <small>Penilaian pengguna terhadap SewaSini</small>

            </div>

        </section>


        {{-- DAFTAR ULASAN --}}
        <section class="admin-panel admin-review-panel">

            <div class="admin-panel-heading">

                <div>
                    <h3>Daftar Ulasan Pengguna</h3>

                    <p class="admin-review-description">
                        Berikut adalah pengalaman yang dibagikan pengguna melalui Home Public SewaSini.
                    </p>
                </div>

                <span>
                    {{ $ulasan->total() }} Ulasan
                </span>

            </div>


            {{-- PENCARIAN DAN FILTER --}}
            <form action="{{ route('admin.ulasan.index') }}"
                  method="GET"
                  class="admin-review-filter">

                <div class="admin-review-search">

                    <i class="fas fa-search"></i>

                    <input
                        type="text"
                        name="q"
                        value="{{ request('q') }}"
                        placeholder="Cari nama pengguna atau komentar..."
                    >

                </div>


                <select name="rating" class="admin-review-select">

                    <option value="">Semua Rating</option>

                    @for($i = 5; $i >= 1; $i--)
                        <option
                            value="{{ $i }}"
                            {{ request('rating') == $i ? 'selected' : '' }}
                        >
                            {{ $i }} Bintang
                        </option>
                    @endfor

                </select>


                <button type="submit" class="admin-button">
                    <i class="fas fa-filter"></i>
                    Filter
                </button>


                <a href="{{ route('admin.ulasan.index') }}"
                   class="admin-review-reset">
                    Reset
                </a>

            </form>


            {{-- KARTU ULASAN --}}
            <div class="admin-review-list">

                @forelse($ulasan as $review)

                    <article class="admin-review-card">

                        {{-- IDENTITAS PENGGUNA DAN RATING --}}
                        <div class="admin-review-card-top">

                            <div class="admin-review-user">

                                <div class="admin-review-avatar">
                                    {{ strtoupper(substr($review->user->name ?? 'U', 0, 1)) }}
                                </div>

                                <div>
                                    <h4>
                                        {{ $review->user->name ?? 'Pengguna tidak ditemukan' }}
                                    </h4>

                                    <span>
                                        {{ $review->created_at?->format('d M Y, H:i') ?? '-' }}
                                    </span>
                                </div>

                            </div>


                            <span class="admin-review-rating">
                                <i class="fas fa-star"></i>
                                {{ $review->rating }}/5
                            </span>

                        </div>


                        {{-- KETERANGAN JENIS ULASAN --}}
                        <div class="admin-review-kos">
                            <i class="fas fa-globe"></i>
                            Ulasan Website SewaSini
                        </div>


                        {{-- BINTANG RATING --}}
                        <div class="admin-review-stars">

                            @for($i = 1; $i <= 5; $i++)

                                <i class="{{ $i <= $review->rating ? 'fas' : 'far' }} fa-star"></i>

                            @endfor

                        </div>


                        {{-- KOMENTAR --}}
                        <p class="admin-review-comment">
                            {{ $review->komentar ?: 'Tidak ada komentar.' }}
                        </p>

                    </article>

                @empty

                    {{-- BELUM ADA ULASAN --}}
                    <div class="admin-review-empty">

                        <i class="far fa-star"></i>

                        <h4>Belum Ada Ulasan Website</h4>

                        <p>
                            Ulasan yang dikirim pengguna melalui Home Public
                            akan ditampilkan di halaman ini.
                        </p>

                    </div>

                @endforelse

            </div>


            {{-- PAGINATION --}}
            @if($ulasan->hasPages())

                <div class="admin-review-pagination">
                    {{ $ulasan->links() }}
                </div>

            @endif

        </section>


        {{-- FOOTER --}}
        <p class="admin-review-footer">
            © {{ date('Y') }} SewaSini. All Rights Reserved.
        </p>

    </main>

</div>

</body>
</html>
