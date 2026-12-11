@extends('admin.template')

@section('content')
<div class="mt-3">
    <div class="card shadow-sm">
        <div class="card-body">
            <h3>Edit Produk</h3>

            @if ($errors->any())
                <div class="alert alert-danger mt-2">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="nama_produk" class="form-label">Nama Produk</label>
                        <input type="text" class="form-control" id="nama_produk" name="nama_produk"
                            value="{{ old('nama_produk', $product->nama_produk) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="kategori" class="form-label">Kategori</label>
                        <input type="text" class="form-control" id="kategori" name="kategori"
                            value="{{ old('kategori', $product->kategori) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="ukuran" class="form-label">Ukuran</label>
                        <input type="text" class="form-control" id="ukuran" name="ukuran"
                            value="{{ old('ukuran', $product->ukuran) }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="bahan" class="form-label">Bahan</label>
                        <input type="text" class="form-control" id="bahan" name="bahan"
                            value="{{ old('bahan', $product->bahan) }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="harga" class="form-label">Harga</label>
                        <input type="number" class="form-control" id="harga" name="harga"
                            value="{{ old('harga', $product->harga) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="stok" class="form-label">Stok</label>
                        <input type="number" class="form-control" id="stok" name="stok"
                            value="{{ old('stok', $product->stok) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="gambar" class="form-label">Gambar</label>
                        <input type="file" class="form-control" id="gambar" name="gambar">
                    </div>
                    <div class="col-md-6 mb-3">
                        @if ($product->gambar)
                            <label class="form-label d-block">Gambar Saat Ini</label>
                            <img src="{{ asset('images/' . $product->gambar) }}"
                                alt="{{ $product->nama_produk }}"
                                class="img-thumbnail" style="max-width: 100px;">
                        @endif
                    </div>
                    <div class="col-md-12 mt-2">
                        <button type="submit" class="btn btn-primary">Ubah</button>
                        <a href="{{ route('admin.products.index') }}" class="btn btn-danger">Batal</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection