<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Barryvdh\DomPDF\Facade\Pdf;

class ProductController extends Controller
{
    private function normalizeImageName(?string $gambar): string
    {
        $raw = trim((string) ($gambar ?? ''));
        $raw = ltrim($raw, '/');

        if (str_starts_with($raw, 'images/products/')) {
            $raw = substr($raw, strlen('images/products/'));
        } elseif (str_starts_with($raw, 'products/')) {
            $raw = substr($raw, strlen('products/'));
        } elseif (str_starts_with($raw, 'images/')) {
            $raw = substr($raw, strlen('images/'));
        }

        return $raw;
    }

    public function index()
    {
        $products = Product::latest()->get();

        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        return view('admin.products.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_produk' => 'required|string|max:255',
            'kategori'    => 'required|string|max:100',
            'ukuran'      => 'nullable|string|max:100',
            'bahan'       => 'nullable|string|max:150',
            'harga'       => 'required|numeric|min:0',
            'stok'        => 'required|integer|min:0',
            'gambar'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        if ($request->hasFile('gambar')) {
            $dir = public_path('images/products');
            if (!File::exists($dir)) {
                File::makeDirectory($dir, 0755, true);
            }

            $file = $request->file('gambar');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $validated['gambar'] = $filename;
        }

        Product::create($validated);

        return redirect()->route('admin.products.index')
            ->with('success', 'Data produk berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);

        return view('admin.products.edit', compact('product'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'nama_produk' => 'required|string|max:255',
            'kategori'    => 'required|string|max:100',
            'ukuran'      => 'nullable|string|max:100',
            'bahan'       => 'nullable|string|max:150',
            'harga'       => 'required|numeric|min:0',
            'stok'        => 'required|integer|min:0',
            'gambar'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        if ($request->hasFile('gambar')) {
            $dir = public_path('images/products');
            if (!File::exists($dir)) {
                File::makeDirectory($dir, 0755, true);
            }

            $oldName = $this->normalizeImageName($product->gambar);
            if ($oldName !== '' && File::exists($dir . '/' . $oldName)) {
                File::delete($dir . '/' . $oldName);
            }

            $file = $request->file('gambar');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $validated['gambar'] = $filename;
        }

        $product->update($validated);

        return redirect()->route('admin.products.index')
            ->with('success', 'Data produk berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        $imgName = $this->normalizeImageName($product->gambar);
        $imgPath = public_path('images/products/' . $imgName);
        if ($imgName !== '' && File::exists($imgPath)) {
            File::delete($imgPath);
        }

        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Data produk berhasil dihapus.');
    }

    public function exportPdf()
    {
        $products = Product::orderBy('id', 'asc')->get();

        $pdf = Pdf::loadView('admin.products.pdf', compact('products'))
            ->setPaper('a4', 'portrait')
            ->setOption([
                'chroot' => public_path(),
                'isRemoteEnabled' => false,
            ]);

        return $pdf->download('laporan-produk-wipack.pdf');
    }
}