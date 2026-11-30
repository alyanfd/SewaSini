
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ulasan Penghuni | SewaSini</title>

    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/sewasini.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

@php
    // Menyiapkan data ulasan
    $ulasanTerbaru = $ulasanTerbaru ?? collect();

    $jumlahUlasan = $jumlahUlasan ?? $ulasanTerbaru->count();
    $ratingRataRata = $ratingRataRata ?? 0;
    $jumlahBelumDibalas = $jumlahBelumDibalas ?? 0;
@endphp

<div class="owner-layout">

    <!-- SIDEBAR -->
    <aside class="owner-sidebar">

        <a href="{{ route('home.public') }}" class="owner-logo">
            Sewa<span>Sini</span>
        </a>

        <div class="sidebar-label">MENU PEMILIK</div>

        <nav class="owner-menu">

            <a href="{{ route('dashboard.pemilik') }}" class="owner-menu-link">
                <i class="fas fa-th-large"></i>
                <span>Dashboard Pemilik</span>
            </a>

            <a href="{{ route('kos.create') }}" class="owner-menu-link">
                <i class="fas fa-plus-circle"></i>
                <span>Daftarkan Kos</span>
            </a>

            <a href="{{ route('kos.index') }}" class="owner-menu-link">
                <i class="fas fa-house"></i>
                <span>Kelola Kos</span>
            </a>

            <a href="{{ route('ulasan.pemilik') }}" class="owner-menu-link active">
                <i class="fas fa-star"></i>
                <span>Ulasan</span>
            </a>

            <a href="#" class="owner-menu-link">
                <i class="fas fa-wallet"></i>
                <span>Keuangan</span>
            </a>

            <a href="{{ route('profile.edit') }}" class="owner-menu-link">
                <i class="fas fa-cog"></i>
                <span>Pengaturan</span>
            </a>

        </nav>

        <!-- PROFIL PEMILIK -->
        <div class="owner-sidebar-bottom">

            <div class="sidebar-profile">

                <div class="profile-avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

                <div>
                    <strong>{{ auth()->user()->name }}</strong>
                    <small>Akun Pemilik</small>
                </div>

            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit" class="owner-logout">
                    <i class="fas fa-sign-out-alt"></i>
                    Keluar
                </button>
            </form>

        </div>

    </aside>


    <!-- KONTEN UTAMA -->
    <main class="owner-main">

        <div class="page-breadcrumb">
            Ruang Pemilik <span>/</span> Ulasan
        </div>

        <div class="page-heading">
            <h1>Ulasan Penghuni</h1>
            <p>Dengarkan pengalaman penghuni dan jaga hubungan baik melalui balasan Anda.</p>
        </div>


        <!-- RINGKASAN ULASAN -->
        <section class="review-statistics">

            <!-- RATA-RATA RATING -->
            <div class="review-stat-card">

                <span class="stat-label">Rata-rata Rating</span>

                <div class="stat-value">
                    <strong>{{ number_format($ratingRataRata, 1) }}</strong>
                    <span>/5.0</span>

                    <div class="stat-stars">
                        ★★★★★
                    </div>
                </div>

            </div>


            <!-- TOTAL ULASAN -->
            <div class="review-stat-card">

                <span class="stat-label">Total Ulasan</span>

                <div class="stat-value">
                    <strong>{{ $jumlahUlasan }}</strong>
                    <span>Ulasan</span>
                </div>

            </div>


            <!-- ULASAN BELUM DIBALAS -->
            <div class="review-stat-card">

                <span class="stat-label">Belum Dibalas</span>

                <div class="stat-value">
                    <strong>{{ $jumlahBelumDibalas }}</strong>
                    <span>Ulasan</span>
                </div>

            </div>

        </section>


        <!-- DAFTAR ULASAN -->
        <section class="review-section">

            <div class="review-section-heading">

                <h2>Ulasan terbaru</h2>

                <span>
                    {{ $jumlahBelumDibalas }} ulasan belum dibalas
                </span>

            </div>


            <div class="review-grid">

                @forelse ($ulasanTerbaru as $review)

                    <article class="review-card">

                        <div class="review-card-top">

                            <div>
                                <h3>{{ $review->nama_penyewa }}</h3>

                                <span class="review-kos">
                                    {{ $review->nama_kos }}
                                </span>
                            </div>

                            <span class="review-status">
                                {{ $review->balasan ? 'Sudah dibalas' : 'Belum dibalas' }}
                            </span>

                        </div>


                        <!-- RATING -->
                        <div class="review-rating">

                            <span class="stars">★★★★★</span>

                            <strong>
                                {{ number_format($review->rating, 1) }}
                            </strong>

                        </div>


                        <!-- KOMENTAR -->
                        <p class="review-comment">
                            {{ $review->komentar }}
                        </p>


                        <!-- BALASAN -->
                        @if ($review->balasan)

                            <div class="review-reply">
                                <strong>Balasan Pemilik:</strong>
                                <p>{{ $review->balasan }}</p>
                            </div>

                        @else

                            <form class="reply-form" onsubmit="return false;">
                                <input
                                    type="text"
                                    placeholder="Tulis balasan..."
                                    disabled
                                >

                                <button type="button" disabled>
                                    Balas
                                </button>
                            </form>

                        @endif

                    </article>

                @empty

                    <!-- TAMPILAN JIKA BELUM ADA ULASAN -->
                    <div class="review-empty">

                        <div class="review-empty-icon">
                            <i class="fas fa-comment-dots"></i>
                        </div>

                        <h3>Belum Ada Ulasan</h3>

                        <p>
                            Belum ada penghuni yang memberikan ulasan.
                            Ulasan yang diberikan penghuni nantinya akan muncul di sini.
                        </p>

                    </div>

                @endforelse

            </div>

        </section>

    </main>

</div>

</body>
</html>
