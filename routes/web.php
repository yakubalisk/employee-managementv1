<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\PromotionController;
use App\Http\Controllers\TransferController;
use App\Http\Controllers\FinancialUpgradationController;
use App\Http\Controllers\DependentController;

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    Route::resource('employees', EmployeeController::class);
    Route::get('/employees-report', [EmployeeController::class, 'report'])->name('employees.report');
    
    Route::resource('promotions', PromotionController::class);
    Route::resource('transfers', TransferController::class);
    Route::resource('financial-upgradations', FinancialUpgradationController::class);
    Route::resource('dependents', DependentController::class);
});