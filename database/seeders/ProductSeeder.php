<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'nama_produk' => 'Paperbag Kraft Tali Pilin Medium',
                'kategori'    => 'Tali Pilin & Pipih',
                'ukuran'      => '22 x 10 x 25 cm',
                'bahan'       => 'Kraft Cokelat 150 gsm',
                'harga'       => 1500,
                'stok'        => 500,
                'gambar'      => 'image1.png',
            ],
            [
                'nama_produk' => 'Paperbag Kraft Tali Pilin Large',
                'kategori'    => 'Tali Pilin & Pipih',
                'ukuran'      => '30 x 12 x 40 cm',
                'bahan'       => 'Kraft Cokelat 150 gsm',
                'harga'       => 2500,
                'stok'        => 350,
                'gambar'      => 'image2.png',
            ],
            [
                'nama_produk' => 'Paperbag White Kraft Tali Pipih',
                'kategori'    => 'Tali Pilin & Pipih',
                'ukuran'      => '20 x 10 x 20 cm',
                'bahan'       => 'White Kraft 120 gsm',
                'harga'       => 1200,
                'stok'        => 600,
                'gambar'      => 'image3.png',
            ],
            [
                'nama_produk' => 'Paperbag Butik Laminasi Doff',
                'kategori'    => 'Tali Pilin & Pipih',
                'ukuran'      => '25 x 10 x 35 cm',
                'bahan'       => 'Art Paper 210 gsm',
                'harga'       => 4000,
                'stok'        => 200,
                'gambar'      => 'image4.png',
            ],
            [
                'nama_produk' => 'Paperbag Tas Belanja Kraft Polos',
                'kategori'    => 'Tali Pilin & Pipih',
                'ukuran'      => '18 x 8 x 24 cm',
                'bahan'       => 'Kraft Cokelat 125 gsm',
                'harga'       => 1000,
                'stok'        => 1000,
                'gambar'      => 'image5.png',
            ],
            [
                'nama_produk' => 'Paperbag Tas Oleh-oleh Jumbo',
                'kategori'    => 'Tali Pilin & Pipih',
                'ukuran'      => '35 x 15 x 45 cm',
                'bahan'       => 'Kraft Cokelat 200 gsm',
                'harga'       => 3500,
                'stok'        => 150,
                'gambar'      => 'image6.png',
            ],
            [
                'nama_produk' => 'Paperbag Box Makanan Small',
                'kategori'    => 'Tanpa Tali / Box',
                'ukuran'      => '15 x 15 x 10 cm',
                'bahan'       => 'Duplex Coated 310 gsm',
                'harga'       => 800,
                'stok'        => 800,
                'gambar'      => 'image7.png',
            ],
            [
                'nama_produk' => 'Paperbag Box Kue Medium',
                'kategori'    => 'Tanpa Tali / Box',
                'ukuran'      => '20 x 20 x 12 cm',
                'bahan'       => 'Kraft Cokelat 250 gsm',
                'harga'       => 1500,
                'stok'        => 400,
                'gambar'      => 'image8.png',
            ],
            [
                'nama_produk' => 'Paperbag Goodie Bag Polos',
                'kategori'    => 'Tanpa Tali / Box',
                'ukuran'      => '25 x 10 x 30 cm',
                'bahan'       => 'Kraft Cokelat 150 gsm',
                'harga'       => 1300,
                'stok'        => 450,
                'gambar'      => 'image9.png',
            ],
            [
                'nama_produk' => 'Paperbag Box Souvenir Eksklusif',
                'kategori'    => 'Tanpa Tali / Box',
                'ukuran'      => '22 x 22 x 8 cm',
                'bahan'       => 'Ivory 300 gsm',
                'harga'       => 3000,
                'stok'        => 250,
                'gambar'      => 'image10.png',
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}