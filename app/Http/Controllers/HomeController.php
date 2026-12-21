<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Department;
use App\Models\Designation;
use App\Models\Employee;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_employees' => Employee::count(),
            'active_employees' => Employee::where('status', 'active')->count(),
            'departments' => Department::count(),
            'designations' => Designation::count(),
            'pending_jobs' => DB::table('jobs')->count(),
        ];

        $recentEmployees = Employee::with(['department', 'designation'])
            ->latest()
            ->take(5)
            ->get();

        $recentLogs = ActivityLog::latest()
            ->take(5)
            ->get();

        return view('home', compact('stats', 'recentEmployees', 'recentLogs'));
    }
}
