<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\ActivityLog;

class DashboardController extends Controller
{
    public function index()
    {
        // Get all statistics
        $totalAdmins = Admin::count();
        $activeAdmins = Admin::where('is_active', true)->count();
        $inactiveAdmins = Admin::where('is_active', false)->count();
        
        // Get all admins with their complete details
        $admins = Admin::all();
        
        // Get recent activities for dashboard (optional - can remove if not needed)
        $recentActivities = ActivityLog::with('admin')
                                       ->latest()
                                       ->limit(10)
                                       ->get();

        return view('admin.dashboard', compact(
            'totalAdmins',
            'activeAdmins', 
            'inactiveAdmins',
            'admins',
            'recentActivities'
        ));
    }
}