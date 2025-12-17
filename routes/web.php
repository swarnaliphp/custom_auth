<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;

Route::get('register'              ,[AuthController::class ,'registerForm'])->name('register');
Route::post('register'             ,[AuthController::class ,'register'])->name('post.register');
Route::get('login'                 ,[AuthController::class ,'loginForm'])->name('login');
Route::post('login'                ,[AuthController::class ,'login'])->name('post.login');
Route::get('forgot-password'       ,[AuthController::class ,'forgotPassword'])->name('forgot-password');
Route::post('forgot-password'      ,[AuthController::class ,'sendResetLink'])->name('reset-link');
Route::post('resend-reset-link'    ,[AuthController::class ,'resendResetLink'])->name('resend-link');
Route::get('reset-password/{token}',[AuthController::class ,'resetPasswordForm'])->name('reset-password');
Route::post('reset-password'       ,[AuthController::class ,'resetPassword'])->name('post.reset-password');

Route::middleware(['auth'])->group(function (){
    Route::get('/'       , [AuthController::class, 'index'])->name('index');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/'                    , [ProductController::class, 'index'])->name('dashboard');
    Route::get('/create-product'      , [ProductController::class, 'create'])->name('products.add');
    Route::post('/create-product'     , [ProductController::class, 'store'])->name('products.create');
    Route::get('/edit-product/{id}'   , [ProductController::class, 'edit'])->name('products.edit');
    Route::post('/update-product/{id}', [ProductController::class, 'update'])->name('products.update');
    Route::post('/delete-product/{id}', [ProductController::class, 'destroy'])->name('products.delete');
    Route::get('/profile'             , [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile'           , [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile'          , [ProfileController::class, 'destroy'])->name('profile.destroy');
});