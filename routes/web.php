<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\BookController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\AuthorController;

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| ADMIN (CẦN ĐĂNG NHẬP)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | DASHBOARD
        |--------------------------------------------------------------------------
        */
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        /*
        |--------------------------------------------------------------------------
        | BOOKS
        |--------------------------------------------------------------------------
        */
        Route::resource('books', BookController::class);

        /*
        |--------------------------------------------------------------------------
        | CATEGORIES
        |--------------------------------------------------------------------------
        */
        Route::resource('categories', CategoryController::class);

        /*
        |--------------------------------------------------------------------------
        | AUTHORS
        |--------------------------------------------------------------------------
        */
        Route::resource('authors', AuthorController::class);

        /*
        |--------------------------------------------------------------------------
        | CUSTOMERS
        |--------------------------------------------------------------------------
        */
        Route::resource('customers', CustomerController::class);

        /*
        |--------------------------------------------------------------------------
        | ORDERS (ADMIN TẠO THỦ CÔNG)
        |--------------------------------------------------------------------------
        */

        // 📋 Danh sách
        Route::get('orders', [OrderController::class, 'index'])
            ->name('orders.index');

        // ➕ Tạo đơn (FORM)
        Route::get('orders/create', [OrderController::class, 'create'])
            ->name('orders.create');

        // 💾 Lưu đơn
        Route::post('orders', [OrderController::class, 'store'])
            ->name('orders.store');

        // ✏️ Form sửa đơn
        Route::get('orders/{order}/edit', [OrderController::class, 'edit'])
            ->name('orders.edit');

        // 💾 Cập nhật đơn
        Route::put('orders/{order}', [OrderController::class, 'update'])
            ->name('orders.update');

        // 👁️ Chi tiết đơn
        Route::get('orders/{order}', [OrderController::class, 'show'])
            ->name('orders.show');

        // 🔄 Đổi trạng thái đơn
        Route::patch(
            'orders/{order}/status',
            [OrderController::class, 'updateStatus']
        )->name('orders.updateStatus');
    });

/*
|--------------------------------------------------------------------------
| ROOT
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect()->route('login');
});
