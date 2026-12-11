<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        if ($request->has('category') && $request->input('category') != '') {
            $category = $request->input('category');

            $products = Product::where('kategori', 'like', '%' . $category . '%')
                ->paginate(3)
                ->withQueryString();
            $currentCategory = $category;
        } else {
            $products = Product::paginate(3);
            $currentCategory = 'Semua Produk';
        }

        return view('page.products', compact('products', 'currentCategory'));
    }

    public function show($id)
    {
        $product = Product::findOrFail($id);

        return view('page.product-detail', compact('product'));
    }

    public function adminIndex()
    {
        $products = Product::latest()->paginate(10);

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
            'harga'       => 'required|numeric|min:0',
            'stok'        => 'required|integer|min:0',
            'deskripsi'   => 'nullable|string',
            'gambar'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:500',
        ]);

        if ($request->hasFile('gambar')) {
            $dir = public_path('images/products');
            if (!File::exists($dir)) {
                File::makeDirectory($dir, 0755, true);
            }

            $file = $request->file('gambar');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $validated['gambar'] = 'images/products/' . $filename;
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
            'harga'       => 'required|numeric|min:0',
            'stok'        => 'required|integer|min:0',
            'deskripsi'   => 'nullable|string',
            'gambar'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:500',
        ]);

        if ($request->hasFile('gambar')) {
            if ($product->gambar && File::exists(public_path($product->gambar))) {
                File::delete(public_path($product->gambar));
            }

            $dir = public_path('images/products');
            if (!File::exists($dir)) {
                File::makeDirectory($dir, 0755, true);
            }

            $file = $request->file('gambar');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $validated['gambar'] = 'images/products/' . $filename;
        }

        $product->update($validated);

        return redirect()->route('admin.products.index')
            ->with('success', 'Data produk berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        if ($product->gambar && File::exists(public_path($product->gambar))) {
            File::delete(public_path($product->gambar));
        }

        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Data produk berhasil dihapus.');
    }

    public function exportPdf()
    {
        $products = Product::orderBy('id', 'asc')->get();

        if (class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.products.pdf', compact('products'));
            return $pdf->download('laporan-produk-wipack.pdf');
        }

        return view('admin.products.pdf', compact('products'));
    }
}