<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\ContentPageController;
use App\Http\Controllers\Api\V1\NavigationController;
use App\Http\Controllers\Api\V1\PublicAppController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| All public endpoints are strictly versioned. The global "api" prefix is
| applied in bootstrap/app.php (apiPrefix: 'api'), so the block below resolves
| to "/api/v1/...". A future "v2" group can be added alongside this one
| without touching any v1 consumer.
|
| NOTE: Laravel 11+ removed implicit controller namespacing on route groups,
| so controllers are referenced by their fully-qualified class — the modern
| equivalent of the legacy ->namespace('Api\V1') grouping.
|
*/

Route::prefix('v1')
    ->name('api.v1.')
    ->group(function () {
        Route::get('apps', [PublicAppController::class, 'index'])->name('apps.index');
        Route::get('apps/{slug}', [PublicAppController::class, 'show'])->name('apps.show');
        Route::get('settings', [PublicAppController::class, 'getSettings'])->name('settings');

        Route::middleware(['optional.sanctum', 'resolve.locale', 'resolve.geo'])->group(function () {
            Route::get('navigation/sidebar', [NavigationController::class, 'sidebar'])
                ->name('navigation.sidebar');

            Route::get('content/page/{route_key}', [ContentPageController::class, 'show'])
                ->name('content.page.show')
                ->where('route_key', '[a-z0-9_]+');
        });

        // --- Authentication (token-based, Sanctum) ---
        Route::prefix('auth')->name('auth.')->group(function () {
            // Public: exchange credentials for a bearer token.
            Route::post('login', [AuthController::class, 'login'])->name('login');

            // Protected: require a valid bearer token.
            Route::middleware('auth:sanctum')->group(function () {
                Route::get('me', [AuthController::class, 'me'])->name('me');
                Route::post('logout', [AuthController::class, 'logout'])->name('logout');
            });
        });
    });

/*
| When v2 is needed, drop a parallel group here, e.g.:
|
| Route::prefix('v2')->name('api.v2.')->group(function () {
|     Route::get('apps', [\App\Http\Controllers\Api\V2\PublicAppController::class, 'index']);
| });
*/
