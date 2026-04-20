<?php

use App\Http\Controllers\cartController;
use App\Http\Controllers\ProductController;
use App\Models\Product;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;
use RalphJSmit\Laravel\SEO\Support\SEOData;
use Saeedvir\ShoppingCart\Facades\Cart;

Route::get('/', function () {
    // $products = Cache::remember('home', 120, function () {
    //     return Product::latest()->get();
    // });
    $products = Product::latest()->get();

    return view('index', ['products' => $products]);
})->name('index');


//cart
Route::get('/cart', [cartController::class, 'index'])->name('cart');
Route::post('/cart', [cartController::class, 'addToCart'])->name('addToCart');
Route::delete('/cart', function(){
    Cart::clear();
    return back();
})->name('clear');

//show product
Route::get('/product-show{id}',function( $id){
    $product = Product::findOrFail($id);

    return view('product-show', ['product'=> $product]);
})->name('show');

//upload
Route::view('/product-upload', 'product-upload')->name('product-upload');
Route::post('/product-upload', [ProductController::class, 'upload'])->name('upload');
