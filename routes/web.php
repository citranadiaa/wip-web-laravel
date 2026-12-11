<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\Admin\AboutController;
use App\Models\Product;
use App\Models\About;
use App\Models\User;
use Illuminate\Support\Facades\Route;

// Halaman utama
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Halaman produk
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');

// Halaman about
Route::get('/about', function () {
    $about = About::oldest()->first();
    $extraAbouts = $about
        ? About::where('id', '!=', $about->id)->oldest()->get()
        : collect();

    return view('page.about', compact('about', 'extraAbouts'));
})->name('about');

Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout')->middleware('admin.auth');

Route::prefix('admin')->middleware('admin.auth')->group(function () {
    Route::get('/', function () {
        $totalProducts = Product::count();
        $totalAdmins = User::count();

        return view('admin.dashboard', compact('totalProducts', 'totalAdmins'));
    })->name('admin.dashboard');

    // CRUD Produk
    Route::get('/products', [AdminProductController::class, 'index'])->name('admin.products.index');
    Route::get('/products/create', [AdminProductController::class, 'create'])->name('admin.products.create');
    Route::post('/products', [AdminProductController::class, 'store'])->name('admin.products.store');
    Route::get('/products/{id}/edit', [AdminProductController::class, 'edit'])->name('admin.products.edit');
    Route::put('/products/{id}', [AdminProductController::class, 'update'])->name('admin.products.update');
    Route::delete('/products/{id}', [AdminProductController::class, 'destroy'])->name('admin.products.destroy');
    Route::get('/products/report/pdf', [AdminProductController::class, 'exportPdf'])->name('admin.products.pdf');

    // CRUD About
    Route::get('/about', [AboutController::class, 'index'])->name('admin.about.index');
    Route::get('/about/create', [AboutController::class, 'create'])->name('admin.about.create');
    Route::post('/about', [AboutController::class, 'store'])->name('admin.about.store');
    Route::get('/about/{about}/edit', [AboutController::class, 'edit'])->name('admin.about.edit');
    Route::put('/about/{about}', [AboutController::class, 'update'])->name('admin.about.update');
    Route::delete('/about/{about}', [AboutController::class, 'destroy'])->name('admin.about.destroy');
});