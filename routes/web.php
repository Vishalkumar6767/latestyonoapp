<?php

use App\Http\Controllers\Admin\AdminAppController;
use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', fn () => redirect()->route('admin.login'));

/*
|--------------------------------------------------------------------------
| Admin Panel
|--------------------------------------------------------------------------
| Guest auth routes + an authenticated /admin resource group for the
| dashboard and full-page app-listing CRUD.
*/

Route::prefix('admin')->name('admin.')->group(function () {

    // --- Guest (unauthenticated) ---
    Route::middleware('guest')->group(function () {
        Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
        Route::post('login', [LoginController::class, 'login'])->name('login.attempt');
    });

    // --- Authenticated ---
    Route::middleware('auth')->group(function () {
        Route::post('logout', [LoginController::class, 'logout'])->name('logout');

        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // App-listing CRUD. {app} is the numeric primary key (admin context),
        // not the public slug, so write operations stay unambiguous.
        Route::resource('apps', AdminAppController::class)
            ->parameters(['apps' => 'id'])
            ->except(['show']);
    });
});
