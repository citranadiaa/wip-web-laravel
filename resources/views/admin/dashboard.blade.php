@extends('admin.template')

@section('title', 'Dashboard Admin')

@section('content')
<div class="py-2">
    {{-- Judul Ringkas & Santai --}}
    <div class="mb-4">
        <span class="badge rounded-pill px-3 py-2 mb-2" style="background-color: #e9f3ea; color: #2b6cb0; color: #265c36;">
            Katalog WIPACK
        </span>
        <h2 class="h4 fw-bold mb-1" style="color: #1f2421;">
            Catatan &amp; Ringkasan Admin
        </h2>
        <p class="text-muted small mb-0">
            Halo <strong>Admin</strong> — ringkasan singkat katalog produk WIPACK saat ini.
        </p>
    </div>

    <div class="row g-4 py-3 mb-4 border-top border-bottom">
        <div class="col-sm-4">
            <div class="small text-muted">Katalog Produk</div>
            <div class="d-flex align-items-baseline gap-2 mt-1">
                <span class="fs-2 fw-bold" style="color: #265c36;">{{ $totalProducts }}</span>
                <span class="small text-muted">produk aktif</span>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="small text-muted">Akun Admin</div>
            <div class="d-flex align-items-baseline gap-2 mt-1">
                <span class="fs-2 fw-bold" style="color: #1f2421;">{{ $totalAdmins }}</span>
                <span class="small text-muted">akun terdaftar</span>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="small text-muted">Status Masuk</div>
            <div class="fw-semibold mt-2" style="color: #265c36;">Sesi Aktif</div>
            <div class="small text-muted">Akses admin terverifikasi</div>
        </div>
    </div>

    <div>
        <div class="small fw-semibold text-uppercase text-muted mb-2" style="letter-spacing: 0.05em;">
            Yang Bisa Diatur di Menu Admin
        </div>
        <div class="py-2 d-flex justify-content-between align-items-center border-bottom small">
            <span class="text-dark">Tambah, ubah &amp; hapus data produk (dengan pengecekan isian)</span>
            <span class="text-muted">Data &amp; Form</span>
        </div>
        <div class="py-2 d-flex justify-content-between align-items-center border-bottom small">
            <span class="text-dark">Pasang &amp; perbarui gambar produk paperbag/kemasan</span>
            <span class="text-muted">Foto Produk</span>
        </div>
        <div class="py-2 d-flex justify-content-between align-items-center border-bottom small">
            <span class="text-dark">Kelola profil utama, foto &amp; informasi tambahan pada halaman Tentang Kami</span>
            <span class="text-muted">Tentang Kami</span>
        </div>
        <div class="py-2 d-flex justify-content-between align-items-center small">
            <span class="text-dark">Cetak atau unduh laporan daftar produk</span>
            <span class="text-muted">Laporan PDF</span>
        </div>
    </div>
</div>
@endsection