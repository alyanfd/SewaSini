
<!-- REKOMENDASI KOS -->
<section class="container-fluid kos-section py-5">
    <div class="container py-4">

        <div class="kos-heading text-center mb-5">
            <span class="kos-label">Temukan Tempat Tinggalmu</span>
            <h2>Rekomendasi Kos</h2>
            <p>
                Pilihan kos nyaman yang bisa kamu pertimbangkan
                sesuai kebutuhanmu.
            </p>
        </div>

        <div class="row g-4">

            @forelse ($kos as $item)
                <div class="col-md-6 col-lg-3">
                    <div class="kos-card">

                        <div class="kos-image">
                            @if (!empty($item->foto) && count($item->foto) > 0)
                                <img
                                    src="{{ asset('storage/' . $item->foto[0]) }}"
                                    alt="Foto {{ $item->nama_kos }}">
                            @else
                                <img
                                    src="{{ asset('assets/img/kos-default.jpg') }}"
                                    alt="Foto kos">
                            @endif

                            <span class="kos-category">
                                Kos {{ ucfirst($item->kategori) }}
                            </span>
                        </div>

                        <div class="kos-card-body">

                            <h5>{{ $item->nama_kos }}</h5>

                            <p class="kos-location">
                                <i class="fas fa-map-marker-alt"></i>
                                {{ $item->lokasi }}
                            </p>

                            <p class="kos-description">
                                {{ $item->deskripsi_singkat }}
                            </p>

                            <div class="kos-card-footer">

                                <div class="kos-price">
                                    <strong>
                                        Rp{{ number_format($item->harga, 0, ',', '.') }}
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

                    </div>
                </div>

            @empty
                <div class="col-12">
                    <div class="text-center py-5">
                        <i class="fas fa-house-user mb-3"
                            style="font-size: 45px; color: #8FB99A;"></i>

                        <h5 style="color: #75452F;">
                            Belum Ada Kos yang Terdaftar
                        </h5>

                        <p class="text-muted mb-0">
                            Kos yang sudah didaftarkan pemilik akan muncul di sini.
                        </p>
                    </div>
                </div>
            @endforelse

        </div>

        @if ($kos->isNotEmpty())
            <div class="text-center mt-5">
                <a href="{{ route('kos.public') }}" class="btn-more-kos">
                    Lihat Semua Kos
                    <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
        @endif

    </div>
</section>
<!-- REKOMENDASI KOS END -->
