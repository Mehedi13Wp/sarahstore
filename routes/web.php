<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Product;

/*
|--------------------------------------------------------------------------
| Public Pages
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    // Landing এ DB থেকে product show করাবো
    $products = Product::orderBy('display_order')->get();
    return view('landing', compact('products'));
})->name('home');

Route::get('/about', fn() => view('about'))->name('about');
Route::get('/privacy', fn() => view('privacy'))->name('privacy');
Route::get('/contact', fn() => view('contact'))->name('contact');

/*
|--------------------------------------------------------------------------
| Track Amazon Click (PUBLIC)
|--------------------------------------------------------------------------
| landing page এ button এই route এ যাবে
*/
Route::get('/go/{product}', function (Product $product, Request $request) {

    DB::table('amazon_clicks')->insert([
        'product_id' => $product->id,
        'ip'         => $request->ip(),
        'click_date' => now()->toDateString(),
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    // affiliate link open
    return redirect()->away($product->amazon_url);

})->name('go');

/*
|--------------------------------------------------------------------------
| Dashboard (Admin)
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {

    $today = now()->toDateString();

    $todayVisitors = DB::table('visitors')->where('visit_date', $today)->count();
    $totalVisitors = DB::table('visitors')->count();

    $todayClicks   = DB::table('amazon_clicks')->where('click_date', $today)->count();

    $topCountry    = '—'; // next step (geo) later

    return view('dashboard', compact('todayVisitors','totalVisitors','todayClicks','topCountry'));

})->middleware('auth')->name('dashboard');

/*
|--------------------------------------------------------------------------
| Admin Products
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::get('/admin/products/create', fn() => view('admin.product-create'))
        ->name('admin.products.create');

    Route::get('/admin/products', function () {
        $products = Product::orderBy('display_order')->get();
        return view('admin.product-list', compact('products'));
    })->name('admin.products.index');

    Route::post('/admin/products', function (Request $request) {

        $data = $request->validate([
            'title'         => 'required|string|max:255',
            'amazon_url'    => 'required|url',
            'image_url'     => 'required|url',
            'summary'       => 'nullable|string|max:500',
            'feature_1'     => 'nullable|string|max:255',
            'feature_2'     => 'nullable|string|max:255',
            'feature_3'     => 'nullable|string|max:255',
            'badge'         => 'nullable|string|max:50',
            'display_order' => 'required|integer|min:1|max:999',
        ]);

        Product::create($data);

        return redirect()->route('admin.products.index')->with('success', 'Product added successfully �
');

    })->name('admin.products.store');

    Route::get('/admin/products/{product}/edit', function (Product $product) {
        return view('admin.edit', compact('product'));
    })->name('admin.products.edit');

    Route::put('/admin/products/{product}', function (Request $request, Product $product) {

        $data = $request->validate([
            'title'         => 'required|string|max:255',
            'amazon_url'    => 'required|url',
            'image_url'     => 'required|url',
            'summary'       => 'nullable|string|max:500',
            'feature_1'     => 'nullable|string|max:255',
            'feature_2'     => 'nullable|string|max:255',
            'feature_3'     => 'nullable|string|max:255',
            'badge'         => 'nullable|string|max:50',
            'display_order' => 'required|integer|min:1|max:999',
        ]);

        $product->update($data);

        return redirect()->route('admin.products.index')->with('success', 'Product updated successfully �
');

    })->name('admin.products.update');

    Route::delete('/admin/products/{product}', function (Product $product) {
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'Product deleted successfully 🗑️');
    })->name('admin.products.destroy');

});

require __DIR__.'/auth.php';

/*
|--------------------------------------------------------------------------
| Admin SEO (Placeholders)
|--------------------------------------------------------------------------
| Later we will make dynamic settings from DB.
*/
Route::middleware(['auth'])->prefix('admin')->group(function () {

    // Global SEO (site-wide)
    Route::get('/seo', function () {
        return view('admin.seo.global');
    })->name('admin.seo.global');

    // Product SEO (product page templates)
    Route::get('/seo-products', function () {
        return view('admin.seo.products');
    })->name('admin.seo.products');

});

/*
|--------------------------------------------------------------------------
| Admin SEO Routes
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\Admin\SeoController;

Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::get('/seo', [SeoController::class, 'global'])->name('admin.seo.global');
    Route::post('/seo', [SeoController::class, 'globalSave'])->name('admin.seo.global.save');

    Route::get('/seo-products', [SeoController::class, 'products'])->name('admin.seo.products');
    Route::post('/seo-products', [SeoController::class, 'productsSave'])->name('admin.seo.products.save');
});
