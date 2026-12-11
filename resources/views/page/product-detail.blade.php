@extends('layouts.app')

@section('content')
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

<div class="container py-5">
    <div class="row align-items-center">
        <div class="col-md-5">
            @if ($raw !== '')
                <img src="{{ asset('images/products/' . $raw) }}"
                     class="img-fluid rounded shadow-sm"
                     alt="{{ $product->nama_produk }}">
            @else
                <div class="d-flex align-items-center justify-content-center bg-light text-muted rounded shadow-sm" style="height: 300px;">
                    No Image
                </div>
            @endif
        </div>
        <div class="col-md-7">
            <span class="badge bg-secondary mb-2">{{ $product->kategori }}</span>
            <h2>{{ $product->nama_produk }}</h2>
            <h4 class="text-primary fw-bold my-3">Rp {{ number_format($product->harga, 0, ',', '.') }} <small class="text-muted fs-6">/ pcs</small></h4>

            <p class="text-muted">{{ $product->deskripsi ?? 'Paperbag berkualitas tinggi ramah lingkungan, cocok untuk kebutuhan bisnis, toko pakaian, souvenir, dan berbagai acara spesial Anda.' }}</p>

            <ul class="list-unstyled my-4">
                <li><strong>Ukuran:</strong> {{ $product->ukuran ?? 'Standar (Custom Available)' }}</li>
                <li><strong>Bahan:</strong> {{ $product->bahan ?? 'Kraft Cokelat / Art Carton' }}</li>
                <li><strong>Stok Tersedia:</strong> <span class="badge bg-success">{{ $product->stok }} pcs</span></li>
            </ul>

            <div class="d-flex align-items-center" style="gap: 15px !important;">
                <a href="https://api.whatsapp.com/send/?phone=6281519298078&text&type=phone_number&app_absent=0" class="btn text-white fw-semibold px-4 py-2 me-3" style="background-color: #4CAF50;">Pesan Custom Ukuran Ini</a>
                <a href="{{ url('/products') }}" class="btn fw-semibold px-4 py-2" style="color: #4CAF50; border-color: #4CAF50; background-color: transparent;">Kembali ke Katalog</a>
            </div>
        </div>
    </div>
</div>
@endsection