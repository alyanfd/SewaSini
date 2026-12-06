
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan - Admin SewaSini</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
</head>

<body>

    <div class="admin-container">

        {{-- SIDEBAR --}}
        <aside class="admin-sidebar">

            <div class="admin-brand">
                <i class="fas fa-home"></i>
                <span>SewaSini</span>
            </div>

            <nav class="admin-menu">

                <a href="{{ route('admin.dashboard') }}">
                    <i class="fas fa-th-large"></i>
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

                <a href="{{ route('admin.pembayaran.index') }}">
                    <i class="fas fa-wallet"></i>
                    <span>Pembayaran</span>
                </a>

                <a href="{{ route('admin.laporan.index') }}" class="active">
                    <i class="fas fa-chart-bar"></i>
                    <span>Laporan</span>
                </a>

                <a href="{{ route('admin.register') }}">
                    <i class="fas fa-user-plus"></i>
                    <span>Daftarkan Admin</span>
                </a>

            </nav>

        </aside>

        {{-- KONTEN UTAMA --}}
        <main class="admin-main">

            <div class="admin-topbar">
                <div>
                    <span>Admin / Laporan</span>
                    <h2 class="admin-page-title">Laporan</h2>
                </div>

                <div class="admin-topbar-user">
                    <i class="fas fa-user-circle"></i>
                    <span>{{ auth()->user()->name }}</span>
                </div>
            </div>

            {{-- JUDUL --}}
            <div class="admin-report-heading">
                <div>
                    <h3>Ringkasan Laporan SewaSini</h3>
                    <p>
                        Pantau data kos, pengguna, pengajuan sewa,
                        pembayaran, dan ulasan website.
                    </p>
                </div>

                <div class="admin-report-date">
                    <i class="far fa-calendar-alt"></i>
                    {{ now()->translatedFormat('d F Y') }}
                </div>
            </div>

            {{-- RINGKASAN UTAMA --}}
            <div class="admin-report-stats">

                <div class="admin-report-card">
                    <div class="admin-report-icon mint">
                        <i class="fas fa-building"></i>
                    </div>
                    <div>
                        <span>Total Kos</span>
                        <h3>{{ number_format($totalKos, 0, ',', '.') }}</h3>
                    </div>
                </div>

                <div class="admin-report-card">
                    <div class="admin-report-icon brown">
                        <i class="fas fa-users"></i>
                    </div>
                    <div>
                        <span>Total Pengguna</span>
                        <h3>{{ number_format($totalPengguna, 0, ',', '.') }}</h3>
                    </div>
                </div>

                <div class="admin-report-card">
                    <div class="admin-report-icon mint">
                        <i class="fas fa-file-signature"></i>
                    </div>
                    <div>
                        <span>Total Pengajuan</span>
                        <h3>{{ number_format($totalPengajuan, 0, ',', '.') }}</h3>
                    </div>
                </div>

                <div class="admin-report-card">
                    <div class="admin-report-icon brown">
                        <i class="fas fa-wallet"></i>
                    </div>
                    <div>
                        <span>Total Transaksi</span>
                        <h3>{{ number_format($totalPembayaran, 0, ',', '.') }}</h3>
                    </div>
                </div>

                <div class="admin-report-card">
                    <div class="admin-report-icon mint">
                        <i class="fas fa-star"></i>
                    </div>
                    <div>
                        <span>Ulasan Website</span>
                        <h3>{{ number_format($totalUlasan, 0, ',', '.') }}</h3>
                    </div>
                </div>

            </div>

            {{-- STATUS PENGAJUAN --}}
            <section class="admin-report-panel">

                <div class="admin-report-panel-heading">
                    <div>
                        <h4>Ringkasan Pengajuan Sewa</h4>
                        <p>Jumlah pengajuan berdasarkan statusnya.</p>
                    </div>
                    <i class="fas fa-file-alt"></i>
                </div>

                <div class="admin-report-status-grid">

                    <div class="admin-report-status-item">
                        <span>Menunggu</span>
                        <h3>{{ number_format($pengajuanMenunggu, 0, ',', '.') }}</h3>
                    </div>

                    <div class="admin-report-status-item">
                        <span>Disetujui</span>
                        <h3>{{ number_format($pengajuanDisetujui, 0, ',', '.') }}</h3>
                    </div>

                    <div class="admin-report-status-item">
                        <span>Ditolak</span>
                        <h3>{{ number_format($pengajuanDitolak, 0, ',', '.') }}</h3>
                    </div>

                </div>

            </section>

            {{-- FILTER PEMBAYARAN --}}
            <section class="admin-report-panel">

                <div class="admin-report-panel-heading">
                    <div>
                        <h4>Laporan Pembayaran</h4>
                        <p>Gunakan rentang tanggal untuk melihat transaksi pada periode tertentu.</p>
                    </div>
                    <i class="fas fa-chart-line"></i>
                </div>

                <form action="{{ route('admin.laporan.index') }}"
                    method="GET"
                    class="admin-report-filter">

                    <div>
                        <label for="tanggal_mulai">Dari Tanggal</label>
                        <input
                            type="date"
                            name="tanggal_mulai"
                            id="tanggal_mulai"
                            value="{{ $tanggalMulai }}"
                        >
                    </div>

                    <div>
                        <label for="tanggal_selesai">Sampai Tanggal</label>
                        <input
                            type="date"
                            name="tanggal_selesai"
                            id="tanggal_selesai"
                            value="{{ $tanggalSelesai }}"
                        >
                    </div>

                    <button type="submit">
                        <i class="fas fa-filter"></i>
                        Terapkan
                    </button>

                    <a href="{{ route('admin.laporan.index') }}">
                        Reset
                    </a>

                </form>

                {{-- RINGKASAN PEMBAYARAN --}}
                <div class="admin-report-payment-summary">

                    <div>
                        <span>Total Transaksi</span>
                        <h3>{{ number_format($jumlahTransaksi, 0, ',', '.') }}</h3>
                    </div>

                    <div>
                        <span>Belum Dibayar</span>
                        <h3>{{ number_format($jumlahBelumDibayar, 0, ',', '.') }}</h3>
                    </div>

                    <div>
                        <span>Menunggu Konfirmasi</span>
                        <h3>{{ number_format($jumlahMenunggu, 0, ',', '.') }}</h3>
                    </div>

                    <div>
                        <span>Berhasil</span>
                        <h3>{{ number_format($jumlahBerhasil, 0, ',', '.') }}</h3>
                    </div>

                    <div>
                        <span>Ditolak</span>
                        <h3>{{ number_format($jumlahDitolak, 0, ',', '.') }}</h3>
                    </div>

                </div>

                <div class="admin-report-income">
                    <div>
                        <span>Total Pembayaran Berhasil</span>
                        <h2>Rp{{ number_format($totalPendapatan, 0, ',', '.') }}</h2>
                        <small>
                            Dihitung dari pembayaran berstatus berhasil
                            pada periode yang dipilih.
                        </small>
                    </div>

                    <i class="fas fa-money-bill-wave"></i>
                </div>

            </section>

            {{-- TABEL RIWAYAT PEMBAYARAN --}}
            <section class="admin-report-panel">

                <div class="admin-report-panel-heading">
                    <div>
                        <h4>Detail Transaksi Pembayaran</h4>
                        <p>Daftar transaksi sesuai rentang tanggal yang dipilih.</p>
                    </div>
                </div>

                <div class="admin-report-table-wrapper">

                    <table class="admin-report-table">

                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Penyewa</th>
                                <th>Nama Kos</th>
                                <th>Periode</th>
                                <th>Nominal</th>
                                <th>Tanggal Transaksi</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse ($pembayaran as $item)

                                <tr>
                                    <td>{{ $loop->iteration }}</td>

                                    <td>
                                        {{ $item->pengajuanSewa?->user?->name ?? 'Pengguna tidak tersedia' }}
                                    </td>

                                    <td>
                                        {{ $item->pengajuanSewa?->kos?->nama_kos ?? 'Kos tidak tersedia' }}
                                    </td>

                                    <td>
                                        Periode {{ $item->periode_ke }}
                                    </td>

                                    <td>
                                        Rp{{ number_format($item->nominal, 0, ',', '.') }}
                                    </td>

                                    <td>
                                        {{ $item->created_at?->format('d/m/Y') ?? '-' }}
                                    </td>

                                    <td>
                                        @if ($item->status === 'berhasil')
                                            <span class="report-status success">Berhasil</span>
                                        @elseif ($item->status === 'menunggu_konfirmasi')
                                            <span class="report-status waiting">Menunggu</span>
                                        @elseif ($item->status === 'ditolak')
                                            <span class="report-status rejected">Ditolak</span>
                                        @else
                                            <span class="report-status unpaid">Belum Dibayar</span>
                                        @endif
                                    </td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="7" class="admin-report-empty">
                                        Belum ada transaksi pada periode ini.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </section>

            <div class="admin-report-footer">
                <span>© {{ date('Y') }} SewaSini. Semua hak dilindungi.</span>
            </div>

        </main>

    </div>

</body>
</html>
