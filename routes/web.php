<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\LegalController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'home'])->name('home');
Route::get('/shop', [ShopController::class, 'index'])->name('shop');
Route::get('/product/{id}', [ShopController::class, 'detailsProduct'])->name('product.show');
Route::get('/blog', [BlogController::class, 'index'])->name('blog');
Route::get('/blog/{id}', [BlogController::class, 'detailsBlog'])->name('blog.show');
Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
Route::get('/mentions-legales', [LegalController::class, 'mentionsLegales'])->name('legal.mentions');
Route::get('/politique-confidentialite', [LegalController::class, 'privacy'])->name('legal.privacy');
Route::get('/cgv', [LegalController::class, 'terms'])->name('legal.terms');

Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');