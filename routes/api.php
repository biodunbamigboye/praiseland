<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return response()->json([
        'message' => 'Authenticated user',
        'data' => $request->user(),
    ]);
})->middleware('auth:sanctum');

Route::prefix('')->group(base_path('routes/api/authentication.php'));
Route::prefix('admin')->group(base_path('routes/api/admin.php'));
