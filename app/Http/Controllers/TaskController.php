<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // Show tasks, newest first, 5 per page
    public function index()
    {
        $tasks = Task::latest()->paginate(5);

        $totalTasks = Task::count();
        $doneTasks = Task::where('is_done', true)->count();
        $upNext = Task::where('is_done', false)->oldest()->first();

        return view('tasks.index', [
            'tasks' => $tasks,
            'totalTasks' => $totalTasks,
            'doneTasks' => $doneTasks,
            'upNext' => $upNext,
        ]);
    }

    // Save a new task
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:100',
            'description' => 'nullable|string|max:255',
        ]);

        Task::create($validated);

        return redirect()->route('tasks.index')->with('success', 'Task added!');
    }

    // Show the edit form. Laravel finds the Task from {task} in the URL
    public function edit(Task $task)
    {
        return view('tasks.edit', ['task' => $task]);
    }

    public function show(Task $task): View
    {
        return view('tasks.show', ['task' => $task]);
    }

    // Save the changes
    public function update(Request $request, Task $task)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:100',
            'description' => 'nullable|string|max:255',
        ]);

        $task->update($validated);

        return redirect()->route('tasks.index')->with('success', 'Task updated!');
    }

    // Delete the task
    public function destroy(Task $task)
    {
        $task->delete();

        return redirect()->route('tasks.index')->with('success', 'Task deleted!');
    }
}
