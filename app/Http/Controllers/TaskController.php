<?php

namespace App\Http\Controllers;

use App\Http\Requests\TaskRequest;
use App\Models\Category;
use App\Models\Task;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class TaskController extends Controller
{
    // Show tasks, newest first, 5 per page
    public function index(Request $request)
    {
        $query = auth()->user()->tasks()->with('category');

        // Search by title
        if ($request->filled('q')) {
            $query->where('title', 'like', '%'.$request->q.'%');
        }

        // Filter by status
        if ($request->status === 'done') {
            $query->where('is_done', true);
        } elseif ($request->status === 'pending') {
            $query->where('is_done', false);
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        $tasks = $query->latest()->paginate(3)->withQueryString();

        $categories = Category::withCount([
            'tasks as tasks_count' => fn ($q) => $q->where('user_id', auth()->id()),
            'tasks as done_count' => fn ($q) => $q->where('user_id', auth()->id())->where('is_done', true),
        ])->orderBy('name')->get();

        $userTasks = auth()->user()->tasks();

        $totalTasks = (clone $userTasks)->count();
        $doneTasks = (clone $userTasks)->where('is_done', true)->count();
        $pendingTasks = $totalTasks - $doneTasks;
        $upNext = (clone $userTasks)->where('is_done', false)->oldest()->first();
        $recentCompleted = (clone $userTasks)->where('is_done', true)->latest()->limit(3)->get();

        return view('tasks.index', [
            'tasks' => $tasks,
            'categories' => $categories,
            'totalTasks' => $totalTasks,
            'doneTasks' => $doneTasks,
            'pendingTasks' => $pendingTasks,
            'upNext' => $upNext,
            'recentCompleted' => $recentCompleted,
        ]);
    }

    // Save a new task
    public function store(TaskRequest $request)
    {
        $validated = $request->validated();

        if ($request->hasFile('image')) {
            $validated['image_path'] = $request->file('image')->store('task-images', 'public');
        }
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
    public function update(TaskRequest $request, Task $task)
    {
        Gate::authorize('update', $task);

        $validated = $request->validated();

        $task->update($validated);

        return redirect()->route('tasks.index')->with('success', 'Task updated!');
    }

    // Delete the task
    public function destroy(Task $task)
    {
        Gate::authorize('delete', $task);

        $task->delete();

        return redirect()->route('tasks.index')->with('success', 'Task deleted!');
    }

    public function toggle(Task $task)
    {
        Gate::authorize('update', $task);

        $task->update([
            'is_done' => ! $task->is_done,
        ]);

        return back();
    }
}
