<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    public function overview(): JsonResponse
    {
        return $this->response([
            'total_users' => User::count(),
            'admin_users' => User::where('is_admin', true)->count(),
        ], 'Admin overview loaded');
    }
}
