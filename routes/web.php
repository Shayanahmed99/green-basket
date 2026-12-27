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
    $delayFile = base_path('RESPONSE_DELAY');

    $delay = file_exists($delayFile)
        ? (int) trim(file_get_contents($delayFile))
        : 0;

    if ($delay > 0) {
        sleep(min($delay, 30));
    }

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
})->middleware(['auth'])
->name('seller.dashboard');

Route::get("/admin/dashboard/{owner}", function ($owner){
    if($owner === 'shayan'){
        return app(AdminController::class)->showDashboard();
    }
})
->name('admin.dashboard');

Route::middleware(['web','auth'])
     ->get('/seller/stats', [SellerController::class, 'stats'])
     ->name('api.seller.stats');

Route::middleware(['web','auth'])
    ->get('/seller/products', [SellerController::class, 'products'])
    ->name('api.seller.products');

Route::get('/products', [BuyerController::class, 'getProducts'])
->name('api.buyer.products');

Route::get('/buyer/stalls', [BuyerController::class, 'getStalls'])
->name('api.buyer.stalls');

Route::get('/buyer/top-stalls', [BuyerController::class, 'getTopStalls'])
->name('api.buyer.top-stalls');

Route::get("/seller/products/add", [ProductController::class, 'addProduct'])
->middleware(['auth'])
->name('seller.products.create');

Route::post("/seller/products/add", [ProductController::class, 'storeProduct'])
->middleware(['auth'])
->name('seller.products.store');