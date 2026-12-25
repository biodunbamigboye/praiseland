<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ScheduleController;
use App\Http\Middleware\Admin;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum', Admin::class])->group(function () {
    Route::get('/overview', [DashboardController::class, 'overview'])->name('admin.overview');

    Route::get('/schedule', [ScheduleController::class, 'index'])->name('admin.schedule.index');
    Route::post('/schedule', [ScheduleController::class, 'store'])->name('admin.schedule.store');
    Route::get('/schedule/{occurrence}', [ScheduleController::class, 'show'])->name('admin.schedule.show');
    Route::put('/schedule/{occurrence}', [ScheduleController::class, 'update'])->name('admin.schedule.update');
    Route::delete('/schedule/{occurrence}', [ScheduleController::class, 'destroy'])->name('admin.schedule.destroy');
});
