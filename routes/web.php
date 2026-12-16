<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('login', [AuthController::class, 'login'])->name('loginMatch');
Route::get('dashboard', [AuthController::class, 'dashboardPage'])->name('dashboard');
Route::post('logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('tasks', [TaskController::class, 'index'])->name('tasks.index');
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::resource('tasks', TaskController::class)->only([
        'create',
        'store',
        'edit',
        'update',
    ]);
});

