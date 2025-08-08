<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    public function index()
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized access.');
        }

        $tasks = Task::with('user')->get();
        return view('Admin.tasks.index', compact('tasks'));
    }

    public function create()
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized access.');
        }

        $employees = User::where('role', 'employee')->get();
        return view('Admin.tasks.create', compact('employees'));
    }

    public function store(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized access.');
        }

        $request->validate([
            'user_id' => 'required|exists:users,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'required|date|after_or_equal:today',
        ]);

        Task::create([
            'user_id' => $request->user_id,
            'title' => $request->title,
            'description' => $request->description,
            'due_date' => $request->due_date,
            'status' => 'Pending',
        ]);

        return redirect()->route('tasks.index')->with('success', 'Task assigned successfully.');
    }

    public function edit($id)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized access.');
        }

        $task = Task::findOrFail($id);
        $employees = User::where('role', 'employee')->get();
        return view('Admin.tasks.edit', compact('task', 'employees'));
    }

    public function update(Request $request, $id)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized access.');
        }

        $task = Task::findOrFail($id);

        $request->validate([
            'user_id' => 'required|exists:users,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'required|date|after_or_equal:today',
        ]);

        $task->update([
            'user_id' => $request->user_id,
            'title' => $request->title,
            'description' => $request->description,
            'due_date' => $request->due_date,
        ]);

        return redirect()->route('tasks.index')->with('success', 'Task updated successfully.');
    }

    public function destroy($id)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized access.');
        }

        $task = Task::findOrFail($id);
        $task->delete();

        return redirect()->route('tasks.index')->with('success', 'Task deleted successfully.');
    }

    public function myTasks()
    {
        if (Auth::user()->role !== 'employee') {
            abort(403, 'Unauthorized access.');
        }

        $tasks = Task::where('user_id', Auth::user()->id)->get();
        return view('tasks.my-tasks', compact('tasks'));
    }

    public function markCompleted($id)
    {
        if (Auth::user()->role !== 'employee') {
            abort(403, 'Unauthorized access.');
        }

        $task = Task::where('user_id', Auth::user()->id)->findOrFail($id);
        $task->update(['status' => 'Completed']);

        return redirect()->route('tasks.my-tasks')->with('success', 'Task marked as completed.');
    }
}