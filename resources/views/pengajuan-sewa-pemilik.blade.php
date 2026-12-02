
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengajuan Sewa - SewaSini</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/sewasini.css') }}">
</head>
<body>

<div class="kelola-layout">

    <!-- SIDEBAR -->
    <aside class="kelola-sidebar">

        <a href="{{ route('dashboard.pemilik') }}" class="kelola-logo">
            <i class="fas fa-home"></i>
            <span>SewaSini</span>
        </a>

        <div class="kelola-menu">
            <p class="kelola-label">RUANG PEMILIK</p>

            <a href="{{ route('dashboard.pemilik') }}" class="kelola-link">
                <i class="fas fa-chart-pie"></i>
                <span>Dashboard Pemilik</span>
            </a>

            <a href="{{ route('kos.create') }}" class="kelola-link">
                <i class="fas fa-plus-circle"></i>
                <span>Daftarkan Kos</span>
            </a>

            <a href="{{ route('kos.index') }}" class="kelola-link">
                <i class="fas fa-building"></i>
                <span>Kelola Kos</span>
            </a>

            <a href="{{ route('pengajuan.pemilik') }}" class="kelola-link active">
                <i class="fas fa-file-alt"></i>
                <span>Pengajuan Sewa</span>
            </a>

            <a href="{{ route('ulasan.pemilik') }}" class="owner-menu-link">
                <i class="fas fa-star"></i>
                <span>Ulasan</span>
            </a>

            <a href="#" class="kelola-link">
                <i class="fas fa-wallet"></i>
                <span>Keuangan</span>
            </a>
        </div>

        <div class="kelola-sidebar-bottom">
            <a href="{{ route('logout') }}"
               class="kelola-link"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>

            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                @csrf
            </form>

            <div class="kelola-copyright">
                <p>© 2026 SewaSini.</p>
                <small>Kelola kos, lebih mudah.</small>
            </div>
        </div>

    </aside>

    <!-- KONTEN UTAMA -->
    <main class="kelola-main">

        <div class="kelola-page-header">
            <div>
                <div class="kelola-breadcrumb">
                    Ruang Pemilik <span>/</span> Pengajuan Sewa
                </div>

                <h1>Pengajuan Sewa</h1>
                <p>Kelola permintaan penyewaan kamar dari calon penghuni kos Anda.</p>
            </div>
        </div>

        <!-- NOTIFIKASI -->
        @if (session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle me-2"></i>
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $error)
                    <p class="mb-0">{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <!-- RINGKASAN -->
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="form-section p-4 h-100">
                    <small class="text-muted">Total Pengajuan</small>
                    <h3 class="text-choco mt-2 mb-0">{{ $pengajuan->count() }}</h3>
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-section p-4 h-100">
                    <small class="text-muted">Menunggu Konfirmasi</small>
                    <h3 class="text-choco mt-2 mb-0">
                        {{ $pengajuan->where('status', 'menunggu')->count() }}
                    </h3>
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-section p-4 h-100">
                    <small class="text-muted">Disetujui</small>
                    <h3 class="text-choco mt-2 mb-0">
                        {{ $pengajuan->where('status', 'disetujui')->count() }}
                    </h3>
                </div>
            </div>
        </div>

        <!-- DAFTAR PENGAJUAN -->
        <div class="kelola-list-info">
            <div>
                <h5>Daftar Pengajuan Penyewa</h5>
                <p>Pengajuan yang masuk untuk seluruh kos milik Anda.</p>
            </div>
        </div>

        @forelse ($pengajuan as $item)

            <div class="form-section p-4 mb-3">

                <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">

                    <div>
                        <h5 class="text-choco fw-bold mb-1">
                            {{ $item->user->name }}
                        </h5>
                        <small class="text-muted">
                            Diajukan pada {{ $item->created_at->format('d M Y, H:i') }}
                        </small>
                    </div>

                    @if ($item->status === 'menunggu')
                        <span class="badge bg-warning text-dark">Menunggu</span>
                    @elseif ($item->status === 'disetujui')
                        <span class="badge bg-success">Disetujui</span>
                    @elseif ($item->status === 'ditolak')
                        <span class="badge bg-danger">Ditolak</span>
                    @else
                        <span class="badge bg-secondary">{{ ucfirst($item->status) }}</span>
                    @endif

                </div>

                <hr>

                <div class="row g-3">

                    <div class="col-md-6">
                        <small class="text-muted">Kos yang Dipilih</small>
                        <p class="fw-semibold mb-0">{{ $item->kos->nama_kos }}</p>
                    </div>

                    <div class="col-md-6">
                        <small class="text-muted">Nomor Telepon</small>
                        <p class="fw-semibold mb-0">{{ $item->nomor_telepon }}</p>
                    </div>

                    <div class="col-md-6">
                        <small class="text-muted">Tanggal Mulai Sewa</small>
                        <p class="fw-semibold mb-0">
                            {{ $item->tanggal_mulai->format('d M Y') }}
                        </p>
                    </div>

                    <div class="col-md-6">
                        <small class="text-muted">Durasi Sewa</small>
                        <p class="fw-semibold mb-0">
                            {{ $item->durasi_sewa }} bulan
                        </p>
                    </div>

                    <div class="col-12">
                        <small class="text-muted">Catatan Penyewa</small>
                        <p class="mb-0">
                            {{ $item->catatan ?: 'Tidak ada catatan.' }}
                        </p>
                    </div>

                </div>

                @if ($item->status === 'menunggu')
                    <hr>

                    <div class="d-flex justify-content-end gap-2 flex-wrap">

                        <form action="{{ route('pengajuan.tolak', $item->id) }}"
                              method="POST"
                              onsubmit="return confirm('Apakah Anda yakin ingin menolak pengajuan ini?')">
                            @csrf
                            @method('PATCH')

                            <button type="submit" class="btn btn-outline-danger px-4">
                                <i class="fas fa-times me-1"></i>
                                Tolak
                            </button>
                        </form>

                        <form action="{{ route('pengajuan.setujui', $item->id) }}"
                              method="POST"
                              onsubmit="return confirm('Apakah Anda yakin ingin menyetujui pengajuan ini?')">
                            @csrf
                            @method('PATCH')

                            <button type="submit" class="btn btn-choco px-4">
                                <i class="fas fa-check me-1"></i>
                                Setujui
                            </button>
                        </form>

                    </div>
                @endif

            </div>

        @empty

            <div class="kelola-empty">
                <div class="kelola-empty-icon">
                    <i class="fas fa-file-alt"></i>
                </div>

                <h3>Belum Ada Pengajuan Sewa</h3>

                <p>
                    Pengajuan dari calon penyewa akan muncul di halaman ini
                    setelah mereka mengajukan penyewaan kos Anda.
                </p>
            </div>

        @endforelse

    </main>
</div>

<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
