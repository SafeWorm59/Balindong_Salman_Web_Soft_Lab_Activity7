
<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\BookManagementController;
use App\Http\Controllers\Admin\CategoryManagementController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Admin\OrderManagementController;
use App\Http\Controllers\Auth\TwoFactorController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;


//Protect routes
Route::middleware(['auth', 'verified'])->group(function () {
    Route::post('/orders', [OrderController::class, 'store']);
    Route::post('/books/{book}/reviews', [ReviewController::class, 'store']);
});

// Public routes
Route::middleware(['auth', '2fa'])->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
});

// Book browsing (public)
Route::get('/books', [BookController::class, 'index'])->name('books.index');
Route::get('/books/{book}', [BookController::class, 'show'])->name('books.show');

// Category browsing (public)
Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
Route::get('/categories/{category}', [CategoryController::class, 'show'])->name('categories.show');

// Authenticated routes - require 2FA verification
Route::middleware(['auth', '2fa'])->group(function () {

    // Profile routes (from Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Review routes
    Route::post('/books/{book}/reviews', [ReviewController::class, 'store'])->name('reviews.store');
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');

    // Cart routes
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/{book}', [CartController::class, 'add'])->name('cart.add');
    Route::delete('/cart/{book}', [CartController::class, 'remove'])->name('cart.remove');
    Route::patch('/cart/{book}', [CartController::class, 'update'])->name('cart.update');
    Route::get('/checkout', [CartController::class, 'checkout'])->name('cart.checkout');
    Route::post('/checkout', [CartController::class, 'processCheckout'])->name('cart.process');

    // Order routes
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

});

// 2FA Routes - accessible before 2FA verification (no auth middleware)
Route::get('/2fa', [TwoFactorController::class, 'showForm'])->name('2fa.form');
Route::post('/2fa', [TwoFactorController::class, 'verify'])->name('2fa.verify');
Route::post('/2fa/resend', [TwoFactorController::class, 'resend'])->name('2fa.resend');
Route::post('/2fa/enable', [TwoFactorController::class, 'enable'])->name('2fa.enable');
Route::get('/2fa/verify-enable', [TwoFactorController::class, 'showVerifyEnableForm'])->name('2fa.verify.enable');
Route::post('/2fa/enable/complete', [TwoFactorController::class, 'completeEnable'])->name('2fa.enable.complete');
Route::post('/2fa/disable', [TwoFactorController::class, 'disable'])->name('2fa.disable');

// Admin-only routes
Route::middleware(['auth', 'admin', '2fa'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/imports', [\App\Http\Controllers\Admin\ImportController::class, 'index'])->name('imports.index');
    Route::get('/imports/books-template', [\App\Http\Controllers\Admin\ImportController::class, 'bookTemplate'])->name('imports.books.template');
    Route::post('/imports/books', [\App\Http\Controllers\Admin\ImportController::class, 'booksImport'])->name('imports.books');
    Route::get('/imports/{log}/progress', [\App\Http\Controllers\Admin\ImportController::class, 'importProgress'])->name('imports.progress');
Route::get('/imports/{log}/errors', [\App\Http\Controllers\Admin\ImportController::class, 'importErrors'])->name('imports.errors');
    Route::resource('audits', \App\Http\Controllers\Admin\AuditController::class)->only(['index', 'show']);
    // Admin dashboard
Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/backups', [\App\Http\Controllers\Admin\BackupController::class, 'index'])->name('backups.index');
    Route::post('/backups', [\App\Http\Controllers\Admin\BackupController::class, 'store'])->name('backups.store');

    // Book management
    Route::get('/books', [BookManagementController::class, 'index'])->name('books.index');
    Route::get('/books/create', [BookManagementController::class, 'create'])->name('books.create');
    Route::post('/books', [BookController::class, 'store'])->name('books.store');
    Route::get('/books/{book}/edit', [BookManagementController::class, 'edit'])->name('books.edit');
    Route::put('/books/{book}', [BookController::class, 'update'])->name('books.update');
    Route::delete('/books/{book}', [BookController::class, 'destroy'])->name('books.destroy');

    // Category management
    Route::get('/categories', [CategoryManagementController::class, 'index'])->name('categories.index');
    Route::get('/categories/create', [CategoryManagementController::class, 'create'])->name('categories.create');
    Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
    Route::get('/categories/{category}/edit', [CategoryManagementController::class, 'edit'])->name('categories.edit');
    Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

    // User management
    Route::get('/users', [UserManagementController::class, 'index'])->name('users.index');

    // Order management
    Route::get('/orders', [OrderManagementController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderManagementController::class, 'show'])->name('orders.show');
    Route::put('/orders/{order}', [OrderManagementController::class, 'update'])->name('orders.update');
});

require __DIR__.'/auth.php';

