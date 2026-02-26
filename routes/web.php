<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\MerchantAuthController;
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

Route::get('/merchant/regis', [MerchantAuthController::class, 'showRegister'])->name('merchant.regis');
Route::post('/merchant/regis', [MerchantAuthController::class, 'register'])->name('merchant.register');

Route::get('/merchant/dashboard', [MerchantController::class, 'dashboard'])->name('merchant.dashboard');

Route::get('/merchant/profile', [MerchantController::class, 'profile'])->name('merchant.profile');
Route::post('/profile', [MerchantController::class, 'updateProfile'])->name('merchant.profile.update');

Route::get('/merchant/menu', [MerchantController::class, 'menu'])->name('merchant.menu');
Route::post('/merchant/menu', action: [MerchantController::class,'createMenu'])->name('merchant.menu.store');
Route::delete('/merchant/menu/{menu}', [MerchantController::class,'deleteMenu'])->name('merchant.menu.delete');
Route::put('/merchant/menu/{menu}',[MerchantController::class,'updateMenu'])->name('merchant.menu.update');