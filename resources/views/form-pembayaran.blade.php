
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pembayaran - SewaSini</title>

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


    <main class="tenant-main">

        <header class="tenant-topbar">
            <div>
                <h4>Form Pembayaran</h4>
                <p>Lengkapi pembayaran sewa kos kamu.</p>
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
                    <h3>Bayar Tagihan Kos</h3>
                    <p>Periksa tagihan dan transfer ke rekening pemilik kos.</p>
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success">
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


            <div class="payment-form-grid">

                <div class="payment-form-main">

                    <div class="tenant-card">

                        <div class="tenant-card-header">
                            <div>
                                <h4>Detail Tagihan</h4>
                                <span>Informasi pembayaran sewa kamu</span>
                            </div>
                            <span class="tenant-payment-status unpaid">
                                {{ $pembayaran->status === 'ditolak' ? 'Pembayaran Ditolak' : 'Belum Dibayar' }}
                            </span>
                        </div>

                        <div class="payment-form-detail">

                            <div>
                                <span>Nama Kos</span>
                                <strong>{{ $pembayaran->pengajuanSewa->kos->nama_kos }}</strong>
                            </div>

                            <div>
                                <span>Periode Pembayaran</span>
                                <strong>Periode ke-{{ $pembayaran->periode_ke }}</strong>
                            </div>

                            <div>
                                <span>Tanggal Mulai</span>
                                <strong>{{ $pembayaran->tanggal_mulai->format('d M Y') }}</strong>
                            </div>

                            <div>
                                <span>Tanggal Selesai</span>
                                <strong>{{ $pembayaran->tanggal_selesai->format('d M Y') }}</strong>
                            </div>

                            <div>
                                <span>Jatuh Tempo</span>
                                <strong>{{ $pembayaran->tanggal_jatuh_tempo->format('d M Y') }}</strong>
                            </div>

                        </div>

                        <div class="payment-form-total">
                            <span>Total yang Harus Dibayar</span>
                            <h2>Rp{{ number_format($pembayaran->nominal, 0, ',', '.') }}</h2>
                        </div>

                    </div>


                    @if($pembayaran->status === 'ditolak' && $pembayaran->catatan_pemilik)
                        <div class="alert alert-danger mt-3">
                            <strong>Alasan pembayaran ditolak:</strong>
                            <p class="mb-0">{{ $pembayaran->catatan_pemilik }}</p>
                        </div>
                    @endif


                    <div class="tenant-card mt-4">

                        <div class="tenant-card-header">
                            <div>
                                <h4>Rekening Tujuan</h4>
                                <span>Transfer sesuai informasi rekening berikut</span>
                            </div>
                            <i class="fas fa-building-columns"></i>
                        </div>

                        @if($rekening)

                            <div class="payment-bank-card">

                                <div class="payment-bank-icon">
                                    <i class="fas fa-building-columns"></i>
                                </div>

                                <div>
                                    <span>Nama Bank</span>
                                    <h5>{{ $rekening->nama_bank }}</h5>
                                </div>

                                <div>
                                    <span>Nomor Rekening</span>
                                    <h5>{{ $rekening->nomor_rekening }}</h5>
                                </div>

                                <div>
                                    <span>Atas Nama</span>
                                    <h5>{{ $rekening->nama_pemilik_rekening }}</h5>
                                </div>

                            </div>

                        @else

                            <div class="alert alert-warning mb-0">
                                <i class="fas fa-circle-exclamation"></i>
                                Rekening pemilik kos belum tersedia. Silakan hubungi pemilik kos sebelum melakukan transfer.
                            </div>

                        @endif

                    </div>

                </div>


                <div class="payment-form-side">

                    <div class="tenant-card">

                        <div class="tenant-card-header">
                            <div>
                                <h4>Unggah Bukti Transfer</h4>
                                <span>Kirim bukti pembayaran untuk diperiksa pemilik</span>
                            </div>
                        </div>

                        @if($rekening)

                            <form action="{{ route('pembayaran.upload', $pembayaran->id) }}"
                                  method="POST"
                                  enctype="multipart/form-data">

                                @csrf

                                <div class="payment-upload-area">
                                    <i class="fas fa-cloud-arrow-up"></i>
                                    <h5>Pilih Bukti Transfer</h5>
                                    <p>JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</p>

                                    <input
                                        type="file"
                                        name="bukti_transfer"
                                        accept="image/jpeg,image/png,image/webp"
                                        required
                                    >
                                </div>

                                <button type="submit" class="tenant-primary-button payment-submit-button">
                                    <i class="fas fa-paper-plane"></i>
                                    Kirim Bukti Pembayaran
                                </button>

                            </form>

                        @else

                            <p class="text-muted">
                                Form upload akan tersedia setelah pemilik mengisi rekening tujuan.
                            </p>

                        @endif

                        <a href="{{ route('pembayaran.penyewa') }}" class="payment-back-link">
                            <i class="fas fa-arrow-left"></i>
                            Kembali ke Pembayaran
                        </a>

                    </div>

                </div>

            </div>

        </section>

    </main>

</div>

</body>
</html>
