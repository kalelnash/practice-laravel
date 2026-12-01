<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Task;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;


class TaskController extends Controller
{
    // Show tasks, newest first, 5 per page
    public function index()
    {
        $tasks = auth()->user()->tasks()
            ->with('category')
            ->latest()
            ->paginate(5);

        $totalTasks = Task::count();
        $doneTasks = Task::where('is_done', true)->count();
        $upNext = Task::where('is_done', false)->oldest()->first();

        return view('tasks.index', [
            'tasks' => $tasks,
            'categories' => Category::orderBy('name')->get(),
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
            'category_id' => 'nullable|integer|exists:categories,id',
        ]);

        auth()->user()->tasks()->create($validated);

        return redirect()->route('tasks.index')->with('success', 'Task added!');
    }

    // Show the edit form. Laravel finds the Task from {task} in the URL
    public function edit(Task $task)
    {
        Gate::authorize('update', $task);

        return view('tasks.edit', [
            'task' => $task,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function show(Task $task): View
    {
        return view('tasks.show', ['task' => $task]);
    }

    // Save the changes
    public function update(Request $request, Task $task)
    {
        Gate::authorize('update', $task);

        $validated = $request->validate([
            'title' => 'required|string|max:100',
            'description' => 'nullable|string|max:255',
            'category_id' => 'nullable|integer|exists:categories,id',
        ]);

        $task->update($validated);

        return redirect()->route('tasks.index')->with('success', 'Task updated!');
    }

    public function toggleCompletion(Task $task): RedirectResponse
    {
        $task->is_done = ! $task->is_done;
        $task->save();

        $message = $task->is_done ? 'Task marked as done!' : 'Task marked as pending.';

        return redirect()->route('tasks.index')->with('success', $message);
    }

    // Delete the task
    public function destroy(Task $task)
    {
        Gate::authorize('delete', $task);

        $task->delete();

        return redirect()->route('tasks.index')->with('success', 'Task deleted!');
    }
}
