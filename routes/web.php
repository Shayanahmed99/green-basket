<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\StallController;
use App\Http\Controllers\Api\SellerController;
use App\Http\Controllers\Api\BuyerController;
use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return view('index');
})->name("index");

Route::get("/shop", function(){
    return view("shop");
})->name("shop");

Route::get("/stalls", function(){
    return view("stalls");
})->name("stalls");

Route::get('/login/{role?}', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get("/signup",[UserController::class, 'showSignup'])->name("signup");
Route::post("/signup",[UserController::class, 'signup'])->name("submit");


Route::get('/seller/stall/register', [StallController::class, 'showRegisterForm'])
    ->middleware(['auth'])
    ->name('stall-register');
Route::post('/seller/stall/register', [StallController::class, 'store'])
    ->middleware(['auth'])
    ->name('store-stall');

Route::get("/seller/dashboard", function(){
    return view("seller-dashboard");
})->middleware(['auth','role:seller'])
->name('seller.dashboard');

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'showDashboard'])->name('admin.dashboard');
    Route::get('/admin/stats', [AdminController::class, 'stats']);
    Route::get('/admin/stalls/pending', [AdminController::class, 'pendingStalls']);
    Route::patch('/admin/stalls/{stall}/approve', [AdminController::class, 'approveStall']);
    Route::patch('/admin/stalls/{stall}/reject', [AdminController::class, 'rejectStall']);
    Route::get('/admin/activities', [AdminController::class, 'recentActivities']);
});

Route::middleware(['web','auth','role:seller'])
     ->get('/seller/stats', [SellerController::class, 'stats'])
     ->name('api.seller.stats');

Route::middleware(['web','auth','role:seller'])
    ->get('/seller/products', [SellerController::class, 'products'])
    ->name('api.seller.products');

Route::middleware(['auth','role:seller'])->prefix('seller')->group(function () {
    Route::post('/products', [SellerController::class, 'storeProduct']);
    Route::put('/products/{product}', [SellerController::class, 'updateProduct']);
    Route::delete('/products/{product}', [SellerController::class, 'destroyProduct']);
    Route::get('/orders', [SellerController::class, 'orders']);
    Route::patch('/orders/{order}', [SellerController::class, 'updateOrder']);
});

Route::get('/products', [BuyerController::class, 'getProducts'])
->name('api.buyer.products');

Route::get('/buyer/stalls', [BuyerController::class, 'getStalls'])
->name('api.buyer.stalls');

Route::get('/buyer/top-stalls', [BuyerController::class, 'getTopStalls'])
->name('api.buyer.top-stalls');

Route::middleware(['auth','role:buyer'])->prefix('buyer')->group(function () {
    Route::post('/cart', [BuyerController::class, 'cart']);
    Route::post('/checkout', [BuyerController::class, 'checkout']);
    Route::get('/orders', [BuyerController::class, 'orders']);
    Route::get('/orders/{order}', [BuyerController::class, 'order']);
});

Route::get("/seller/products/add", [ProductController::class, 'addProduct'])
->middleware(['auth','role:seller'])
->name('seller.products.create');

Route::post("/seller/products/add", [ProductController::class, 'storeProduct'])
->middleware(['auth','role:seller'])
->name('seller.products.store');