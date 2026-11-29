<x-layout>
    <x-slot:title>{{ $task->title }}</x-slot>

    <h1 class="mb-4 text-2xl font-bold">{{ $task->title }}</h1>

    <p class="mb-2 text-sm text-slate-400">
        {{ $task->is_done ? 'Done' : 'Pending' }}
    </p>

    @if ($task->description)
        <p class="mb-4">{{ $task->description }}</p>
    @endif

    <a href="{{ route('tasks.edit', ['task' => $task]) }}"
       class="text-sky-400 hover:text-sky-300">Edit</a>
    <a href="{{ route('tasks.index') }}"
       class="ml-3 text-slate-400 hover:text-slate-300">Back to tasks</a>
</x-layout>
