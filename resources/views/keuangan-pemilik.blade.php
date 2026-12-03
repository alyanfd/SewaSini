<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keuangan Pemilik - SewaSini</title>

    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/sewasini.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>

<body class="tenant-page">

<div class="tenant-layout">

    {{-- SIDEBAR --}}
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
                <span>Pemilik Kos</span>
            </div>
        </div>

        <p class="tenant-menu-title">MENU UTAMA</p>

        <nav class="tenant-menu">
            <a href="{{ route('dashboard.pemilik') }}" class="tenant-menu-link">
                <i class="fas fa-house"></i>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('kos.index') }}" class="tenant-menu-link">
                <i class="fas fa-building"></i>
                <span>Kos Saya</span>
            </a>

            <a href="{{ route('pengajuan.pemilik') }}" class="tenant-menu-link">
                <i class="fas fa-file-signature"></i>
                <span>Pengajuan Sewa</span>
            </a>

            <a href="{{ route('keuangan.pemilik') }}" class="tenant-menu-link active">
                <i class="fas fa-wallet"></i>
                <span>Keuangan</span>
            </a>

            <a href="{{ route('ulasan.pemilik') }}" class="tenant-menu-link">
                <i class="fas fa-star"></i>
                <span>Ulasan</span>
            </a>

            <a href="{{ route('profile.edit') }}" class="tenant-menu-link">
                <i class="fas fa-user-edit"></i>
                <span>Edit Profil</span>
            </a>
        </nav>

        <div class="tenant-sidebar-bottom">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="tenant-logout">
                    <i class="fas fa-right-from-bracket"></i>
                    Keluar
                </button>
            </form>
        </div>

    </aside>


    {{-- KONTEN UTAMA --}}
    <main class="tenant-main">

        <header class="tenant-topbar">
            <div>
                <h4>Keuangan</h4>
                <p>Kelola pembayaran dan pantau pemasukan kos kamu.</p>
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
                    <h3>Keuangan Kos</h3>
                    <p>Ringkasan pemasukan dan pemeriksaan pembayaran penyewa.</p>
                </div>
            </div>


            {{-- NOTIFIKASI --}}
            @if(session('success'))
                <div class="alert alert-success">
                    <i class="fas fa-check-circle me-2"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif


            {{-- RINGKASAN KEUANGAN --}}
            <div class="tenant-payment-summary">

                <div class="tenant-payment-total">
                    <div class="tenant-payment-total-icon">
                        <i class="fas fa-wallet"></i>
                    </div>

                    <div>
                        <span>Total Pemasukan</span>
                        <h3>Rp{{ number_format($totalPendapatan, 0, ',', '.') }}</h3>
                        <small>Seluruh pembayaran yang berhasil dikonfirmasi</small>
                    </div>
                </div>

                <div class="tenant-payment-stat">
                    <div class="tenant-payment-stat-icon success">
                        <i class="fas fa-calendar-check"></i>
                    </div>

                    <div>
                        <span>Pemasukan Bulan Ini</span>
                        <h3>Rp{{ number_format($pendapatanBulanIni, 0, ',', '.') }}</h3>
                        <small>Pembayaran yang dikonfirmasi bulan ini</small>
                    </div>
                </div>

                <div class="tenant-payment-stat">
                    <div class="tenant-payment-stat-icon pending">
                        <i class="fas fa-clock"></i>
                    </div>

                    <div>
                        <span>Menunggu Konfirmasi</span>
                        <h3>{{ $pembayaranMenunggu->count() }}</h3>
                        <small>Bukti transfer perlu diperiksa</small>
                    </div>
                </div>

            </div>


            {{-- REKENING PEMILIK --}}
            <div class="tenant-card mt-4">

                <div class="tenant-card-header">
                    <div>
                        <h4>Rekening Penerimaan</h4>
                        <span>Rekening tujuan transfer dari penyewa</span>
                    </div>

                    <i class="fas fa-building-columns"></i>
                </div>

                <form action="{{ route('rekening.pemilik.simpan') }}" method="POST">
                    @csrf

                    <div class="payment-owner-bank-form">

                        <div class="form-group">
                            <label>Nama Bank</label>
                            <input
                                type="text"
                                name="nama_bank"
                                class="form-control"
                                placeholder="Contoh: BRI, BCA, Mandiri"
                                value="{{ old('nama_bank', $rekening->nama_bank ?? '') }}"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label>Nama Pemilik Rekening</label>
                            <input
                                type="text"
                                name="nama_pemilik_rekening"
                                class="form-control"
                                placeholder="Nama sesuai rekening"
                                value="{{ old('nama_pemilik_rekening', $rekening->nama_pemilik_rekening ?? '') }}"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label>Nomor Rekening</label>
                            <input
                                type="text"
                                name="nomor_rekening"
                                class="form-control"
                                placeholder="Masukkan nomor rekening"
                                value="{{ old('nomor_rekening', $rekening->nomor_rekening ?? '') }}"
                                required
                            >
                        </div>

                    </div>

                    <button type="submit" class="tenant-primary-button">
                        <i class="fas fa-save"></i>
                        Simpan Rekening
                    </button>
                </form>

            </div>


            {{-- PEMBAYARAN MENUNGGU KONFIRMASI --}}
            <div class="tenant-card mt-4">

                <div class="tenant-card-header">
                    <div>
                        <h4>Pembayaran Menunggu Konfirmasi</h4>
                        <span>Periksa bukti transfer dari penyewa</span>
                    </div>

                    <span class="tenant-payment-count">
                        {{ $pembayaranMenunggu->count() }} Pembayaran
                    </span>
                </div>


                @forelse($pembayaranMenunggu as $pembayaran)

                    <div class="owner-payment-review">

                        {{-- INFORMASI PENYEWA --}}
                        <div class="owner-payment-review-info">

                            <h5>{{ $pembayaran->pengajuanSewa->user->name }}</h5>

                            <p>
                                {{ $pembayaran->pengajuanSewa->kos->nama_kos }}
                            </p>

                            <span>
                                Periode ke-{{ $pembayaran->periode_ke }}
                            </span>

                            <h5 class="owner-payment-amount">
                                Rp{{ number_format($pembayaran->nominal, 0, ',', '.') }}
                            </h5>

                            <small>
                                Dikirim:
                                {{ $pembayaran->tanggal_transfer?->format('d M Y H:i') ?? '-' }}
                            </small>

                        </div>


                        {{-- BUKTI TRANSFER --}}
                        @if($pembayaran->bukti_transfer)

                            <a href="{{ asset('storage/' . $pembayaran->bukti_transfer) }}"
                               target="_blank"
                               class="owner-proof-link">

                                <img
                                    src="{{ asset('storage/' . $pembayaran->bukti_transfer) }}"
                                    alt="Bukti transfer"
                                >

                                <span>
                                    <i class="fas fa-expand"></i>
                                    Lihat Bukti Transfer
                                </span>

                            </a>

                        @endif


                        {{-- TOMBOL AKSI --}}
                       
                        <div class="owner-payment-actions">

                            {{-- Form kosong (hanya sebagai pengirim data, tidak tampil) --}}
                            <form id="form-konfirmasi-{{ $pembayaran->id }}"
                                action="{{ route('pembayaran.konfirmasi', $pembayaran->id) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin ingin mengonfirmasi pembayaran ini?')">
                                @csrf
                                @method('PATCH')
                            </form>

                            <form id="form-tolak-{{ $pembayaran->id }}"
                                action="{{ route('pembayaran.tolak', $pembayaran->id) }}"
                                method="POST">
                                @csrf
                                @method('PATCH')
                            </form>

                            {{-- Alasan penolakan (full width) --}}
                            <textarea
                                form="form-tolak-{{ $pembayaran->id }}"
                                name="catatan_pemilik"
                                class="owner-reject-textarea"
                                placeholder="Tuliskan alasan jika pembayaran ditolak..."
                                required
                            ></textarea>

                            {{-- Dua tombol sejajar --}}
                            <button type="submit"
                                    form="form-konfirmasi-{{ $pembayaran->id }}"
                                    class="owner-payment-approve">
                                <i class="fas fa-check"></i>
                                Konfirmasi
                            </button>

                            <button type="submit"
                                    form="form-tolak-{{ $pembayaran->id }}"
                                    class="owner-payment-reject">
                                <i class="fas fa-times"></i>
                                Tolak Pembayaran
                            </button>

                        </div>

                    </div>

                @empty

                    <div class="tenant-payment-empty">
                        <i class="fas fa-circle-check"></i>
                        <h6>Tidak Ada Pembayaran Menunggu</h6>
                        <p>Semua bukti transfer yang masuk sudah diperiksa.</p>
                    </div>

                @endforelse

            </div>


            {{-- RIWAYAT PEMASUKAN --}}
            <div class="tenant-card mt-4">

                <div class="tenant-card-header">
                    <div>
                        <h4>Riwayat Pemasukan</h4>
                        <span>Daftar pembayaran yang telah dikonfirmasi</span>
                    </div>
                </div>


                @if($riwayatPembayaran->count())

                    <div class="tenant-payment-table-wrapper">

                        <table class="tenant-payment-table">

                            <thead>
                                <tr>
                                    <th>Penyewa</th>
                                    <th>Nama Kos</th>
                                    <th>Periode</th>
                                    <th>Tanggal Konfirmasi</th>
                                    <th>Nominal</th>
                                    <th>Status</th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach($riwayatPembayaran as $pembayaran)

                                    <tr>
                                        <td>
                                            <strong>
                                                {{ $pembayaran->pengajuanSewa->user->name }}
                                            </strong>
                                        </td>

                                        <td>
                                            {{ $pembayaran->pengajuanSewa->kos->nama_kos }}
                                        </td>

                                        <td>
                                            Periode {{ $pembayaran->periode_ke }}
                                        </td>

                                        <td>
                                            {{ $pembayaran->dikonfirmasi_pada?->format('d M Y') ?? '-' }}
                                        </td>

                                        <td>
                                            <strong>
                                                Rp{{ number_format($pembayaran->nominal, 0, ',', '.') }}
                                            </strong>
                                        </td>

                                        <td>
                                            <span class="tenant-payment-status success">
                                                Berhasil
                                            </span>
                                        </td>
                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                @else

                    <div class="tenant-payment-empty">
                        <i class="fas fa-receipt"></i>
                        <h6>Belum Ada Pemasukan</h6>
                        <p>Pembayaran yang berhasil dikonfirmasi akan muncul di sini.</p>
                    </div>

                @endif

            </div>

        </section>

    </main>

</div>

</body>
</html>
