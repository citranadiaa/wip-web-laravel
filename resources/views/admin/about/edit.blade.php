@extends('admin.template')

@section('content')
<div class="container py-4">
    <h4 class="mb-3">Edit Data About</h4>

    <form action="{{ route('admin.about.update', $about->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Judul</label>
            <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $about->title) }}" required>
            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Deskripsi Tentang WiPack</label>
            <textarea name="description" rows="5" class="form-control @error('description') is-invalid @enderror" required>{{ old('description', $about->description) }}</textarea>
            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Gambar Pabrik</label>
            @if($about->image)
                <div class="mb-2">
                    <img src="{{ asset($about->image) }}" alt="{{ $about->title }}" class="img-thumbnail" style="max-width: 160px;">
                </div>
            @endif
            <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" accept="image/*">
            @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('admin.about.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection