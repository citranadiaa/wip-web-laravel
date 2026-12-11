@extends('layouts.app')

@section('content')
@php
    $defaultDescription = "Dengan pengalaman bertahun-tahun di industri pengemasan, kami menyediakan solusi paperbag dan kemasan kertas yang rapi, fungsional, dan ramah lingkungan untuk mendukung pertumbuhan bisnis serta citra merek Anda.\n\nMulai dari ketersediaan produk siap pakai hingga diskusi kebutuhan ukuran, bahan, dan cetak khusus, tim kami siap membantu secara langsung.";
    $paragraphs = preg_split("/\r\n|\n|\r/", trim($about->description ?? $defaultDescription));
@endphp

<div class="container py-5">
    {{-- Bagian Utama (Data Pertama) --}}
    <div class="row align-items-stretch bg-white rounded-4 shadow-sm overflow-hidden mb-5 g-0">
        <div class="col-lg-6 p-4 p-md-5 d-flex flex-column justify-content-center" style="background-color: #f6f7f6;">
            <p class="text-uppercase fw-semibold small mb-2" style="color: #4CAF50; letter-spacing: 1px;">
                Tentang WIPACK
            </p>
            <h1 class="fw-bold mb-3" style="color: #2b2623;">
                {{ $about->title ?? 'Berpengalaman di Industri Kemasan Kertas' }}
            </h1>

            @foreach($paragraphs as $paragraph)
                @if(trim($paragraph) !== '')
                    <p class="text-muted {{ $loop->last ? 'mb-4' : 'mb-3' }}">
                        {{ $paragraph }}
                    </p>
                @endif
            @endforeach
        </div>

        <div class="col-lg-6">
            <div id="aboutGalleryCarousel" class="carousel slide h-100" data-bs-ride="carousel">
                <div class="carousel-indicators">
                    <button type="button" data-bs-target="#aboutGalleryCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Foto 1"></button>
                    <button type="button" data-bs-target="#aboutGalleryCarousel" data-bs-slide-to="1" aria-label="Foto 2"></button>
                    <button type="button" data-bs-target="#aboutGalleryCarousel" data-bs-slide-to="2" aria-label="Foto 3"></button>
                    <button type="button" data-bs-target="#aboutGalleryCarousel" data-bs-slide-to="3" aria-label="Foto 4"></button>
                    <button type="button" data-bs-target="#aboutGalleryCarousel" data-bs-slide-to="4" aria-label="Foto 5"></button>
                    <button type="button" data-bs-target="#aboutGalleryCarousel" data-bs-slide-to="5" aria-label="Foto 6"></button>
                </div>

                <div class="carousel-inner h-100">
                    <div class="carousel-item active h-100">
                        <img src="{{ !empty($about?->image) ? asset($about->image) : asset('images/about-factory1.jpg') }}"
                             alt="{{ $about->title ?? 'Area produksi' }}"
                             class="d-block w-100 h-100"
                             style="min-height: 360px; max-height: 440px; object-fit: cover;">
                    </div>
                    <div class="carousel-item h-100">
                        <img src="{{ asset('images/about-factory2.jpg') }}"
                             alt="Area produksi"
                             class="d-block w-100 h-100"
                             style="min-height: 360px; max-height: 440px; object-fit: cover;">
                    </div>
                    <div class="carousel-item h-100">
                        <img src="{{ asset('images/about-factory3.jpg') }}"
                             alt="Area produksi"
                             class="d-block w-100 h-100"
                             style="min-height: 360px; max-height: 440px; object-fit: cover;">
                    </div>
                    <div class="carousel-item h-100">
                        <img src="{{ asset('images/about-factory4.jpg') }}"
                             alt="Area produksi"
                             class="d-block w-100 h-100"
                             style="min-height: 360px; max-height: 440px; object-fit: cover;">
                    </div>
                    <div class="carousel-item h-100">
                        <img src="{{ asset('images/about-factory5.jpg') }}"
                             alt="Area produksi"
                             class="d-block w-100 h-100"
                             style="min-height: 360px; max-height: 440px; object-fit: cover;">
                    </div>
                    <div class="carousel-item h-100">
                        <img src="{{ asset('images/about-factory6.jpg') }}"
                             alt="Area produksi"
                             class="d-block w-100 h-100"
                             style="min-height: 360px; max-height: 440px; object-fit: cover;">
                    </div>
                </div>

                <button class="carousel-control-prev" type="button" data-bs-target="#aboutGalleryCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Sebelumnya</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#aboutGalleryCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Berikutnya</span>
                </button>
            </div>
        </div>
    </div>

    {{-- Visi & Misi --}}
    <div class="row g-4 mb-5">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                <h4 class="fw-bold mb-3" style="color: #2e8b57;">Visi Kami</h4>
                <p class="text-muted mb-0">
                    Menjadi produsen paperbag dan kemasan kertas terdepan yang inovatif, terjangkau, dan mendukung pelestarian lingkungan.
                </p>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                <h4 class="fw-bold mb-3" style="color: #2e8b57;">Misi Kami</h4>
                <ul class="text-muted mb-0 ps-3">
                    <li class="mb-2">Menyediakan produk kemasan berkualitas tinggi yang tahan lama.</li>
                    <li class="mb-2">Memberikan pelayanan pemesanan kustom yang cepat dan fleksibel.</li>
                    <li>Menggunakan bahan baku daur ulang yang ramah lingkungan.</li>
                </ul>
            </div>
        </div>
    </div>

    {{-- Data Tambahan dari Admin --}}
    @if($extraAbouts->isNotEmpty())
        <div class="row g-4">
            @foreach($extraAbouts as $item)
                @php
                    $lines = preg_split("/\r\n|\n|\r/", trim($item->description));
                    $bulletLines = [];
                    $textLines = [];

                    foreach ($lines as $line) {
                        $clean = trim($line);
                        if ($clean === '') continue;

                        if (preg_match('/^[-*•]\s*(.+)$/', $clean, $matches)) {
                            $bulletLines[] = $matches[1];
                        } else {
                            $textLines[] = $clean;
                        }
                    }
                @endphp

                <div class="col-12">
                    <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5">
                        @if(!empty($item->image))
                            <div class="mb-4">
                                <img src="{{ asset($item->image) }}"
                                     alt="{{ $item->title }}"
                                     class="rounded-3 w-100"
                                     style="max-height: 380px; object-fit: cover;">
                            </div>
                        @endif

                        <h4 class="fw-bold mb-3" style="color: #2e8b57;">{{ $item->title }}</h4>

                        @foreach($textLines as $txt)
                            <p class="text-muted mb-2">{{ $txt }}</p>
                        @endforeach

                        @if(count($bulletLines) > 0)
                            <ul class="text-muted mb-0 ps-3">
                                @foreach($bulletLines as $bullet)
                                    <li class="mb-1">{{ $bullet }}</li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection