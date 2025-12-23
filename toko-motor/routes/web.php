<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MotorController;
use App\Http\Controllers\OrderController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [MotorController::class, 'index'])->name('home');

// Motor Routes
Route::get('/motors', [MotorController::class, 'index'])->name('motors.index');
Route::get('/motors/search', [MotorController::class, 'search'])->name('motors.search');
Route::get('/motors/create', [MotorController::class, 'create'])->name('motors.create');
Route::post('/motors', [MotorController::class, 'store'])->name('motors.store');
Route::get('/motors/{id}', [MotorController::class, 'show'])->name('motors.show');
Route::get('/motors/{id}/edit', [MotorController::class, 'edit'])->name('motors.edit');
Route::put('/motors/{id}', [MotorController::class, 'update'])->name('motors.update');
Route::delete('/motors/{id}', [MotorController::class, 'destroy'])->name('motors.destroy');

// Order Routes
Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
Route::get('/orders/create/{motorId}', [OrderController::class, 'create'])->name('orders.create');
Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
Route::get('/orders/success', [OrderController::class, 'success'])->name('orders.success');
Route::get('/orders/{id}', [OrderController::class, 'show'])->name('orders.show');
Route::put('/orders/{id}/status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');
