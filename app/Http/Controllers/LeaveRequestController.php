<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\leave_request;
use Illuminate\Http\Request;



class LeaveRequestController extends Controller
{
    public function index()
    {
        $employeeId = session('employee_id');
        if (session('role') == 'HR') {
            $employee = Employee::all();
            $leaverequests = leave_request::all();
        } else {
            $employee = Employee::where('id', $employeeId)->get();
            $leaverequests = leave_request::where('employees_id', $employeeId)->get();
        }
        return view('leaverequests.index', compact('employee', 'leaverequests'));
    }


    public function create()
    {
        $employees = Employee::all();
        return view('leaverequests.create', compact('employees'));
    }

    public function store(Request $request)
    {
        if (session('role') == 'HR') {
            $validated = $request->validate([
                'employees_id' => 'required',
                'leave_type' => 'required',
                'start_date' => 'required',
                'end_date' => 'required',
                'status' => 'required',
            ]);
            leave_request::create($validated);
        }else{
            leave_request::create([
                'employees_id' => session('employee_id'),
                'leave_type' => $request->leave_type,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'status' => 'present'
            ]);
        }


        return redirect()->route('leave-requests.index')->with('success', 'leave Request Cerate successfully.');
    }

    public function edit($id)
    {
        $employees = Employee::all();
        $leaverequests = leave_request::findOrFail($id);

        return view('leaverequests.edit', compact('leaverequests', 'employees'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'leave_type' => 'required',
            'start_date' => 'required',
            'end_date' => 'required',
        ]);

        $leave = leave_request::findOrFail($id);
        $leave->update($validated);

        return redirect()->route('leave-requests.index')
            ->with('success', 'Updated successfully');
    }

    public function confirm($id)
    {
        $leave = leave_request::findOrFail($id);
        $leave->status = 'approved';
        $leave->save();

        return redirect()->route('leave-requests.index')
            ->with('success', 'Leave request approved');
    }
    public function reject(int $id)
    {
        $leave = leave_request::findOrFail($id);
        $leave->status = 'reject';
        $leave->save();

        return redirect()->route('leave-requests.index')
            ->with('success', 'Leave request Reject');
    }
    public function destroy(leave_request $leave_request)
    {
        $leave_request->delete();
        return redirect()->route('leave-requests.index')->with('success', 'Leave Requests deleted successfully.');
    }
}
