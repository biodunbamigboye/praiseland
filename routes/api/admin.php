<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Middleware\Admin;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum', Admin::class])->group(function () {
    Route::get('/overview', [DashboardController::class, 'overview'])->name('admin.overview');
});
