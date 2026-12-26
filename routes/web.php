<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminExpenseController;

Route::get('/', function () {
    return redirect()->route('expenses.index');
});
// Guests only (login panna avanga ku theriyaadhu)
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Login panninavanga mattum
Route::middleware('auth')->group(function () {
    Route::get('/admin/expenses', [AdminExpenseController::class, 'index'])->name('admin.expenses');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::resource('tasks', TaskController::class)->except(['show', 'create']);
    Route::resource('products', ProductController::class)->except(['show']);
    Route::resource('expenses', ExpenseController::class)->except(['show']);


});