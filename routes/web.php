<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\User\UserDashboardController;
use App\Http\Controllers\UserPekerjaanController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

// USER
Route::middleware(['auth', 'role:user'])->group(function () {

    Route::get('/dashboard', [UserDashboardController::class, 'index'])
        ->name('dashboard');

    Route::resource('pekerjaan', UserPekerjaanController::class)
        ->except(['show']);
});


// ADMIN
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {

        // Dashboard admin
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        // List semua user
        Route::get('/user', [AdminUserController::class, 'index'])
            ->name('users.index');

        // Lihat pekerjaan per user
        Route::get('/users/{user}/pekerjaan', [AdminUserController::class, 'showPekerjaan'])
            ->name('users.pekerjaan');

        // Kalau masih mau manage user
        Route::resource('user', UserController::class);
    });

require __DIR__ . '/auth.php';
