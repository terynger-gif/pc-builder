<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BuildController;
use App\Http\Controllers\ThemeController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');

// sestava (i bez prihlaseni)
Route::get('/sestava', [BuildController::class, 'index'])->name('builds.index');
Route::get('/sestava/nova', [BuildController::class, 'create'])->name('builds.create');
Route::get('/sestava/vyber/{id}', [BuildController::class, 'choose'])->name('builds.choose');
Route::post('/sestava/pridat', [BuildController::class, 'add'])->name('builds.add');

Route::post('/rezim', [ThemeController::class, 'toggle'])->name('theme');

// jen neprihlaseni
Route::middleware('guest')->group(function () {
    Route::get('/prihlaseni', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/prihlaseni', [AuthController::class, 'login']);
    Route::get('/registrace', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/registrace', [AuthController::class, 'register']);
});

// jen prihlaseni
Route::middleware('auth')->group(function () {
    Route::post('/sestava/ulozit', [BuildController::class, 'store'])->name('builds.store');
    Route::get('/moje-sestavy', [BuildController::class, 'mine'])->name('builds.mine');
    Route::get('/moje-sestavy/{id}/otevrit', [BuildController::class, 'open'])->name('builds.open');
    Route::delete('/moje-sestavy/{id}', [BuildController::class, 'destroy'])->name('builds.destroy');
    Route::post('/odhlaseni', [AuthController::class, 'logout'])->name('logout');
});
