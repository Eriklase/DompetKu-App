<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::post('/admin', [App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard.index');
Route::get('/admin', [App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard.index');
Route::get('/login', [App\Http\Controllers\DashboardController::class, 'login'])->name('login.index');
Route::post('/login', [App\Http\Controllers\DashboardController::class, 'login'])->name('login.index');
Route::get('/register', [App\Http\Controllers\DashboardController::class, 'register'])->name('register.index');
Route::post('/register', [App\Http\Controllers\DashboardController::class, 'register'])->name('register.index');
Route::match(['get', 'post'], '/logout', [App\Http\Controllers\DashboardController::class, 'logout'])->name('logout.index');