<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| PUBLIC / USER
|--------------------------------------------------------------------------
*/
Route::get('/', [ProductController::class, 'index'])->name('home');
Route::get('/product/{product}', [ProductController::class, 'show'])->name('product.show');

Route::get('/cart', function () {
    return view('cart');
})->name('cart');

Route::get('/favorites', function () {
    return view('favorites');
})->name('favorites');

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| CHECKOUT (WAJIB LOGIN)
|--------------------------------------------------------------------------
*/
Route::post('/checkout', [CheckoutController::class, 'store'])
    ->middleware('auth')
    ->name('checkout.store');

Route::get('/order/{order}', [CheckoutController::class, 'show'])
    ->middleware('auth')
    ->name('order.show');

Route::get('/my-orders', [CheckoutController::class, 'index'])
    ->middleware('auth')
    ->name('orders.index');

/*
|--------------------------------------------------------------------------
| ADMIN (WAJIB ADMIN)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth','admin'])->group(function () {

    // DASHBOARD
    Route::get('/admin/dashboard', function () {
        $productCount = \App\Models\Product::count();
        $orderCount   = \App\Models\Order::count();
        $totalIncome  = \App\Models\Order::sum('total');

        return view('admin.dashboard', compact(
            'productCount',
            'orderCount',
            'totalIncome'
        ));
    })->name('admin.dashboard');

    // PRODUCTS
    Route::get('/admin/products', [ProductController::class, 'adminIndex'])->name('admin.products.index');
    Route::get('/admin/products/create', [ProductController::class, 'create'])->name('admin.products.create');
    Route::post('/admin/products', [ProductController::class, 'store'])->name('admin.products.store');
    Route::get('/admin/products/{product}/edit', [ProductController::class, 'edit'])->name('admin.products.edit');
    Route::put('/admin/products/{product}', [ProductController::class, 'update'])->name('admin.products.update');
    Route::delete('/admin/products/{product}', [ProductController::class, 'destroy'])->name('admin.products.destroy');

    // ORDERS
    Route::get('/admin/orders', function () {
        $orders = \App\Models\Order::latest()->get();
        return view('admin.orders.index', compact('orders'));
    })->name('admin.orders.index');

    Route::put('/admin/orders/{order}', function (\Illuminate\Http\Request $request, \App\Models\Order $order) {
        $order->update(['status' => $request->status]);
        return back()->with('success', 'Order status updated');
    })->name('admin.orders.update');
});
