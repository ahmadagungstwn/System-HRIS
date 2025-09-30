<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use App\Models\Task;

class TaskController extends Controller
{
    //
    public function index()
    {   
        if (session('role') == 'Manager') {
            $tasks = Task::all();
        } else {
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
        $validate = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'assigned_to' => 'required|exists:employees,id',
            'due_date' => 'required|date',
            'status' => 'required|string',

        ]);

        Task::create($validate);
        return redirect()->route('tasks.index')->with('success', 'Task created successfully');
    }

    public function edit(Task $task)
    {
        $employees = Employee::all();
        return view('tasks.edit', compact('task', 'employees'));

    }

    public function update(Request $request, Task $task)
    {   
        $validate = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'assigned_to' => 'required|exists:employees,id',
            'due_date' => 'required|date',
            'status' => 'required|string',

        ]);

        $task->update($validate);

        return redirect()->route('tasks.index')->with('success', 'Task updated successfully');
    }

    public function destroy(Task $task)
    {
        $task->delete();
        return redirect()->route('tasks.index')->with('success', 'Task deleted successfully');
    }

    public function show(Task $task)
    {
        return view('tasks.show', compact('task'));
    }

    public function done(int $id)
    {
        $task = Task::find($id);
        $task->status = 'Done';
        $task->save();
        return redirect()->route('tasks.index')->with('success', 'Task marked as done');
    }

    public function pending(int $id)
    {
        $task = Task::find($id);
        $task->status = 'Pending';
        $task->save();
        return redirect()->route('tasks.index')->with('success', 'Task marked as pending');
    }

}
