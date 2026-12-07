<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\UserController;

Route::get('/', [HomeController::class,'index'])->name('home');
Route::get('/courses', [HomeController::class,'courses'])->name('courses');
Route::get('/about', [HomeController::class,'about'])->name('about');

Route::middleware('guest')->group(function () {
    Route::get('/register',[UserController::class,'showRegister'])->name('register');
    Route::post('/register',[UserController::class,'register']);
    Route::get('/login', [UserController::class,'showLogin'])->name('login');
    Route::post('/login', [UserController::class,'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout',[UserController::class,'logout'])->name('logout');
    Route::get('/dashboard',[DashboardController::class,'index'])->name('dashboard');
    Route::get('/application',[ApplicationController::class,'create'])->name('application.create');
    Route::post('/application',[ApplicationController::class,'store'])->name('application.store');
    Route::post('/review',[ReviewController::class, 'store'])->name('review.store');

    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/',[AdminController::class,'index'])->name('index');
        Route::patch('/application/{application}', [AdminController::class,'update'])->name('application.update');
    });
});