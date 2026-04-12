<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| AUTH (MANUAL)
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\AuthManual\LoginController;
use App\Http\Controllers\AuthManual\LogoutController;
use App\Http\Controllers\AuthManual\RegisterController;

Route::get('/login', [LoginController::class, 'form'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::get('/register', [RegisterController::class, 'form'])->name('register');

Route::post('/logout', [LogoutController::class, 'logout'])->name('logout');


/*
|--------------------------------------------------------------------------
| FRONT / USER
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\Front\FrontProductController;

Route::get('/', [FrontProductController::class, 'index'])->name('home');
Route::get('/category/{slug}', [FrontProductController::class, 'category'])
    ->name('category.show');


/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\OrderController;

Route::middleware('auth')
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        /* DASHBOARD */
        Route::get('/dashboard', [AdminController::class, 'index'])
            ->name('dashboard');

        /* CATEGORY & PRODUCT */
        Route::resource('categories', CategoryController::class);
        Route::resource('products', AdminProductController::class);

        /* ORDERS */
        Route::prefix('orders')->name('orders.')->group(function () {

            Route::get('/', [OrderController::class, 'index'])
                ->name('index');

            Route::get('/create', [OrderController::class, 'create'])
                ->name('create');

            Route::post('/', [OrderController::class, 'store'])
                ->name('store');

            Route::get('/report/pdf', [OrderController::class, 'reportPdf'])
                ->name('report');

            Route::get('/{order}', [OrderController::class, 'show'])
                ->name('show');

            Route::patch('/{order}/status', [OrderController::class, 'updateStatus'])
                ->name('updateStatus');

        });
    });
