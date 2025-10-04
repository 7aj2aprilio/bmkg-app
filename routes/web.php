<?php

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
use App\Http\Controllers\GoldController;
use App\Http\Controllers\QuakeController;

Route::get('/', fn() => redirect('/gempa'));
Route::get('/gempa', [QuakeController::class, 'index'])->name('gempa.index');


// Route::get('/', fn() => redirect('/emas'));
// Route::get('/emas', [GoldController::class, 'index'])->name('emas.index');

// // endpoint JSON internal (kalau mau dipakai ajax/chart terpisah)
// Route::get('/api/emas/today', [GoldController::class, 'today'])->name('emas.today');

