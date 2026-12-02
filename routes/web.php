<?php

use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\GameController as AdminGameController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\HomeController;
use App\Http\Middleware\AdminOnly;
use Illuminate\Support\Facades\Route;

// --- RUTE PUBLIK ---
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/katalog', [GameController::class, 'index'])->name('catalog');
Route::get('/gim/{game}', [GameController::class, 'show'])->name('games.show');

// Halaman perantara sebelum ke itch.io
Route::get('/gim/{game}/play', [GameController::class, 'play'])->name('games.play');

// --- RUTE AUTH ---
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// --- PENGALIHAN URL LAMA (supaya tidak 404) ---
Route::redirect('/admin/games', '/admin/gim');
Route::redirect('/admin/category', '/admin/kategori');
Route::redirect('/admin/categories', '/admin/kategori');
Route::redirect('/admin/report', '/admin/pelaporan');

// --- RUTE ADMIN ---
Route::prefix('admin')->name('admin.')->middleware(['auth', AdminOnly::class])->group(function () {
    Route::redirect('/', '/admin/pelaporan');

    Route::resource('gim', AdminGameController::class)
        ->parameters(['gim' => 'game'])
        ->except('show')
        ->names('games');

    Route::resource('kategori', AdminCategoryController::class)
        ->parameters(['kategori' => 'category'])
        ->except('show')
        ->names('categories');

    Route::get('pelaporan', ReportController::class)->name('report');
});