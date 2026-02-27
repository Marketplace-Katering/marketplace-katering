<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\MerchantAuthController;
use App\Http\Controllers\Auth\CustomerAuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\MerchantController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');


Route::get('/merchant/regis', [MerchantAuthController::class, 'showRegister'])->name('merchant.regis');
Route::post('/merchant/regis', [MerchantAuthController::class, 'register'])->name('merchant.register');

Route::get('/customer/regis', [CustomerAuthController::class, 'showRegister'])->name('customer.regis');
Route::post('/customer/regis', [CustomerAuthController::class, 'register'])->name('customer.register');

Route::middleware(['auth', 'role:merchant'])->group(function () {
    Route::get('/merchant/dashboard', [MerchantController::class, 'dashboard'])->name('merchant.dashboard');

    Route::get('/merchant/profile', [MerchantController::class, 'profile'])->name('merchant.profile');
    Route::post('/profile', [MerchantController::class, 'updateProfile'])->name('merchant.profile.update');

    Route::get('/merchant/menu', [MerchantController::class, 'menu'])->name('merchant.menu');
    Route::post('/merchant/menu', action: [MerchantController::class, 'createMenu'])->name('merchant.menu.store');
    Route::delete('/merchant/menu/{menu}', [MerchantController::class, 'deleteMenu'])->name('merchant.menu.delete');
    Route::put('/merchant/menu/{menu}', [MerchantController::class, 'updateMenu'])->name('merchant.menu.update');

    Route::get('/merchant/orders', [MerchantController::class, 'showOrders'])->name('merchant.orders');
    Route::patch('/merchant/orders/{id}/status', [MerchantController::class, 'updateStatus'])->name('merchant.orders.updateStatus');
});

Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::get('/customer/dashboard', [CustomerController::class, 'dashboard'])->name('customer.dashboard');
    Route::get('/customer/menu', [CustomerController::class, 'showAllMenu'])->name('customer.menu');
    Route::get('/customer/menu/{id}', [CustomerController::class, 'showDetailMenu'])->name('customer.menu.detail');

    Route::post('/customer/order', [CustomerController::class, 'orderMenu'])->name('order.store');
    Route::get('/customer/orders', [CustomerController::class, 'showOrders'])->name('customer.orders');
});

Route::get('/orders/{id}/invoice', [CustomerController::class, 'invoice'])->name('orders.invoice');
