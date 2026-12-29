<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerSupplierController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HrController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentShipmentController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\RbacController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\UserManagementController;
use Illuminate\Support\Facades\Route;

// =========================================================================
// XÁC THỰC & QUẢN LÝ PHIÊN SESSION (username + role)
// =========================================================================
Route::get('/login', [AuthController::class, 'loginForm'])->name('auth.login');
Route::post('/login', [AuthController::class, 'login'])->name('auth.login.post');
Route::get('/register', [AuthController::class, 'registerForm'])->name('auth.register');
Route::post('/register', [AuthController::class, 'register'])->name('auth.register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('auth.logout');

// =========================================================================
// GIAO DIỆN MUA HÀNG CHO KHÁCH HÀNG (Customer Storefront)
// =========================================================================
Route::prefix('shop')->name('shop.')->group(function () {
    Route::get('/', [ShopController::class, 'index'])->name('index');
    Route::post('/cart/add', [ShopController::class, 'addToCart'])->name('cart.add');
    Route::patch('/cart/update', [ShopController::class, 'updateCart'])->name('cart.update');
    Route::delete('/cart/{productId}', [ShopController::class, 'removeFromCart'])->name('cart.remove');
    Route::post('/checkout', [ShopController::class, 'checkout'])->name('checkout');
    Route::get('/orders', [ShopController::class, 'myOrders'])->name('orders');
});

// =========================================================================
// KHU VỰC QUẢN TRỊ & NHÂN VIÊN (Phân quyền theo ứng dụng)
// =========================================================================
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');

// Phân quyền Ứng dụng & Giám sát Phiên Session
Route::prefix('rbac')->name('rbac.')->group(function () {
    Route::get('/', [RbacController::class, 'index'])->name('index');
    Route::post('/test', [RbacController::class, 'runPolicyTests'])->name('test');
});

// Quản lý tài khoản người dùng (dbo.users — Admin)
Route::prefix('users')->name('users.')->group(function () {
    Route::get('/', [UserManagementController::class, 'index'])->name('index');
    Route::post('/', [UserManagementController::class, 'store'])->name('store');
    Route::put('/{id}', [UserManagementController::class, 'update'])->name('update');
    Route::delete('/{id}', [UserManagementController::class, 'destroy'])->name('destroy');
    Route::post('/{id}/restore', [UserManagementController::class, 'restore'])->name('restore');
});

// 1. Nam: Khách hàng, Nhà cung cấp & Số điện thoại
Route::prefix('customers-suppliers')->name('cs.')->group(function () {
    Route::get('/', [CustomerSupplierController::class, 'index'])->name('index');
    Route::post('/customers', [CustomerSupplierController::class, 'storeCustomer'])->name('customers.store');
    Route::put('/customers/{id}', [CustomerSupplierController::class, 'updateCustomer'])->name('customers.update');
    Route::delete('/customers/{id}', [CustomerSupplierController::class, 'destroyCustomer'])->name('customers.destroy');

    Route::post('/suppliers', [CustomerSupplierController::class, 'storeSupplier'])->name('suppliers.store');
    Route::put('/suppliers/{id}', [CustomerSupplierController::class, 'updateSupplier'])->name('suppliers.update');
    Route::delete('/suppliers/{id}', [CustomerSupplierController::class, 'destroySupplier'])->name('suppliers.destroy');

    Route::post('/phones', [CustomerSupplierController::class, 'storePhone'])->name('phones.store');
    Route::delete('/phones/{id}', [CustomerSupplierController::class, 'destroyPhone'])->name('phones.destroy');
});

// 2. Quang: Phòng ban & Nhân viên
Route::prefix('hr')->name('hr.')->group(function () {
    Route::get('/', [HrController::class, 'index'])->name('index');
    Route::post('/departments', [HrController::class, 'storeDepartment'])->name('departments.store');
    Route::put('/departments/{id}', [HrController::class, 'updateDepartment'])->name('departments.update');
    Route::delete('/departments/{id}', [HrController::class, 'destroyDepartment'])->name('departments.destroy');

    Route::post('/staffs', [HrController::class, 'storeStaff'])->name('staffs.store');
    Route::put('/staffs/{id}', [HrController::class, 'updateStaff'])->name('staffs.update');
    Route::post('/staffs/reassign', [HrController::class, 'reassignManager'])->name('staffs.reassign');
    Route::delete('/staffs/{id}', [HrController::class, 'destroyStaff'])->name('staffs.destroy');
});

// 3. Giao: Danh mục & Sản phẩm
Route::prefix('products')->name('products.')->group(function () {
    Route::get('/', [ProductController::class, 'index'])->name('index');
    Route::post('/types', [ProductController::class, 'storeType'])->name('types.store');
    Route::put('/types/{id}', [ProductController::class, 'updateType'])->name('types.update');
    Route::delete('/types/{id}', [ProductController::class, 'destroyType'])->name('types.destroy');

    Route::post('/', [ProductController::class, 'storeProduct'])->name('store');
    Route::put('/{id}', [ProductController::class, 'updateProduct'])->name('update');
    Route::delete('/{id}', [ProductController::class, 'destroyProduct'])->name('destroy');
});

// 4. Phong: Đơn hàng & Giao diện bán hàng tại quầy cho Nhân viên (POS)
Route::prefix('orders')->name('orders.')->group(function () {
    Route::get('/', [OrderController::class, 'index'])->name('index');
    Route::get('/pos', [OrderController::class, 'pos'])->name('pos');
    Route::post('/pos', [OrderController::class, 'posStore'])->name('pos.store');
    Route::post('/', [OrderController::class, 'store'])->name('store');
    Route::put('/{id}', [OrderController::class, 'update'])->name('update');
    Route::patch('/{id}/assign-staff', [OrderController::class, 'assignStaff'])->name('assign-staff');
    Route::delete('/{id}', [OrderController::class, 'destroy'])->name('destroy');
    Route::post('/{id}/details', [OrderController::class, 'addDetail'])->name('details.store');
    Route::delete('/{orderId}/details/{productId}', [OrderController::class, 'destroyDetail'])->name('details.destroy');
});

// 5. Phú: Phiếu nhập hàng & Chi tiết nhập
Route::prefix('purchases')->name('purchases.')->group(function () {
    Route::get('/', [PurchaseController::class, 'index'])->name('index');
    Route::post('/', [PurchaseController::class, 'store'])->name('store');
    Route::post('/{id}/details', [PurchaseController::class, 'addDetail'])->name('details.store');
    Route::delete('/{id}', [PurchaseController::class, 'destroy'])->name('destroy');
});

// 6. MPhong: Thanh toán & Vận chuyển
Route::prefix('payments-shipments')->name('ps.')->group(function () {
    Route::get('/', [PaymentShipmentController::class, 'index'])->name('index');
    Route::post('/payments', [PaymentShipmentController::class, 'storePayment'])->name('payments.store');
    Route::patch('/payments/{id}/status', [PaymentShipmentController::class, 'updatePaymentStatus'])->name('payments.status');
    Route::delete('/payments/{id}', [PaymentShipmentController::class, 'destroyPayment'])->name('payments.destroy');

    Route::post('/shipments', [PaymentShipmentController::class, 'storeShipment'])->name('shipments.store');
    Route::patch('/shipments/{id}/status', [PaymentShipmentController::class, 'updateShipmentStatus'])->name('shipments.status');
    Route::post('/shipments/{id}/complete-cod', [PaymentShipmentController::class, 'completeCod'])->name('shipments.complete-cod');
    Route::delete('/shipments/{id}', [PaymentShipmentController::class, 'destroyShipment'])->name('shipments.destroy');
});
