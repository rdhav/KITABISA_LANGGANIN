<?php

use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PaymentMethodController;
use App\Http\Controllers\SubscriptionController;
use Illuminate\Support\Facades\Route;

// ---------- HALAMAN AWAL ----------
Route::get('/', function () {
    // Yang sudah login langsung ke dashboard
    if (session('user_id')) {
        return redirect('/dashboard');
    }

    return view('welcome');
})->name('welcome');

// ---------- AKUN: MASUK, DAFTAR, KELUAR ----------
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'processLogin'])->name('login.process');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'processRegister'])->name('register.process');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ---------- AKUN: PROFIL ----------
Route::get('/profile/edit', [AuthController::class, 'editProfile'])->name('profile.edit');
Route::put('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');
Route::put('/profile/password', [AuthController::class, 'updatePassword'])->name('profile.password');
Route::delete('/profile', [AuthController::class, 'destroyAccount'])->name('profile.destroy');

// ---------- DASHBOARD DAN ANALITIK ----------
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/analytics', [AnalyticsController::class, 'index']);

// ---------- KATEGORI ----------
Route::get('/categories', [CategoryController::class, 'index']);
Route::post('/categories', [CategoryController::class, 'store']);
Route::get('/categories/{id}/edit', [CategoryController::class, 'edit']);
Route::put('/categories/{id}', [CategoryController::class, 'update']);
Route::delete('/categories/{id}', [CategoryController::class, 'destroy']);

// ---------- METODE PEMBAYARAN ----------
Route::get('/payment-methods', [PaymentMethodController::class, 'index']);
Route::post('/payment-methods', [PaymentMethodController::class, 'store']);
Route::get('/payment-methods/{id}/edit', [PaymentMethodController::class, 'edit']);
Route::put('/payment-methods/{id}', [PaymentMethodController::class, 'update']);
Route::delete('/payment-methods/{id}', [PaymentMethodController::class, 'destroy']);

// ---------- LANGGANAN ----------
Route::get('/subscriptions', [SubscriptionController::class, 'index']);
Route::get('/subscriptions/create', [SubscriptionController::class, 'create']);
Route::post('/subscriptions', [SubscriptionController::class, 'store']);
Route::get('/subscriptions/{id}/edit', [SubscriptionController::class, 'edit']);
Route::put('/subscriptions/{id}', [SubscriptionController::class, 'update']);
Route::delete('/subscriptions/{id}', [SubscriptionController::class, 'destroy']);

// ---------- PEMBAYARAN ----------
Route::get('/payments', [PaymentController::class, 'index']);
Route::get('/payments/create', [PaymentController::class, 'create']);
Route::post('/payments', [PaymentController::class, 'store']);
