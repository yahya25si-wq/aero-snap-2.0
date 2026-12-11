<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PlanController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\SubscriptionController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PhotoController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\StudioController;
use Illuminate\Support\Facades\Route;

// Halaman Home
Route::get('/', [LandingController::class, 'index'])->name('home');

// Photobooth Studio (guests use the free tier)
Route::get('/photobooth', [StudioController::class, 'index'])->name('photobooth');
Route::get('/studio', [StudioController::class, 'index']);
Route::get('/studio/catalog', [StudioController::class, 'catalog'])->name('studio.catalog');
Route::post('/studio/export', [StudioController::class, 'export'])->middleware('throttle:60,1')->name('studio.export');

Route::middleware('auth')->prefix('studio/photos')->name('studio.photos.')->group(function () {
    Route::get('/', [PhotoController::class, 'index'])->name('index');
    Route::post('/', [PhotoController::class, 'store'])->middleware('throttle:30,1')->name('store');
    Route::get('/{photo}', [PhotoController::class, 'show'])->name('show');
    Route::delete('/{photo}', [PhotoController::class, 'destroy'])->name('destroy');
});

// Static pages
Route::get('/privacy', [PageController::class, 'privacy'])->name('pages.privacy');
Route::get('/terms', [PageController::class, 'terms'])->name('pages.terms');
Route::get('/contact', [PageController::class, 'contact'])->name('pages.contact');

// Menampilkan halaman Login
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

// Memproses Login
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');

// Memproses Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Menampilkan halaman Register
Route::get('/register', function () {
    return view('auth.register');
})->name('register');

// Memproses Register
Route::post('/register', [RegisterController::class, 'register'])->middleware('throttle:10,1');

// =====================================
// ADMIN DASHBOARD
// =====================================

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // Users
        Route::get('/users', [UserController::class, 'index'])
            ->name('users.index');

        // Plans
        Route::get('/plans', [PlanController::class, 'index'])
            ->name('plans.index');

        Route::post('/plans', [PlanController::class, 'store'])
            ->name('plans.store');

        Route::put('/plans/{plan}', [PlanController::class, 'update'])
            ->name('plans.update');

        Route::patch('/plans/{plan}/toggle', [PlanController::class, 'toggle'])
            ->name('plans.toggle');

        // Transactions
        Route::get('/transactions', [TransactionController::class, 'index'])
            ->name('transactions.index');

        Route::patch('/transactions/{transaction}/approve', [TransactionController::class, 'approve'])
            ->name('transactions.approve');

        Route::patch('/transactions/{transaction}/reject', [TransactionController::class, 'reject'])
            ->name('transactions.reject');

        // Subscriptions
        Route::get('/subscriptions', [SubscriptionController::class, 'index'])
            ->name('subscriptions.index');
    });

// =====================================
// PACKAGE & PURCHASE
// =====================================

Route::middleware('auth')->group(function () {

    Route::get('/packages', [PackageController::class, 'index'])
        ->name('packages.index');

    Route::get('/packages/{plan}/checkout', [PackageController::class, 'checkout'])
        ->name('packages.checkout');

    Route::post('/packages/{plan}/checkout', [PackageController::class, 'store'])
        ->name('packages.store');

    // Pembayaran (mode demo) & riwayat
    Route::get('/pembayaran', [PaymentController::class, 'index'])->name('payments.index');
    Route::get('/pembayaran/{transaction}', [PaymentController::class, 'show'])->name('payments.show');
    Route::post('/pembayaran/{transaction}/konfirmasi', [PaymentController::class, 'confirm'])->name('payments.confirm');
    Route::post('/pembayaran/{transaction}/simulasi', [PaymentController::class, 'simulate'])->middleware('throttle:30,1')->name('payments.simulate');

    // Profil
    Route::get('/profil', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profil/password', [ProfileController::class, 'password'])->middleware('throttle:10,1')->name('profile.password');
});
