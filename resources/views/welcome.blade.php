@extends('layouts.app')

@section('content')
<div class="hero-section text-white text-center d-flex align-items-center mb-5" style="
    background: linear-gradient(rgba(0, 0, 0, 0.55), rgba(0, 0, 0, 0.55)), url('{{ asset('bootstrap-5.3.8-dist/images/bg.jpg') }}');
    background-size: cover;
    background-position: center;
    min-height: 600px;
    padding-top: 110px !important;
    padding-bottom: 110px !important;
">
    <div class="container">
        <h1 class="fw-bold display-4 mb-3" style="color: #ffffff !important;">Selamat Datang di WIPACK</h1>
        <p class="lead mb-4 fs-5 opacity-90" style="max-width: 800px; margin: 0 auto;">
            Pusat Produksi Paperbag &amp; Kemasan Kertas Berkualitas, Elegan, dan Ramah Lingkungan.
        </p>
        <div class="pt-2">
            <a href="{{ url('/products') }}" class="btn btn-lg px-4 py-2 me-3 fw-semibold text-white" style="background-color: #4CAF50;">Lihat Katalog Produk</a>
            <a href="https://api.whatsapp.com/send/?phone=6281519298078&text&type=phone_number&app_absent=0"
               target="_blank"
               rel="noopener"
               class="btn btn-outline-light btn-lg px-4 py-2 fw-semibold">Custom Order</a>
        </div>
    </div>
</div>

<div class="container py-4 mb-5">
    <p class="text-uppercase fw-semibold small mb-2" style="color: #4CAF50; letter-spacing: 1px;">
        Our Product Categories
    </p>
    <h2 class="fw-bold mb-5" style="color: #2b2623; max-width: 780px; line-height: 1.2;">
        Tunjukkan pada Pelanggan Bahwa Bisnis Anda Tampil Berkelas dan Modern
    </h2>

    <div class="row g-4">
        <div class="col-md-4">
            <img src="{{ asset('images/ico-1.png') }}"
                 alt="Ready Stock Paper Bags"
                 class="img-fluid mb-3"
                 style="height: 64px; object-fit: contain;">
            <h4 class="fw-bold mb-2" style="color: #2b2623;">Ready Stock Paperbag</h4>
            <p class="text-muted mb-0">
                Pilih dari paperbag siap pakai dengan berbagai ukuran dan model yang sudah tersedia untuk kebutuhan cepat tanpa antrean PO.
            </p>
        </div>

        <div class="col-md-4">
            <img src="{{ asset('images/ico-2.png') }}"
                 alt="Print Your Own Logo"
                 class="img-fluid mb-3"
                 style="height: 64px; object-fit: contain;">
            <h4 class="fw-bold mb-2" style="color: #2b2623;">Cetak Logo Sendiri</h4>
            <p class="text-muted mb-0">
                Tingkatkan nilai brand Anda dengan mencetak logo usaha sendiri di paperbag berkualitas untuk memperkuat identitas bisnis.
            </p>
        </div>

        <div class="col-md-4">
            <img src="{{ asset('images/ico-3.png') }}"
                 alt="Customize Paper Bags"
                 class="img-fluid mb-3"
                 style="height: 64px; object-fit: contain;">
            <h4 class="fw-bold mb-2" style="color: #2b2623;">Paperbag Custom (PO)</h4>
            <p class="text-muted mb-0">
                Butuh spesifikasi lebih khusus? Atur ukuran, bahan, dan desain paperbag sesuai kebutuhan bisnis Anda melalui sistem PO via WhatsApp.
            </p>
        </div>
    </div>
</div>
@endsection