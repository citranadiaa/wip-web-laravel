@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="mb-4 text-center">
        <h2 class="fw-bold text-dark">
            @if(isset($currentCategory) && $currentCategory != 'Semua Produk')
                {{ $currentCategory }}
            @else
                Katalog Produk Wipack
            @endif
        </h2>
    </div>

    <div class="row g-4">
        @forelse ($products as $product)
            @php
                $raw = trim((string) ($product->gambar ?? ''));
                $raw = ltrim($raw, '/');

                if (str_starts_with($raw, 'images/products/')) {
                    $raw = substr($raw, strlen('images/products/'));
                } elseif (str_starts_with($raw, 'products/')) {
                    $raw = substr($raw, strlen('products/'));
                } elseif (str_starts_with($raw, 'images/')) {
                    $raw = substr($raw, strlen('images/'));
                }
            @endphp

            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0">
                    @if ($raw !== '')
                        <img src="{{ asset('images/products/' . $raw) }}"
                             alt="{{ $product->nama_produk }}"
                             class="card-img-top"
                             style="height: 400px; object-fit: cover;">
                    @else
                        <div class="d-flex align-items-center justify-content-center bg-light text-muted" style="height: 200px;">
                            No Image
                        </div>
                    @endif

                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold">{{ $product->nama_produk }}</h5>
                        <p class="card-text text-muted small">
                            Ukuran {{ $product->ukuran }} — Rp {{ number_format($product->harga, 0, ',', '.') }} / pcs
                        </p>
                        <p class="small text-secondary mb-3">
                            <strong>Bahan:</strong> {{ $product->bahan }}
                        </p>

                        <a href="{{ route('products.show', $product->id) }}" class="btn btn-primary w-100 mt-auto">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-warning text-center">Belum ada data produk untuk kategori ini.</div>
            </div>
        @endforelse
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $products->links() }}
    </div>
</div>
@endsection