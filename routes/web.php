<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TemplateController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PageController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ─── Landing Page ─────────────────────────────────────────────────────────────
Route::get('/', [LandingController::class, 'index'])->name('home');

// ─── Auth Routes ─────────────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/register',  [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ─── Protected Routes ────────────────────────────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Order (harus login)
    Route::get('/order',  [OrderController::class, 'create'])->name('order.create');
    Route::post('/order', [OrderController::class, 'store'])->name('order.store');
});

// ─── Templates (public) ──────────────────────────────────────────────────────
Route::get('/templates',        [TemplateController::class, 'index'])->name('templates.index');
Route::get('/templates/{slug}', [TemplateController::class, 'preview'])->name('template.preview');

// ─── Static Pages ────────────────────────────────────────────────────────────
Route::get('/tentang-kami',       [PageController::class, 'about'])->name('about');
Route::get('/blog',               [PageController::class, 'blog'])->name('blog.index');
Route::get('/portofolio',         [PageController::class, 'portfolio'])->name('portfolio');
Route::get('/karir',              [PageController::class, 'career'])->name('career');
Route::get('/reseller',           [PageController::class, 'reseller'])->name('reseller');
Route::get('/kontak',             [PageController::class, 'contact'])->name('contact');
Route::get('/faq',                [PageController::class, 'faq'])->name('faq');
Route::get('/kebijakan-privasi',  [PageController::class, 'privacy'])->name('privacy');
Route::get('/syarat-ketentuan',   [PageController::class, 'terms'])->name('terms');
Route::get('/kebijakan-refund',   [PageController::class, 'refund'])->name('refund');