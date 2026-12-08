<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\User\AnimeLogController;
use App\Http\Controllers\User\ComicLogController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (Auth::check()) {
        return Auth::user()->isAdmin()
            ? redirect()->route('admin.dashboard')
            : redirect()->route('my-animes.index');
    }

    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::post('/demo-login/{role}', [AuthController::class, 'demoLogin'])->name('demo.login');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

Route::middleware('auth')->group(function () {
    Route::get('/my-animes', [AnimeLogController::class, 'index'])->name('my-animes.index');
    Route::get('/my-animes/api-search', [AnimeLogController::class, 'searchApi'])->name('my-animes.api-search');
    Route::post('/my-animes/import', [AnimeLogController::class, 'import'])->name('my-animes.import');
    Route::post('/my-animes/manual', [AnimeLogController::class, 'storeManual'])->name('my-animes.manual');
    Route::post('/my-animes', [AnimeLogController::class, 'store'])->name('my-animes.store');
    Route::put('/my-animes/{animeLog}', [AnimeLogController::class, 'update'])->name('my-animes.update');
    Route::patch('/my-animes/{animeLog}/increment', [AnimeLogController::class, 'increment'])->name('my-animes.increment');
    Route::delete('/my-animes/{animeLog}', [AnimeLogController::class, 'destroy'])->name('my-animes.destroy');

    Route::get('/my-comics', [ComicLogController::class, 'index'])->name('my-comics.index');
    Route::get('/my-comics/api-search', [ComicLogController::class, 'searchApi'])->name('my-comics.api-search');
    Route::post('/my-comics/import', [ComicLogController::class, 'import'])->name('my-comics.import');
    Route::post('/my-comics/manual', [ComicLogController::class, 'storeManual'])->name('my-comics.manual');
    Route::post('/my-comics', [ComicLogController::class, 'store'])->name('my-comics.store');
    Route::put('/my-comics/{comicLog}', [ComicLogController::class, 'update'])->name('my-comics.update');
    Route::patch('/my-comics/{comicLog}/increment', [ComicLogController::class, 'increment'])->name('my-comics.increment');
    Route::delete('/my-comics/{comicLog}', [ComicLogController::class, 'destroy'])->name('my-comics.destroy');
});
