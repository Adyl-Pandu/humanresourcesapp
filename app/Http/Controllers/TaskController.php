<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\Employee;


class TaskController extends Controller
{
    public function index()
    {
        if(session('role')=='HR'){
            $tasks = Task::all();
        }else{
            $tasks = Task::where('assigned_to', session('employee_id'))->get();
        }



        return view('tasks.index', compact('tasks'));
    }

    public function create()
    {
        $employees = Employee::all();
        return view('tasks.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required',
            'description' => 'required',
            'assigned_to' => 'required|exists:employees,id',
            'due_date' => 'required|date',
            'status' => 'required|string',
        ]);

        // jika berhasil
        Task::create($validated);

        return redirect()->route('tasks.index')->with('success', 'Task created successfully.');
    }

    public function show(Task $task){

        return view('tasks.show', compact('task'));

    }

    public function edit(Task $task) {

        $employees = Employee::all();

        return view('tasks.edit', compact('employees', 'task'));
    }

    public function update(Request $request, Task $task) {
        $validated = $request->validate([
            'title' => 'required',
            'description' => 'required',
            'assigned_to' => 'required|exists:employees,id',
            'due_date' => 'required|date',
            'status' => 'required|string',
        ]);

        // jika berhasil
        $task->update($validated);

        return redirect()->route('tasks.index')->with('success', 'Task updated successfully.');
    }

    public function  done(int $id){
        $task = Task::findOrFail($id);
        $task->update(['status' => 'done']);

        return redirect()->route('tasks.index')->with('success', 'Task marked as done successfully.');
    }
    public function  pending(int $id){
        $task = Task::findOrFail($id);
        $task->update(['status' => 'pending']);

        return redirect()->route('tasks.index')->with('success', 'Task marked as pending successfully.');
    }



    public function destroy(Task $task) {
        $task->delete();

        return redirect()->route('tasks.index')->with('success', 'Task deleted successfully.');
    }
}
