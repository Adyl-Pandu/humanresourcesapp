<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Employee;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (!auth()->check()) {
            return redirect('/login');
        }

        $employeeID = auth()->user()->employee_id;
        $employee = Employee::with('role')->find($employeeID);

        if (!$employee || !$employee->role) {
            abort(403, 'Role tidak ditemukan');
        }

        $request->session()->put('role', $employee->role->title);
        $request->session()->put('employee_id', $employee->id);

        if (!in_array($employee->role->title, $roles)) {
            abort(403, 'Tidak punya akses');
        }

        return $next($request);
    }
}
