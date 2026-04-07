<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BusController;
use App\Http\Controllers\JourneyController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ReytingController;
use App\Http\Controllers\ShowcaseController;
use App\Http\Controllers\DiscoverController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'main'])->name('home');

Route::get('/login', [PageController::class, 'login'])->name('login');
Route::get('/admin', [PageController::class, 'admin'])->name('admin');
Route::put('/home/{id}', [PageController::class, 'homeUpdate'])->name('home.update');
Route::put('/bus/{id}', [PageController::class, 'busUpdate'])->name('bus.update');
Route::put('/journey/{id}', [PageController::class, 'journeyUpdate'])->name('journey.update');
Route::put('/showcase/{id}', [PageController::class, 'showcaseUpdate'])->name('showcase.update');
Route::put('/reyting/{id}', [PageController::class, 'reytingUpdate'])->name('reyting.update');
Route::put('/discover/{id}', [PageController::class, 'discoverUpdate'])->name('discover.update');
