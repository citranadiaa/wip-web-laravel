<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Produk WIPACK</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12px;
        }
        h1 {
            font-size: 20px;
            margin-bottom: 12px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #333;
            padding: 8px;
            vertical-align: middle;
        }
        img {
            max-width: 90px;
            max-height: 90px;
        }
    </style>
</head>

<body>
    <h1>Data Produk WIPACK</h1>
    <table>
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
            </tr>
        </thead>
        <tbody>
            @foreach ($products as $index => $product)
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

                    $pathGambar = public_path('images/products/' . $raw);
                    $adaGambar = $raw !== '' && file_exists($pathGambar) && is_file($pathGambar);
                @endphp
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>
                        @if ($adaGambar)
                            <img src="{{ $pathGambar }}" alt="{{ $product->nama_produk }}">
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
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>