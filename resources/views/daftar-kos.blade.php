
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Daftar Kos - SewaSini</title>

    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/sewasini.css') }}">
</head>

<body>

<div class="daftar-kos-page">

    <!-- NAVBAR -->
    <div class="container-fluid fixed-top bg-white shadow-sm">
        <div class="container px-0">
            <nav class="navbar navbar-expand navbar-light bg-white py-3">

                <a href="{{ url('/') }}" class="navbar-brand">
                    <h1 class="m-0 d-flex align-items-center"
                        style="color: #75452F; font-weight: 700;">
                        <i class="fas fa-home me-2" style="color: #8FB99A;"></i>
                        SewaSini
                    </h1>
                </a>

                <div class="navbar-collapse">
                    <div class="navbar-nav mx-auto">
                        <a href="{{ url('/') }}" class="nav-item nav-link">Home</a>
                        <a href="{{ url('/tentang-kami') }}" class="nav-item nav-link">Tentang Kami</a>
                        <a href="{{ route('kos.public') }}" class="nav-item nav-link active">Daftar Kos</a>
                          <a href="{{ url('/kontak') }}" class="nav-item nav-link active">Kontak</a>
                    </div>

                    <div class="d-flex align-items-center gap-2">
                        @auth

                            <a href="#" class="text-decoration-none" style="color: #75452F;">
                                <i class="fas fa-user-circle me-1"></i>
                                {{ auth()->user()->name }}
                            </a>
                        @else
                            <a href="{{ url('/login') }}" class="btn btn-login-home rounded-pill px-4">
                                Login
                            </a>

                            <a href="{{ url('/daftar-akun') }}"
                               class="btn rounded-pill px-4"
                               style="background-color: #75452F; color: white;">
                                Daftar Akun
                            </a>
                        @endauth
                    </div>
                </div>

            </nav>
        </div>
    </div>
    <!-- NAVBAR END -->


    <!-- HERO -->
    <section class="daftar-hero">
        <div class="container text-center">

            <span class="daftar-hero-label">
                <i class="fas fa-home me-2"></i>
                Temukan Tempat Tinggal Nyaman
            </span>

            <h1>
                Temukan Kos Terbaik
                <span>Sesuai Kebutuhanmu</span>
            </h1>

            <p>
                Cari dan temukan kos yang nyaman, aman, dan sesuai
                dengan kebutuhan serta anggaranmu.
            </p>

        </div>
    </section>
    <!-- HERO END -->


    <!-- PENCARIAN -->
    <section class="daftar-search-section">
        <div class="container">

            <div class="daftar-search-box">

                <div class="daftar-search-heading">
                    <h4>
                        <i class="fas fa-search me-2"></i>
                        Cari Kos Impianmu
                    </h4>

                    <p>Gunakan pilihan pencarian di bawah untuk menemukan kos.</p>
                </div>

                <form id="searchKosForm">
                    <div class="row g-3 align-items-end">

                        <div class="col-lg-3 col-md-6">
                            <label class="form-label">Lokasi</label>
                            <input type="text" name="lokasi" class="form-control"
                                   placeholder="Kota atau kecamatan">
                        </div>

                        <div class="col-lg-2 col-md-6">
                            <label class="form-label">Harga Minimum</label>
                            <input type="number" name="harga_min" class="form-control"
                                   placeholder="500000" min="0">
                        </div>

                        <div class="col-lg-2 col-md-6">
                            <label class="form-label">Harga Maksimum</label>
                            <input type="number" name="harga_max" class="form-control"
                                   placeholder="2000000" min="0">
                        </div>

                        <div class="col-lg-2 col-md-6">
                            <label class="form-label">Jenis Kos</label>
                            <select name="jenis" class="form-select">
                                <option value="">Semua Jenis</option>
                                <option value="putra">Putra</option>
                                <option value="putri">Putri</option>
                                <option value="campur">Campur</option>
                            </select>
                        </div>

                        <div class="col-lg-3 col-md-12">
                            <label class="form-label">Kata Kunci</label>

                            <div class="input-group">
                                <input type="text" name="keyword" class="form-control"
                                       placeholder="Nama atau fasilitas">

                                <button type="submit" class="btn btn-sewasini">
                                    <i class="fas fa-search me-1"></i>
                                    Cari
                                </button>
                            </div>
                        </div>

                    </div>
                </form>

            </div>
        </div>
    </section>
    <!-- PENCARIAN END -->


    <!-- HASIL PENCARIAN -->
    <main class="daftar-listing-section">
        <div class="container">

            <!-- TOOLBAR -->
            <div class="daftar-toolbar">

                <div>
                    <h4>Daftar Kos</h4>
                    <p id="jumlahHasil">
                        Menampilkan {{ $kos->count() }} dari {{ $kos->total() }} pilihan kos
                    </p>
                </div>

                <div class="daftar-toolbar-actions">

                    <button type="button" class="daftar-toolbar-btn" id="mapViewBtn">
                        <i class="fas fa-map-marked-alt me-2"></i>
                        Map View
                    </button>

                    <button type="button"
                            class="daftar-toolbar-btn"
                            data-bs-toggle="collapse"
                            data-bs-target="#filterKos">
                        <i class="fas fa-filter me-2"></i>
                        Filter
                    </button>

                    <select class="form-select daftar-sort" id="sortKos">
                        <option value="">Urutan Default</option>
                        <option value="murah">Harga Termurah</option>
                        <option value="mahal">Harga Termahal</option>
                        <option value="terbaru">Kos Terbaru</option>
                    </select>

                </div>
            </div>
            <!-- TOOLBAR END -->


            <!-- FILTER -->
            <div class="collapse" id="filterKos">
                <div class="daftar-filter-box">

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5>
                            <i class="fas fa-sliders-h me-2"></i>
                            Filter Kos
                        </h5>

                        <button type="button" class="btn-close"
                                data-bs-toggle="collapse"
                                data-bs-target="#filterKos"></button>
                    </div>

                    <form id="filterKosForm">

                        <div class="row g-4">

                            <div class="col-lg-3 col-md-6">
                                <h6>Lokasi</h6>
                                <input type="text" name="filter_lokasi"
                                       class="form-control"
                                       placeholder="Masukkan lokasi">
                            </div>

                            <div class="col-lg-3 col-md-6">
                                <h6>Rentang Harga</h6>

                                <input type="number" name="filter_harga_min"
                                       class="form-control mb-2"
                                       placeholder="Harga minimum" min="0">

                                <input type="number" name="filter_harga_max"
                                       class="form-control"
                                       placeholder="Harga maksimum" min="0">
                            </div>

                            <div class="col-lg-3 col-md-6">
                                <h6>Jenis Kos</h6>

                                <label class="daftar-check">
                                    <input type="checkbox" name="filter_jenis[]" value="putra">
                                    Putra
                                </label>

                                <label class="daftar-check">
                                    <input type="checkbox" name="filter_jenis[]" value="putri">
                                    Putri
                                </label>

                                <label class="daftar-check">
                                    <input type="checkbox" name="filter_jenis[]" value="campur">
                                    Campur
                                </label>
                            </div>

                            <div class="col-lg-3 col-md-6">
                                <h6>Fasilitas</h6>

                                <label class="daftar-check">
                                    <input type="checkbox" name="fasilitas[]" value="ac">
                                    AC
                                </label>

                                <label class="daftar-check">
                                    <input type="checkbox" name="fasilitas[]" value="wifi">
                                    WiFi
                                </label>

                                <label class="daftar-check">
                                    <input type="checkbox" name="fasilitas[]" value="parkir">
                                    Parkir
                                </label>

                                <label class="daftar-check">
                                    <input type="checkbox" name="fasilitas[]" value="dapur">
                                    Dapur
                                </label>

                                <label class="daftar-check">
                                    <input type="checkbox" name="fasilitas[]" value="furnished">
                                    Furnished
                                </label>
                            </div>

                            <div class="col-lg-3 col-md-6">
                                <h6>Kamar Mandi</h6>

                                <label class="daftar-check">
                                    <input type="checkbox" name="kamar_mandi[]" value="dalam">
                                    Kamar mandi dalam
                                </label>

                                <label class="daftar-check">
                                    <input type="checkbox" name="kamar_mandi[]" value="luar">
                                    Kamar mandi luar
                                </label>
                            </div>

                            <div class="col-lg-3 col-md-6">
                                <h6>Periode Pembayaran</h6>

                                <select name="periode" class="form-select">
                                    <option value="">Semua Periode</option>
                                    <option value="bulanan">Bulanan</option>
                                    <option value="tahunan">Tahunan</option>
                                </select>
                            </div>

                            <div class="col-lg-3 col-md-6">
                                <h6>Ketersediaan Kamar</h6>

                                <label class="daftar-check">
                                    <input type="checkbox" name="tersedia" value="1">
                                    Kamar tersedia
                                </label>
                            </div>

                        </div>

                        <div class="daftar-filter-actions mt-4">

                            <button type="reset" class="btn btn-outline-secondary">
                                Reset Filter
                            </button>

                            <button type="submit" class="btn btn-sewasini">
                                Terapkan Filter
                            </button>

                        </div>

                    </form>
                </div>
            </div>
            <!-- FILTER END -->


            <!-- DAFTAR KOS -->
            <div class="row g-4 mt-2" id="listingKos">

                @forelse ($kos as $item)

                    <div class="col-lg-6 kos-item">

                        <div class="daftar-kos-card"
                            data-name="{{ $item->nama_kos }}"
                            data-location="{{ $item->lokasi }}"
                            data-price="{{ $item->harga }}"
                            data-type="{{ strtolower($item->kategori) }}"
                            data-facilities='@json($item->fasilitas ?? [])'
                            data-bathroom="{{ strtolower($item->kamar_mandi ?? '') }}"
                            data-period="{{ strtolower($item->periode_sewa ?? '') }}"
                            data-available="{{ ($item->kamar_tersedia ?? 0) > 0 ? 'true' : 'false' }}"
                            data-newest="{{ $item->created_at->timestamp }}">

                            <!-- FOTO KOS -->
                            <!-- FOTO KOS -->
<div class="daftar-kos-photo">

    @if ($item->kategori === 'putra')
        <span class="kategori-badge">Putra</span>
    @elseif ($item->kategori === 'putri')
        <span class="kategori-badge">Putri</span>
    @else
        <span class="kategori-badge">Campur</span>
    @endif

    @if (!empty($item->foto) && !empty($item->foto[0]))
        <img
            src="{{ asset('storage/' . $item->foto[0]) }}"
            alt="{{ $item->nama_kos }}"
            onerror="this.onerror=null; this.src='{{ asset('assets/img/kos/kos-1.jpg') }}';">
    @else
        <img
            src="{{ asset('assets/img/kos/kos-1.jpg') }}"
            alt="{{ $item->nama_kos }}">
    @endif

</div>
                            <!-- FOTO KOS END -->


                            <!-- INFORMASI KOS -->
                            <div class="daftar-kos-content">

                                <h5>{{ $item->nama_kos }}</h5>

                                <div class="daftar-kos-rating">
                                    <i class="fas fa-star"></i>
                                    0
                                    <span>Belum ada ulasan</span>
                                </div>

                                <p class="daftar-kos-location">
                                    <i class="fas fa-map-marker-alt"></i>
                                    {{ $item->lokasi }}
                                </p>

                                <p class="daftar-kos-info">
                                    {{ $item->deskripsi_singkat }}
                                </p>

                                <div class="daftar-kos-bottom">

                                    <div>
                                        <strong>
                                            Rp {{ number_format($item->harga, 0, ',', '.') }}
                                        </strong>

                                        <small>
                                            / {{ $item->periode_sewa === 'tahunan' ? 'tahun' : 'bulan' }}
                                        </small>
                                    </div>

                                    <a href="{{ route('kos.show', $item->id) }}"
                                       class="btn-detail">
                                        Lihat Detail
                                    </a>

                                </div>

                            </div>
                            <!-- INFORMASI KOS END -->

                        </div>

                    </div>

                @empty

                    <div class="col-12 text-center py-5">
                        <h5>Belum ada kos yang tersedia.</h5>
                        <p>Silakan cek kembali nanti.</p>
                    </div>

                @endforelse

            </div>
            <!-- DAFTAR KOS END -->


            <!-- PESAN KOS KOSONG -->
            <div id="pesanKosong" class="text-center py-5" style="display: none;">

                <i class="fas fa-search fa-3x mb-3"
                   style="color: #8FB99A;"></i>

                <h5 style="color: #75452F;">Kos tidak ditemukan</h5>

                <p style="color: #888;">
                    Coba ubah kata kunci atau pilihan filter kamu.
                </p>

                <button type="button" class="btn btn-sewasini" id="resetSemua">
                    Reset Pencarian
                </button>

            </div>


            <!-- PAGINATION -->
            @if ($kos->hasPages())

                <div class="daftar-pagination" id="paginationKos">

                    @if ($kos->onFirstPage())

                        <span class="page-item-custom disabled">
                            <i class="fas fa-chevron-left"></i>
                        </span>

                    @else

                        <a href="{{ $kos->previousPageUrl() }}" class="page-item-custom">
                            <i class="fas fa-chevron-left"></i>
                        </a>

                    @endif


                    @for ($i = 1; $i <= $kos->lastPage(); $i++)

                        <a href="{{ $kos->url($i) }}"
                           class="page-item-custom {{ $kos->currentPage() == $i ? 'active' : '' }}">
                            {{ $i }}
                        </a>

                    @endfor


                    @if ($kos->hasMorePages())

                        <a href="{{ $kos->nextPageUrl() }}" class="page-item-custom">
                            <i class="fas fa-chevron-right"></i>
                        </a>

                    @else

                        <span class="page-item-custom disabled">
                            <i class="fas fa-chevron-right"></i>
                        </span>

                    @endif

                </div>

            @endif
            <!-- PAGINATION END -->

        </div>
    </main>
    <!-- LISTING END -->


    <!-- FOOTER -->
    <footer class="sewasini-footer">

        <div class="container">

            <div class="row footer-main align-items-center">

                <div class="col-lg-3 col-md-6 footer-brand">

                    <h3 class="footer-logo">
                        <i class="fas fa-home me-2"></i>
                        SewaSini
                    </h3>

                    <p>
                        Temukan tempat tinggal nyaman dan sesuai kebutuhanmu
                        bersama SewaSini.
                    </p>

                    <div class="footer-social">
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-whatsapp"></i></a>
                    </div>

                </div>

                <div class="col-lg-2 col-md-6 footer-navigation">

                    <h6>Navigasi</h6>

                    <a href="{{ url('/') }}">Home</a>
                    <a href="{{ route('kos.public') }}">Daftar Kos</a>
                    <a href="{{ url('/#tentang') }}">Tentang Kami</a>
                    <a href="{{ url('/#kontak') }}">Kontak</a>

                </div>

                <div class="col-lg-3 col-md-6 footer-contact">

                    <h6>Hubungi Kami</h6>

                    <p>
                        <i class="fas fa-map-marker-alt me-2"></i>
                        Pekanbaru, Riau
                    </p>

                    <p>
                        <i class="fas fa-envelope me-2"></i>
                        sew asini@example.com
                    </p>

                    <p>
                        <i class="fas fa-phone me-2"></i>
                        08xxxxxxxxxx
                    </p>

                </div>

                <div class="col-lg-4 col-md-6">

                    <div class="footer-illustration">

                        <div class="footer-landscape">

                            <div class="footer-sun"></div>

                            <i class="fas fa-home footer-house"></i>
                            <i class="fas fa-tree footer-tree tree-one"></i>
                            <i class="fas fa-tree footer-tree tree-two"></i>
                            <i class="fas fa-star footer-star star-one"></i>
                            <i class="fas fa-star footer-star star-two"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <div class="footer-copyright">
            <p>© 2026 SewaSini. Semua Hak Dilindungi.</p>
        </div>

    </footer>
    <!-- FOOTER END -->

</div>


<!-- BOOTSTRAP JS -->
<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>


<!-- LOGIKA PENCARIAN DAN FILTER -->
<script>
document.addEventListener('DOMContentLoaded', function () {

    const searchForm = document.getElementById('searchKosForm');
    const filterForm = document.getElementById('filterKosForm');
    const sortSelect = document.getElementById('sortKos');

    const listing = document.getElementById('listingKos');
    const jumlahHasil = document.getElementById('jumlahHasil');
    const pesanKosong = document.getElementById('pesanKosong');
    const pagination = document.getElementById('paginationKos');

    const cards = Array.from(
        document.querySelectorAll('.daftar-kos-card')
    );

    // Mengambil nilai input
    function nilai(form, name) {

        const input = form.querySelector(`[name="${name}"]`);

        return input ? input.value.trim().toLowerCase() : '';

    }

    // Mengambil checkbox yang dipilih
    function checkboxTerpilih(form, name) {

        return Array.from(
            form.querySelectorAll(`[name="${name}"]:checked`)
        ).map(input => input.value.toLowerCase());

    }

    // Menyamakan format teks fasilitas
    function normalisasi(teks) {

        return String(teks)
            .toLowerCase()
            .replace(/[^a-z0-9]/g, '');

    }

    // Fungsi utama pencarian dan filter
    function jalankanFilter() {

        const lokasi = nilai(searchForm, 'lokasi');
        const keyword = nilai(searchForm, 'keyword');

        const hargaMin = nilai(searchForm, 'harga_min')
            ? Number(nilai(searchForm, 'harga_min'))
            : 0;

        const hargaMax = nilai(searchForm, 'harga_max')
            ? Number(nilai(searchForm, 'harga_max'))
            : Infinity;

        const jenis = nilai(searchForm, 'jenis');

        const filterLokasi = nilai(filterForm, 'filter_lokasi');

        const filterHargaMin = nilai(filterForm, 'filter_harga_min')
            ? Number(nilai(filterForm, 'filter_harga_min'))
            : 0;

        const filterHargaMax = nilai(filterForm, 'filter_harga_max')
            ? Number(nilai(filterForm, 'filter_harga_max'))
            : Infinity;

        const jenisDipilih = checkboxTerpilih(
            filterForm,
            'filter_jenis[]'
        );

        const fasilitasDipilih = checkboxTerpilih(
            filterForm,
            'fasilitas[]'
        );

        const kamarMandiDipilih = checkboxTerpilih(
            filterForm,
            'kamar_mandi[]'
        );

        const periode = nilai(filterForm, 'periode');

        const hanyaTersedia =
            filterForm.querySelector('[name="tersedia"]').checked;

        let hasil = [];

        cards.forEach(card => {

            const nama = card.dataset.name.toLowerCase();
            const alamat = card.dataset.location.toLowerCase();

            const harga = Number(card.dataset.price);
            const tipe = card.dataset.type.toLowerCase();

            let fasilitas = [];

            try {
                fasilitas = JSON.parse(
                    card.dataset.facilities || '[]'
                );
            } catch (error) {
                fasilitas = [];
            }

            fasilitas = fasilitas.map(item =>
                normalisasi(item)
            );

            const kamarMandi = card.dataset.bathroom;
            const periodeKos = card.dataset.period;

            const tersedia = card.dataset.available === 'true';

            // Filter lokasi
            const cocokLokasi =
                (!lokasi || alamat.includes(lokasi)) &&
                (!filterLokasi || alamat.includes(filterLokasi));

            // Filter nama dan fasilitas
            const cocokKeyword =
                !keyword ||
                nama.includes(keyword) ||
                alamat.includes(keyword) ||
                fasilitas.some(item => item.includes(normalisasi(keyword)));

            // Filter harga
            const cocokHarga =
                harga >= hargaMin &&
                harga <= hargaMax &&
                harga >= filterHargaMin &&
                harga <= filterHargaMax;

            // Filter jenis kos
            const cocokJenis =
                (!jenis || tipe === jenis) &&
                (
                    jenisDipilih.length === 0 ||
                    jenisDipilih.includes(tipe)
                );

            // Filter fasilitas
            const cocokFasilitas =
                fasilitasDipilih.every(item =>
                    fasilitas.includes(normalisasi(item))
                );

            // Filter kamar mandi
            const cocokKamarMandi =
                kamarMandiDipilih.length === 0 ||
                kamarMandiDipilih.includes(kamarMandi);

            // Filter periode pembayaran
            const cocokPeriode =
                !periode || periodeKos === periode;

            // Filter ketersediaan kamar
            const cocokKetersediaan =
                !hanyaTersedia || tersedia;

            const cocok =
                cocokLokasi &&
                cocokKeyword &&
                cocokHarga &&
                cocokJenis &&
                cocokFasilitas &&
                cocokKamarMandi &&
                cocokPeriode &&
                cocokKetersediaan;

            if (cocok) {
                hasil.push(card);
            }

        });


        // PENGURUTAN
        const urutan = sortSelect.value;

        if (urutan === 'murah') {

            hasil.sort((a, b) =>
                Number(a.dataset.price) - Number(b.dataset.price)
            );

        } else if (urutan === 'mahal') {

            hasil.sort((a, b) =>
                Number(b.dataset.price) - Number(a.dataset.price)
            );

        } else if (urutan === 'terbaru') {

            hasil.sort((a, b) =>
                Number(b.dataset.newest) - Number(a.dataset.newest)
            );

        }


        // Sembunyikan semua kartu
        cards.forEach(card => {

            card.closest('.kos-item').style.display = 'none';

        });


        // Tampilkan kartu yang sesuai
        hasil.forEach(card => {

            const item = card.closest('.kos-item');

            item.style.display = '';
            listing.appendChild(item);

        });


        // Jumlah hasil
        jumlahHasil.textContent =
            `Menampilkan ${hasil.length} pilihan kos`;

        // Pesan jika tidak ditemukan
        pesanKosong.style.display =
            hasil.length === 0 ? 'block' : 'none';

        // Pagination
        if (pagination) {

            pagination.style.display =
                hasil.length === 0 ? 'none' : 'flex';

        }

    }


    // Tombol pencarian
    searchForm.addEventListener('submit', function (event) {

        event.preventDefault();
        jalankanFilter();

    });


    // Tombol terapkan filter
    filterForm.addEventListener('submit', function (event) {

        event.preventDefault();

        jalankanFilter();

        const filterElement = document.getElementById('filterKos');

        if (window.bootstrap) {

            bootstrap.Collapse
                .getOrCreateInstance(filterElement)
                .hide();

        }

    });


    // Reset filter tambahan
    filterForm.addEventListener('reset', function () {

        setTimeout(jalankanFilter, 0);

    });


    // Pengurutan
    sortSelect.addEventListener('change', jalankanFilter);


    // Reset seluruh pencarian
    document.getElementById('resetSemua').addEventListener('click', function () {

        searchForm.reset();
        filterForm.reset();

        sortSelect.value = '';

        jalankanFilter();

    });


    // Map View belum terhubung ke data peta
    document.getElementById('mapViewBtn').addEventListener('click', function () {

        alert('Fitur Map View belum tersedia.');

    });


    // Jalankan saat halaman pertama kali dibuka
    jalankanFilter();

});
</script>

</body>
</html>
