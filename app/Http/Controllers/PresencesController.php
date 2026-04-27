<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Presences;
use App\Models\Employee;
use Carbon\Carbon;

class PresencesController extends Controller
{
    public function index()
    {
        $role = session('role');
        $employeeId = session('employee_id');

        if ($role === 'HR') {
            $presences = Presences::all();
        } else {
            if (!$employeeId) {
                abort(403, 'Employee ID tidak ditemukan di session');
            }

            $presences = Presences::where('employees_id', $employeeId)->get();
        }

        return view('presences.index', compact('presences'));
    }
    public function create()
    {
        $employees = Employee::all();
        return view('presences.create', compact('employees'));
    }

    public function store(Request $request)
    {
        if (session('role') === 'HR') {
            $request->validate([
                'employees_id' => 'required',
                'check_in' => 'required',
                'check_out' => 'required',
                'date' => 'required',
                'status' => 'required'
            ]);

            Presences::create($request->all());
        } else {
            $request->validate([
                'latitude' => 'required',
                'longitude' => 'required',
            ]);

            Presences::create([
                'employees_id' => session('employee_id'),
                'check_in' => now(),
                'check_out' => now(),
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'date' => now()->toDateString(),
                'status' => 'present'
            ]);
        }

        return redirect()->route('presences.index')
            ->with('success', 'Presence created successfully.');
    }

    public function edit($id)
    {
        $presence = Presences::findOrFail($id);
        $employees = Employee::all();

        return view('presences.edit', compact('presence', 'employees'));
    }

    public function update(Request $request, Presences $presence)
    {
        $validated = $request->validate([
            'employees_id' => 'required',
            'check_in' => 'required',
            'check_out' => 'required',
            'date' => 'required',
            'status' => 'required'
        ]);

        $presence->update($validated);
        return redirect()->route('presences.index')->with('success', 'Presence Updated successfully.');
    }

    public function destroy(Presences $presence)
    {
        $presence->delete();
        return redirect()->route('presences.index')->with('success', 'Presence deleted successfully.');
    }
}
