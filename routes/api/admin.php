<?php

use App\Http\Controllers\Admin\BlogPostController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\LivestreamController;
use App\Http\Controllers\Admin\ScheduleController;
use App\Http\Controllers\Admin\SermonController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\VisitorController;
use App\Http\Middleware\Admin;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum', Admin::class])->group(function () {
    Route::get('/overview', [DashboardController::class, 'overview'])->name('admin.overview');

    Route::get('/schedule', [ScheduleController::class, 'index'])->name('admin.schedule.index');
    Route::post('/schedule', [ScheduleController::class, 'store'])->name('admin.schedule.store');
    Route::get('/schedule/{occurrence}', [ScheduleController::class, 'show'])->name('admin.schedule.show');
    Route::put('/schedule/{occurrence}', [ScheduleController::class, 'update'])->name('admin.schedule.update');
    Route::delete('/schedule/{occurrence}', [ScheduleController::class, 'destroy'])->name('admin.schedule.destroy');

    Route::get('/livestream', [LivestreamController::class, 'show'])->name('admin.livestream.show');
    Route::post('/livestream/feature', [LivestreamController::class, 'feature'])->name('admin.livestream.feature');
    Route::post('/livestream/clear', [LivestreamController::class, 'clear'])->name('admin.livestream.clear');

    Route::get('/sermons', [SermonController::class, 'index'])->name('admin.sermons.index');
    Route::post('/sermons', [SermonController::class, 'store'])->name('admin.sermons.store');
    Route::get('/sermons/{sermon}', [SermonController::class, 'show'])->name('admin.sermons.show');
    Route::put('/sermons/{sermon}', [SermonController::class, 'update'])->name('admin.sermons.update');
    Route::post('/sermons/{sermon}', [SermonController::class, 'update'])->name('admin.sermons.update_post');
    Route::delete('/sermons/{sermon}', [SermonController::class, 'destroy'])->name('admin.sermons.destroy');

    Route::get('/blog', [BlogPostController::class, 'index'])->name('admin.blog.index');
    Route::post('/blog', [BlogPostController::class, 'store'])->name('admin.blog.store');
    Route::get('/blog/{blogPost}', [BlogPostController::class, 'show'])->name('admin.blog.show');
    Route::put('/blog/{blogPost}', [BlogPostController::class, 'update'])->name('admin.blog.update');
    Route::post('/blog/{blogPost}', [BlogPostController::class, 'update'])->name('admin.blog.update_post');
    Route::delete('/blog/{blogPost}', [BlogPostController::class, 'destroy'])->name('admin.blog.destroy');

    Route::get('/visitors', [VisitorController::class, 'index'])->name('admin.visitors.index');
    Route::patch('/visitors/{visitPlan}', [VisitorController::class, 'update'])->name('admin.visitors.update');
    Route::delete('/visitors/{visitPlan}', [VisitorController::class, 'destroy'])->name('admin.visitors.destroy');

    Route::get('/settings', [SettingsController::class, 'show'])->name('admin.settings.show');
    Route::post('/settings', [SettingsController::class, 'update'])->name('admin.settings.update');
});
