<?php

use App\Http\Controllers\Frontend\AuthController;
use App\Http\Controllers\Frontend\CatController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\OrderController;
use App\Http\Controllers\Frontend\ServiceController;
use App\Http\Controllers\OrderReportController;
use Illuminate\Support\Facades\Route;
use Livewire\Livewire;

/*
|--------------------------------------------------------------------------
| Livewire Asset Handling
|--------------------------------------------------------------------------
*/

Livewire::setUpdateRoute(function ($handle) {
    return Route::post(config('app.asset_prefix') . '/livewire/update', $handle);
});

Livewire::setScriptRoute(function ($handle) {
    return Route::get(config('app.asset_prefix') . '/livewire/livewire.js', $handle);
});

/*
|--------------------------------------------------------------------------
| Frontend
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])
    ->name('home');

Route::get('/service/{service:slug}', [ServiceController::class, 'show'])
    ->name('service.show');

/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.store');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');
});

/*
|--------------------------------------------------------------------------
| Customer Area
|--------------------------------------------------------------------------
*/

Route::middleware('auth')
    ->prefix('customer')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | Dashboard
        |--------------------------------------------------------------------------
        */

        Route::view('/dashboard', 'frontend.customer.dashboard')
            ->name('customer.dashboard');

        /*
        |--------------------------------------------------------------------------
        | Profile
        |--------------------------------------------------------------------------
        */

        Route::get('/profile', [AuthController::class, 'profile'])
            ->name('customer.profile');

        Route::put('/profile', [AuthController::class, 'updateProfile'])
            ->name('customer.profile.update');

        /*
        |--------------------------------------------------------------------------
        | Kucing
        |--------------------------------------------------------------------------
        */

        Route::get('/cats', [CatController::class, 'index'])
            ->name('customer.cats.index');

        Route::get('/cats/create', [CatController::class, 'create'])
            ->name('customer.cats.create');

        Route::post('/cats', [CatController::class, 'store'])
            ->name('customer.cats.store');

        Route::get('/cats/{cat}/edit', [CatController::class, 'edit'])
            ->name('customer.cats.edit');

        Route::put('/cats/{cat}', [CatController::class, 'update'])
            ->name('customer.cats.update');

        Route::delete('/cats/{cat}', [CatController::class, 'destroy'])
            ->name('customer.cats.destroy');

        /*
        |--------------------------------------------------------------------------
        | Pesanan
        |--------------------------------------------------------------------------
        */

        Route::get('/orders', [OrderController::class, 'index'])
            ->name('customer.orders');

        Route::get('/orders/create', [OrderController::class, 'create'])
            ->name('customer.orders.create');

        Route::post('/orders', [OrderController::class, 'store'])
            ->name('customer.orders.store');

        Route::get('/orders/{order}', [OrderController::class, 'show'])
            ->name('customer.orders.show');

        Route::get('/orders/{order}/payment', [OrderController::class, 'payment'])
            ->name('customer.orders.payment');

        Route::post('/orders/{order}/payment', [OrderController::class, 'storePayment'])
            ->name('customer.orders.payment.store');

        /*
        |--------------------------------------------------------------------------
        | Payment
        |--------------------------------------------------------------------------
        */

        Route::view('/payment', 'frontend.customer.payment')
            ->name('customer.payment');

        /*
        |--------------------------------------------------------------------------
        | Logout
        |--------------------------------------------------------------------------
        */

        Route::post('/logout', [AuthController::class, 'logout'])
            ->name('logout');
    });

/*
|--------------------------------------------------------------------------
| EXPORT PDF (ADMIN)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/admin/orders/export-pdf', [OrderReportController::class, 'export'])
        ->name('orders.export.pdf');

});

/*
|--------------------------------------------------------------------------
| Fallback
|--------------------------------------------------------------------------
*/

Route::fallback(function () {
    abort(404);
});