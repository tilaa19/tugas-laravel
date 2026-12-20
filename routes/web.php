<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Guest routes (Login)
Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->name('login.post');
});

// Authenticated routes
Route::middleware('auth')->group(function () {
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', function () {
        return view('products.index');
    })->name('dashboard');

    Route::resource('products', ProductController::class);
    Route::get('api/products', [ProductController::class, 'apiData'])->name('products.api');

    Route::resource('members', MemberController::class);
    Route::get('api/members', [MemberController::class, 'apiData'])->name('members.api');

    Route::resource('categories', CategoryController::class);
    Route::get('api/categories', [CategoryController::class, 'apiData'])->name('categories.api');

    Route::resource('users', UserController::class);
    Route::get('api/users', [UserController::class, 'apiData'])->name('users.api');

    Route::resource('transactions', TransactionController::class)->except(['edit', 'update']);
    Route::get('api/transactions', [TransactionController::class, 'apiData'])->name('transactions.api');

    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('api/reports', [ReportController::class, 'apiData'])->name('reports.api');
});
