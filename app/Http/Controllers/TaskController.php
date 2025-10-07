<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::where('deleted_status', false)->get();
        return view('tasks.index', compact('tasks'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
        ]);

        Task::create(['title' => $request->title]);
        return redirect()->back()->with('success', 'Task Added Successfully!');
    }

    public function edit(Task $task)
    {
        return view('tasks.edit', compact('task'));
    }

    public function update(Request $request, Task $task)
    {
        $request->validate([
            'title' => 'required|string|max:255',
        ]);

        $task->update(['title' => $request->title]);
        return redirect()->route('tasks.index')->with('success', 'Task Updated Successfully!');
    }

    public function destroy(Task $task)
{
    $task->delete(); // Permanently deletes from the DB
    return redirect()->back()->with('success', 'Task deleted successfully!');
}


    public function undo(Task $task)
    {
        $task->update(['deleted_status' => false]);
        return redirect()->back()->with('success', 'Task Restored!');
    }

    public function complete(Task $task)
    {
        $task->update(['completed' => !$task->completed]);
        return redirect()->back();
    }
}
