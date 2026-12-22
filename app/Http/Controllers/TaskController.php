<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::latest()->get();            // READ
        return view('tasks.index', compact('tasks'));
    }

    public function store(Request $request)        // CREATE
    {
        $request->validate(['title' => 'required|max:255']);
        Task::create(['title' => $request->title]);
        return redirect()->route('tasks.index');
    }

    public function edit(Task $task)
    {
        return view('tasks.edit', compact('task'));
    }

    public function update(Request $request, Task $task)   // UPDATE
    {
        $request->validate(['title' => 'required|max:255']);
        $task->update([
            'title' => $request->title,
            'done'  => $request->has('done'),
        ]);
        return redirect()->route('tasks.index');
    }

    public function destroy(Task $task)            // DELETE
    {
        $task->delete();
        return redirect()->route('tasks.index');
    }
}