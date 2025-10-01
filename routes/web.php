<?php

use Illuminate\Support\Facades\Route;

//import product controller
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\LoginController;

//REGISTER
Route::get('/register', [RegisterController::class, 'index'])->name('register.index');
Route::post('register/action', [RegisterController::class, 'actionregister'])->name('actionregister');
//route resource for products
Route::resource('/products', ProductController::class);
Route::get('/login',  [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class,'actionlogin'])->name('actionlogin');

Route::get('/logout',  [LoginController::class, 'actionlogout'])->name('logout');

Route::get('/', function () {
    return view('welcome');
    
});

