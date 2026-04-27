<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\Task;
use App\Models\Payroll;
use App\Models\leave_request;

class DashboardControllrs extends Controller
{
    public function index()
    {
        return view('dashboard.index', [
            'totalEmployees' => Employee::count(),
            'totalTasks' => Task::count(),
            'totalPayrolls' => Payroll::count(),
            'pendingLeaves' => leave_request::where('status', 'pending')->count()
        ]);
    }
}
