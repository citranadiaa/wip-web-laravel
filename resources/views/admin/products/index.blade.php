@extends('admin.template')

@section('content')
<div class="main-content">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-3 py-3">
            <h3>Data Produk</h3>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.products.create') }}" class="btn btn-primary">Tambah Produk</a>
                <a href="{{ route('admin.products.pdf') }}" class="btn btn-danger" target="_blank">Cetak PDF</a>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="card shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered align-middle" id="tabel_produk">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Gambar</th>
                                <th>Nama Produk</th>
                                <th>Kategori</th>
                                <th>Ukuran</th>
                                <th>Bahan</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($products as $product)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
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

                                        @if ($raw !== '')
                                            <img src="{{ asset('images/products/' . $raw) }}"
                                                alt="{{ $product->nama_produk }}"
                                                class="img-thumbnail"
                                                style="max-width: 100px; max-height: 60px; object-fit: cover;">
                                        @else
                                            <span>No Image</span>
                                        @endif
                                    </td>
                                    <td>{{ $product->nama_produk }}</td>
                                    <td>{{ $product->kategori }}</td>
                                    <td>{{ $product->ukuran ?? '-' }}</td>
                                    <td>{{ $product->bahan ?? '-' }}</td>
                                    <td>Rp {{ number_format($product->harga, 0, ',', '.') }}</td>
                                    <td>{{ $product->stok }}</td>
                                    <td>
                                        <a href="{{ route('admin.products.edit', $product->id) }}"
                                            class="btn btn-sm btn-warning">Edit</a>
                                        <form action="{{ route('admin.products.destroy', $product->id) }}"
                                            method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger"
                                                onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script>
    $(document).ready(function() {
        $('#tabel_produk').DataTable();
    });
</script>
@endsection