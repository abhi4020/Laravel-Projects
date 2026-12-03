<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Partner\PartnerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PartnerManagementController;
use Illuminate\Support\Facades\Auth;


Route::get('/', function () {
    return view('welcome');
});


Route::get('/dashboard', function () {

    if (Auth::user()->role == 'admin') {

        return redirect()->route('admin.dashboard');

    }

    if (Auth::user()->role == 'partner') {

        return redirect()->route('partner.dashboard');

    }

    abort(403);

})->middleware(['auth'])->name('dashboard');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

// Admin routes for order management

Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {

    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');

    Route::get('/orders/create', [OrderController::class, 'create'])->name('orders.create');

    Route::post('/orders/store', [OrderController::class, 'store'])->name('orders.store');

    Route::get(
    '/orders/{order}/assign',
    [OrderController::class, 'assignForm']
)->name('orders.assign.form');

Route::post(
    '/orders/{order}/assign',
    [OrderController::class, 'assignOrder']
)->name('orders.assign');

Route::post(
    '/orders/{order}/auto-assign',
    [OrderController::class, 'autoAssign']
)->name('orders.auto.assign');


Route::get(
    '/dashboard',
    [DashboardController::class, 'index']
)->name('admin.dashboard');

Route::get(
    '/orders/{order}/invoice',
    [OrderController::class, 'invoice']
)->name('orders.invoice');

Route::get(
    '/partners',
    [PartnerManagementController::class, 'index']
)->name('admin.partners');

});




Route::middleware(['auth', 'role:partner'])
    ->prefix('partner')
    ->group(function () {

        Route::get('/dashboard',
            [PartnerController::class, 'dashboard']
        )->name('partner.dashboard');

        Route::get('/profile',
            [PartnerController::class, 'profile']
        )->name('partner.profile');

        Route::post('/profile/store',
            [PartnerController::class, 'storeProfile']
        )->name('partner.profile.store');


        Route::get(
    '/orders',
    [PartnerController::class, 'orders']
)->name('partner.orders');


Route::post(
    '/orders/{order}/picked',
    [PartnerController::class, 'markPicked']
)->name('partner.order.picked');

Route::post(
    '/orders/{order}/delivered',
    [PartnerController::class, 'markDelivered']
)->name('partner.order.delivered');

Route::get(
    '/earnings',
    [PartnerController::class, 'earnings']
)->name('partner.earnings');

Route::post(
    '/update-location',
    [PartnerController::class, 'updateLocation']
)->name('partner.update.location');
});