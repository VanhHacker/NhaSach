<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\BookController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\InventoryController;


// 🧱 TRANG ĐĂNG NHẬP / ĐĂNG XUẤT
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// 🧩 NHÓM ROUTE CẦN ĐĂNG NHẬP
Route::middleware(['auth'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // 🏠 Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // 📚 Sách
        Route::resource('books', BookController::class);

        // 🏷️ Thể loại
        Route::resource('categories', CategoryController::class);

        // Tác giả
        Route::get('authors', [CategoryController::class, 'authors'])->name('authors.index');

        // 👥 Khách hàng
        Route::resource('customers', CustomerController::class);

        // 🧾 Đơn hàng
        Route::resource('orders', OrderController::class);

        // 📦 Kho sách
        Route::resource('inventories', InventoryController::class);

        // 🔥 Duyệt kho → đưa sang books
        Route::post('inventories/{inventory}/publish',
            [InventoryController::class, 'publish']
        )->name('inventories.publish');
    });

// 🔁 Nếu truy cập root "/", chuyển vào login
Route::get('/', function () {
    return redirect()->route('login');
});
