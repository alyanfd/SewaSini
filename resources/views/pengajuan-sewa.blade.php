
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

<body class="pengajuan-modern-page">

    @php
        $fotoKos = $kos->foto ?? [];
        $fotoUtama = is_array($fotoKos) ? ($fotoKos[0] ?? null) : null;
        $durasiAwal = old('durasi_sewa', 6);
    @endphp

    <div class="pengajuan-wrapper">

        <!-- KONTEN UTAMA -->
        <main class="pengajuan-main">

            <!-- PANEL INFORMASI KOS -->
            <section class="pengajuan-info-panel">

                @if ($fotoUtama)
                    <img
                        src="{{ asset('assets/img/kos-1.png') }}"
                        alt="{{ $kos->nama_kos }}"
                        class="pengajuan-background"
                    >
                @endif

                <div class="pengajuan-info-overlay"></div>

                <div class="pengajuan-info-content">

                    <div class="pengajuan-photo-label">
                        <i class="fas fa-camera me-2"></i>
                        Informasi kos pilihanmu
                    </div>

                    <div class="pengajuan-kos-detail">
                        <p class="pengajuan-small-title">Pengajuan sewa untuk</p>

                        <h1>{{ $kos->nama_kos }}</h1>

                        <p class="pengajuan-location">
                            <i class="fas fa-map-marker-alt"></i>
                            {{ $kos->lokasi }}
                        </p>

                        <div class="pengajuan-price-detail">

                            <div>
                                <span>Harga</span>
                                <strong>
                                    Rp{{ number_format((float) $kos->harga, 0, ',', '.') }}
                                    / bulan
                                </strong>
                            </div>

                            <div class="text-end">
                                <span>Estimasi total</span>
                                <strong id="estimasi-total">
                                    Rp{{ number_format((float) $kos->harga * (int) $durasiAwal, 0, ',', '.') }}
                                </strong>
                            </div>

                        </div>
                    </div>

                </div>
            </section>

            <!-- PANEL FORMULIR -->
            <section class="pengajuan-form-panel">

                <div class="pengajuan-form-heading">
                    <h2>Pengajuan sewa kos</h2>
                    <p>Lengkapi data berikut untuk mengajukan sewa.</p>
                </div>

                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">
                        Ada data yang belum sesuai. Silakan periksa kembali.
                    </div>
                @endif

                <form
                    action="{{ route('pengajuan.store', $kos->id) }}"
                    method="POST"
                    class="pengajuan-form"
                >
                    @csrf

                    <div class="pengajuan-fields">

                        <!-- NAMA -->
                        <div class="pengajuan-field">
                            <label>Nama penyewa</label>
                            <input
                                type="text"
                                value="{{ Auth::user()->name }}"
                                readonly
                                class="form-control pengajuan-readonly"
                            >
                        </div>

                        <!-- EMAIL -->
                        <div class="pengajuan-field">
                            <label>Email</label>
                            <input
                                type="email"
                                value="{{ Auth::user()->email }}"
                                readonly
                                class="form-control pengajuan-readonly"
                            >
                        </div>

                        <!-- TELEPON -->
                        <div class="pengajuan-field">
                            <label>Nomor telepon</label>
                            <input
                                type="text"
                                name="nomor_telepon"
                                value="{{ old('nomor_telepon', Auth::user()->phone ?? '') }}"
                                placeholder="Masukkan nomor telepon"
                                class="form-control @error('nomor_telepon') is-invalid @enderror"
                                required
                            >

                            @error('nomor_telepon')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <!-- TANGGAL -->
                        <div class="pengajuan-field">
                            <label>Tanggal mulai sewa</label>
                            <input
                                type="date"
                                name="tanggal_mulai"
                                min="{{ date('Y-m-d') }}"
                                value="{{ old('tanggal_mulai') }}"
                                class="form-control @error('tanggal_mulai') is-invalid @enderror"
                                required
                            >

                            @error('tanggal_mulai')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <!-- DURASI -->
                        <div class="pengajuan-field">
                            <label>Durasi sewa</label>
                            <select
                                name="durasi_sewa"
                                id="durasi-sewa"
                                class="form-select @error('durasi_sewa') is-invalid @enderror"
                                required
                            >
                                <option value="">Pilih durasi sewa</option>

                                @foreach ([1, 3, 6, 12, 24] as $bulan)
                                    <option
                                        value="{{ $bulan }}"
                                        {{ $durasiAwal == $bulan ? 'selected' : '' }}
                                    >
                                        {{ $bulan }} bulan
                                    </option>
                                @endforeach
                            </select>

                            @error('durasi_sewa')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <!-- CATATAN -->
                        <div class="pengajuan-field">
                            <label>Catatan tambahan (opsional)</label>
                            <input
                                type="text"
                                name="catatan"
                                value="{{ old('catatan') }}"
                                placeholder="Pesan untuk pemilik kos"
                                class="form-control"
                            >

                            @error('catatan')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                    </div>

                    <div class="pengajuan-notice">
                        <i class="fas fa-info-circle"></i>
                        Pengajuan akan menunggu konfirmasi dari pemilik kos.
                    </div>

                    <button type="submit" class="pengajuan-submit">
                        Kirim pengajuan
                        <i class="fas fa-arrow-right ms-2"></i>
                    </button>

                    <a href="{{ route('kos.show', $kos->id) }}" class="pengajuan-back-bottom">
                        <i class="fas fa-arrow-left"></i>
                        Kembali ke detail kos
                    </a>

                </form>

            </section>

        </main>

        <!-- FOOTER -->
        <footer class="pengajuan-footer">
            <div class="pengajuan-footer-brand">
                <i class="fas fa-home"></i>
                SewaSini <span>· Cari kos, lebih mudah</span>
            </div>

            <p>© 2026 SewaSini</p>
        </footer>

    </div>

    <!-- PERHITUNGAN ESTIMASI HARGA -->
    <script>
        const durasiSelect = document.getElementById('durasi-sewa');
        const estimasiTotal = document.getElementById('estimasi-total');
        const hargaKos = {{ (float) $kos->harga }};

        durasiSelect.addEventListener('change', function () {
            const durasi = parseInt(this.value) || 0;
            const total = hargaKos * durasi;

            estimasiTotal.textContent = 'Rp' +
                new Intl.NumberFormat('id-ID').format(total);
        });
    </script>

</body>
</html>
