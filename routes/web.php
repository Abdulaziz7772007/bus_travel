<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'main'])->name('home');

Route::get('/login', [PageController::class, 'login'])->name('login');
Route::get('/admin', [PageController::class, 'admin'])->name('admin');
