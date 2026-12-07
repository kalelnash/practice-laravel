<x-layout>
    <x-slot:title>Tasks</x-slot>

    @php
        $percent = $totalTasks > 0 ? round($doneTasks / $totalTasks * 100) : 0;
    @endphp

    <div>
        {{-- Page header --}}
        <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
            <div>
                <h1 class="text-4xl sm:text-5xl">Today</h1>
                <p class="mt-1 text-sm" style="color: var(--muted);">{{ now()->format('l, F j, Y') }}</p>
            </div>
            <span class="badge badge-pending">{{ $pendingTasks }} pending</span>
        </div>

        @if (session('success'))
            <div role="status" class="notice notice-success mb-5">
                <svg class="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m5 12 4 4L19 6"></path>
                </svg>
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div role="alert" class="notice notice-error mb-5">
                <svg class="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 9v4m0 4h.01M10.3 3.9 2.8 17a2 2 0 0 0 1.7 3h15a2 2 0 0 0 1.7-3l-7.5-13.1a2 2 0 0 0-3.4 0Z"></path>
                </svg>
                {{ session('error') }}
            </div>
        @endif

        {{-- Stat cards --}}
        <div class="mb-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="panel flex items-center gap-4 p-5">
                <div class="grid size-11 shrink-0 place-items-center rounded-xl" style="background: var(--accent-soft); color: var(--accent);">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M9 11l3 3L22 4"></path>
                        <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-2xl font-semibold leading-none">{{ $totalTasks }}</p>
                    <p class="mt-1 text-sm" style="color: var(--muted);">Total tasks</p>
                </div>
            </div>
            <div class="panel flex items-center gap-4 p-5">
                <div class="grid size-11 shrink-0 place-items-center rounded-xl" style="background: var(--success-soft); color: var(--success);">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M20 6 9 17l-5-5"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-2xl font-semibold leading-none">{{ $doneTasks }}</p>
                    <p class="mt-1 text-sm" style="color: var(--muted);">Completed</p>
                </div>
            </div>
            <div class="panel flex items-center gap-4 p-5">
                <div class="grid size-11 shrink-0 place-items-center rounded-xl" style="background: var(--warning-soft); color: var(--warning);">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="10"></circle>
                        <path d="M12 6v6l4 2"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-2xl font-semibold leading-none">{{ $pendingTasks }}</p>
                    <p class="mt-1 text-sm" style="color: var(--muted);">Pending</p>
                </div>
            </div>
            <div class="panel flex items-center gap-4 p-5">
                <div class="grid size-11 shrink-0 place-items-center rounded-xl" style="background: var(--accent-soft); color: var(--accent);">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M3 3v18h18"></path>
                        <path d="M7 15l4-6 3 4 5-8"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-2xl font-semibold leading-none">{{ $percent }}%</p>
                    <p class="mt-1 text-sm" style="color: var(--muted);">Completion</p>
                </div>
            </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_19rem]">
            {{-- Main column --}}
            <div class="min-w-0">
                {{-- New task --}}
               <form method="POST" action="{{ route('tasks.store') }}" enctype="multipart/form-data" class="mb-2 flex gap-2">
                    @csrf
                    <div class="grid gap-3 md:grid-cols-[1fr_1.2fr_1fr_9rem_auto]">
                        <div>
                            <label for="new-task-title" class="sr-only">Task title</label>
                            <input id="new-task-title" name="title" type="text" required maxlength="100"
                                   value="{{ old('_form') === 'edit' ? '' : old('title') }}" placeholder="What needs doing?"
                                   class="input">
                            @if (old('_form') !== 'edit')
                                @error('title')
                                    <p class="mt-1.5 text-xs" style="color: var(--danger);">{{ $message }}</p>
                                @enderror
                            @endif
                        </div>
                        <div>
                            <label for="new-task-description" class="sr-only">Task description</label>
                            <input id="new-task-description" name="description" type="text" maxlength="255"
                                   value="{{ old('_form') === 'edit' ? '' : old('description') }}" placeholder="Note (optional)"
                                   class="input">
                            @if (old('_form') !== 'edit')
                                @error('description')
                                    <p class="mt-1.5 text-xs" style="color: var(--danger);">{{ $message }}</p>
                                @enderror
                            @endif
                        </div>
                        <div>
                            <label for="new-task-category" class="sr-only">Category</label>
                            <select id="new-task-category" name="category_id" class="input">
                                <option value="">No category</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @selected(old('_form') !== 'edit' && old('category_id') == $category->id)>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @if (old('_form') !== 'edit')
                                @error('category_id')
                                    <p class="mt-1.5 text-xs" style="color: var(--danger);">{{ $message }}</p>
                                @enderror
                            @endif
                        </div>
                        <div class="min-w-0 self-center md:max-w-36">
                            <label for="new-task-image" class="sr-only">Task image</label>
                            <input id="new-task-image" type="file" name="image" accept="image/*" class="file-input">
                            @if (old('_form') !== 'edit')
                                @error('image')
                                    <p class="mt-1.5 text-xs" style="color: var(--danger);">{{ $message }}</p>
                                @enderror
                            @endif
                        </div>
                        <button type="submit"
                                class="grid size-11 shrink-0 place-items-center self-center justify-self-start rounded-xl transition hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 md:justify-self-end"
                                style="background: linear-gradient(135deg, var(--accent), var(--brand-blue)); color: var(--accent-ink);"
                                aria-label="Add task" title="Add task">
                            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true">
                                <path d="M12 5v14M5 12h14"></path>
                            </svg>
                        </button>
                    </div>
                </form>

                {{-- Filters --}}
                <form method="GET" action="{{ route('tasks.index') }}" class="panel mb-6 p-4 sm:p-5">
                    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-[1fr_0.7fr_0.9fr_auto_auto]">
                        <div>
                            <label for="task-search" class="sr-only">Search tasks</label>
                            <input id="task-search"
                                   name="q"
                                   type="search"
                                   value="{{ request('q') }}"
                                   placeholder="Search tasks..."
                                   class="input">
                        </div>

                        <div>
                            <label for="task-status-filter" class="sr-only">Filter by status</label>
                            <select id="task-status-filter" name="status" class="input">
                                <option value="">All statuses</option>
                                <option value="pending" @selected(request('status') === 'pending')>Pending</option>
                                <option value="done" @selected(request('status') === 'done')>Done</option>
                            </select>
                        </div>

                        <div>
                            <label for="task-category-filter" class="sr-only">Filter by category</label>
                            <select id="task-category-filter" name="category" class="input">
                                <option value="">All categories</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                            @selected(request('category') == $category->id)>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary h-11">Filter</button>
                        <a href="{{ route('tasks.index') }}" class="btn btn-ghost h-11">Reset</a>
                    </div>
                </form>

                {{-- Task list --}}
                <section>
                    <div class="mb-3 flex items-baseline justify-between">
                        <h2 class="text-xl">Tasks</h2>
                        @if ($tasks->count() > 0)
                            <span class="text-xs" style="color: var(--faint);">{{ $tasks->count() }} shown</span>
                        @endif
                    </div>

                    <div class="panel px-3 sm:px-5">
                        <ul>
                            @forelse ($tasks as $task)
                                <li class="task-row group" style="{{ $task->is_done ? 'opacity: 0.55;' : '' }}">
                                    <form method="POST" action="{{ route('tasks.toggle', ['task' => $task]) }}" class="shrink-0" data-confirmation
                                          data-confirmation-title="Update status"
                                          data-confirmation-message="Mark “{{ $task->title }}” as {{ $task->is_done ? 'pending' : 'done' }}?">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                class="mt-0.5 grid size-5 place-items-center rounded-md border transition focus-visible:outline-none focus-visible:ring-2"
                                                style="{{ $task->is_done ? 'border-color: var(--success); background: var(--success-soft); color: var(--success);' : 'border-color: var(--border-strong); color: transparent;' }}"
                                                aria-label="{{ $task->is_done ? 'Mark task as pending' : 'Mark task as done' }}"
                                                aria-pressed="{{ $task->is_done ? 'true' : 'false' }}"
                                                title="{{ $task->is_done ? 'Mark as pending' : 'Mark as done' }}">
                                            <svg class="size-3" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M2 6.5l2.5 2.5L10 3" />
                                            </svg>
                                        </button>
                                    </form>

                                    <div class="min-w-0 flex-1">
                                        <div class="flex flex-wrap items-center gap-x-2.5 gap-y-1">
                                            <h3 class="break-words text-base font-semibold leading-snug {{ $task->is_done ? 'line-through' : '' }}" style="{{ $task->is_done ? 'color: var(--faint);' : '' }}">
                                                {{ $task->title }}
                                            </h3>
                                            <span class="badge {{ $task->is_done ? 'badge-done' : 'badge-pending' }}">
                                                {{ $task->is_done ? 'Done' : 'Pending' }}
                                            </span>
                                            <span class="badge badge-accent">
                                                {{ $task->category->name ?? 'No category' }}
                                            </span>
                                        </div>
                                        @if ($task->description)
                                            <p class="mt-1 break-words text-sm leading-6" style="color: var(--muted);">{{ $task->description }}</p>
                                        @endif
                                        @if ($task->image_path)
                                            <button type="button"
                                                    data-image-preview
                                                    data-image-src="{{ asset('storage/' . $task->image_path) }}"
                                                    data-image-alt="Image for {{ $task->title }}"
                                                    class="mt-3 cursor-zoom-in rounded-lg focus-visible:outline-none focus-visible:ring-2"
                                                    style="box-shadow: 0 0 0 3px transparent;"
                                                    aria-label="View image for {{ $task->title }}"
                                                    title="View image">
                                                <img src="{{ asset('storage/' . $task->image_path) }}"
                                                     alt="Image for {{ $task->title }}"
                                                     class="task-image"
                                                     loading="lazy">
                                            </button>
                                        @endif
                                        <p class="mt-1.5 text-xs" style="color: var(--faint);">{{ $task->created_at->format('M j, Y') }}</p>
                                    </div>

                                    <div class="flex shrink-0 items-center gap-1 opacity-100 transition sm:opacity-0 sm:group-hover:opacity-100 sm:group-focus-within:opacity-100">
                                        <button type="button"
                                                data-edit-task
                                                data-task-id="{{ $task->id }}"
                                                data-task-title="{{ $task->title }}"
                                                data-task-description="{{ $task->description }}"
                                                data-task-category-id="{{ $task->category_id }}"
                                                data-update-url="{{ route('tasks.update', ['task' => $task]) }}"
                                                class="btn-icon"
                                                aria-label="Edit task"
                                                title="Edit">
                                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M12 20h9"></path>
                                                <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4Z"></path>
                                            </svg>
                                        </button>
                                        <form method="POST" action="{{ route('tasks.destroy', ['task' => $task]) }}"
                                              data-confirmation
                                              data-confirmation-title="Delete task"
                                              data-confirmation-message="Delete “{{ $task->title }}”? This action cannot be undone.">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    data-delete-task
                                                    class="btn-icon btn-icon-danger"
                                                    aria-label="Delete task"
                                                    title="Delete">
                                                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <path d="M3 6h18M8 6V4h8v2m3 0-1 14H6L5 6m4 4v6m6-6v6"></path>
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </li>
                            @empty
                                <li class="py-16 text-center">
                                    <div class="mx-auto mb-4 grid size-12 place-items-center rounded-2xl" style="background: var(--accent-soft); color: var(--accent);">
                                        <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M9 11l3 3L22 4"></path>
                                            <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
                                        </svg>
                                    </div>
                                    <p class="text-[15px] font-medium" style="color: var(--muted);">Nothing here yet.</p>
                                    <p class="mt-1 text-sm" style="color: var(--faint);">Add your first task above.</p>
                                </li>
                            @endforelse
                        </ul>
                    </div>

                    @if ($tasks->hasPages())
                        <div class="mt-4">
                            {{ $tasks->links() }}
                        </div>
                    @endif
                </section>
            </div>

            {{-- Sidebar --}}
            <aside class="space-y-5">
                <div class="panel p-5">
                    <h3 class="text-sm font-semibold uppercase tracking-wide" style="color: var(--muted);">Overall progress</h3>
                    <p class="mt-3 text-3xl font-semibold">{{ $percent }}%</p>
                    <div class="progress-track mt-3">
                        <div class="progress-fill" style="width: {{ $percent }}%;"></div>
                    </div>
                    <p class="mt-3 text-sm" style="color: var(--muted);">{{ $doneTasks }} of {{ $totalTasks }} tasks completed</p>
                </div>

                <div class="panel p-5">
                    <h3 class="text-sm font-semibold uppercase tracking-wide" style="color: var(--muted);">Up next</h3>
                    @if ($upNext)
                        <div class="mt-3 flex items-start gap-3">
                            <div class="mt-0.5 grid size-8 shrink-0 place-items-center rounded-lg" style="background: var(--accent-soft); color: var(--accent);">
                                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <path d="M12 6v6l4 2"></path>
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <p class="break-words text-sm font-medium leading-snug">{{ $upNext->title }}</p>
                                @if ($upNext->category)
                                    <p class="mt-0.5 text-xs" style="color: var(--faint);">{{ $upNext->category->name }}</p>
                                @endif
                            </div>
                        </div>
                    @else
                        <p class="mt-3 text-sm" style="color: var(--faint);">All caught up — nothing pending.</p>
                    @endif
                </div>

                <div class="panel p-5">
                    <h3 class="text-sm font-semibold uppercase tracking-wide" style="color: var(--muted);">Recently completed</h3>
                    @if ($recentCompleted->isNotEmpty())
                        <ul class="mt-3 space-y-2.5">
                            @foreach ($recentCompleted as $task)
                                <li class="flex items-center gap-2.5 text-sm">
                                    <svg class="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--success);" aria-hidden="true">
                                        <path d="M20 6 9 17l-5-5"></path>
                                    </svg>
                                    <span class="min-w-0 flex-1 truncate" style="color: var(--muted);">{{ $task->title }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="mt-3 text-sm" style="color: var(--faint);">No completed tasks yet.</p>
                    @endif
                </div>

                <div class="panel p-5">
                    <h3 class="text-sm font-semibold uppercase tracking-wide" style="color: var(--muted);">By category</h3>
                    @php $visibleCategories = $categories->filter(fn ($c) => $c->tasks_count > 0); @endphp
                    @if ($visibleCategories->isNotEmpty())
                        <ul class="mt-3 space-y-3">
                            @foreach ($visibleCategories as $category)
                                <li>
                                    <div class="flex items-center justify-between text-sm">
                                        <span class="font-medium">{{ $category->name }}</span>
                                        <span style="color: var(--faint);">{{ $category->done_count }}/{{ $category->tasks_count }}</span>
                                    </div>
                                    <div class="progress-track mt-1.5" style="height: 4px;">
                                        <div class="progress-fill" style="width: {{ $category->tasks_count > 0 ? round($category->done_count / $category->tasks_count * 100) : 0 }}%;"></div>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="mt-3 text-sm" style="color: var(--faint);">No categorized tasks yet.</p>
                    @endif
                </div>
            </aside>
        </div>
    </div>

    <dialog id="edit-task-dialog"
            data-reopen-task-id="{{ old('_form') === 'edit' ? old('_task_id') : '' }}"
            data-restore-title="{{ old('_form') === 'edit' ? old('title') : '' }}"
            data-restore-description="{{ old('_form') === 'edit' ? old('description') : '' }}"
            data-restore-category="{{ old('_form') === 'edit' ? old('category_id') : '' }}"
            aria-labelledby="edit-task-heading"
            class="w-[calc(100%-2rem)] max-w-lg">
        <div class="border-b px-6 py-5" style="border-color: var(--border);">
            <h2 id="edit-task-heading" class="text-xl">Edit task</h2>
        </div>
        <form id="edit-task-form" method="POST" action="" data-confirmation
              data-confirmation-title="Save changes"
              data-confirmation-message="Save these task changes?">
            @csrf
            @method('PUT')
            <input id="edit-task-form-context" type="hidden" name="_form" value="edit">
            <input id="edit-task-id" type="hidden" name="_task_id" value="">

            <div class="space-y-4 px-6 py-5">
                <div>
                    <label for="edit-task-title" class="mb-1.5 block text-sm font-medium">Title</label>
                    <input id="edit-task-title" name="title" type="text" required maxlength="100"
                           class="input">
                    @if ($errors->any() && old('_form') === 'edit')
                        @error('title')
                            <p class="mt-1.5 text-xs" style="color: var(--danger);">{{ $message }}</p>
                        @enderror
                    @endif
                </div>
                <div>
                    <label for="edit-task-description" class="mb-1.5 block text-sm font-medium">Description <span class="font-normal" style="color: var(--faint);">· optional</span></label>
                    <textarea id="edit-task-description" name="description" rows="3" maxlength="255"
                              class="input"></textarea>
                    @if ($errors->any() && old('_form') === 'edit')
                        @error('description')
                            <p class="mt-1.5 text-xs" style="color: var(--danger);">{{ $message }}</p>
                        @enderror
                    @endif
                </div>
                <div>
                    <label for="edit-task-category" class="mb-1.5 block text-sm font-medium">Category</label>
                    <select id="edit-task-category" name="category_id" class="input">
                        <option value="">No category</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @if ($errors->any() && old('_form') === 'edit')
                        @error('category_id')
                            <p class="mt-1.5 text-xs" style="color: var(--danger);">{{ $message }}</p>
                        @enderror
                    @endif
                </div>
            </div>
            <div class="flex flex-col-reverse gap-2 border-t px-6 py-4 sm:flex-row sm:justify-end" style="border-color: var(--border); background: var(--surface-2);">
                <button type="button" data-close-dialog="edit-task-dialog" class="btn btn-ghost">Cancel</button>
                <button type="submit" class="btn btn-primary">Save changes</button>
            </div>
        </form>
    </dialog>

    <dialog id="confirmation-dialog"
            aria-labelledby="confirmation-heading"
            class="w-[calc(100%-2rem)] max-w-md">
        <div class="p-6">
            <h2 id="confirmation-heading" class="text-xl">Please confirm</h2>
            <p id="confirmation-message" class="mt-2 text-sm leading-6" style="color: var(--muted);"></p>
        </div>
        <div class="flex flex-col-reverse gap-2 border-t px-6 py-4 sm:flex-row sm:justify-end" style="border-color: var(--border); background: var(--surface-2);">
            <button type="button" data-close-dialog="confirmation-dialog" class="btn btn-ghost">Cancel</button>
            <button id="confirm-action" type="button" class="btn" style="background: var(--danger); color: #fff;">Confirm</button>
        </div>
    </dialog>

    <dialog id="image-preview-dialog"
            aria-labelledby="image-preview-heading"
            class="w-[calc(100%-2rem)] max-w-3xl">
        <div class="flex items-center justify-between border-b px-5 py-4" style="border-color: var(--border);">
            <h2 id="image-preview-heading" class="text-lg">Image preview</h2>
            <button type="button"
                    data-close-dialog="image-preview-dialog"
                    class="btn-icon"
                    aria-label="Close image preview"
                    title="Close">
                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                    <path d="M6 6l12 12M18 6 6 18"></path>
                </svg>
            </button>
        </div>
        <div class="grid place-items-center p-4" style="background: var(--surface-2);">
            <img id="image-preview-source"
                 src=""
                 alt=""
                 class="max-h-[70dvh] max-w-full rounded-lg object-contain">
        </div>
    </dialog>

    <script>
        const editDialog = document.getElementById('edit-task-dialog');
        const editForm = document.getElementById('edit-task-form');
        const editTitle = document.getElementById('edit-task-title');
        const editDescription = document.getElementById('edit-task-description');
        const editCategory = document.getElementById('edit-task-category');
        const confirmationDialog = document.getElementById('confirmation-dialog');
        const confirmationHeading = document.getElementById('confirmation-heading');
        const confirmationMessage = document.getElementById('confirmation-message');
        const confirmButton = document.getElementById('confirm-action');
        let pendingForm = null;

        const imagePreviewDialog = document.getElementById('image-preview-dialog');
        const imagePreviewSource = document.getElementById('image-preview-source');

        document.querySelectorAll('[data-image-preview]').forEach((button) => {
            button.addEventListener('click', () => {
                imagePreviewSource.src = button.dataset.imageSrc;
                imagePreviewSource.alt = button.dataset.imageAlt;
                imagePreviewDialog.showModal();
            });
        });

        document.querySelectorAll('[data-edit-task]').forEach((button) => {
            button.addEventListener('click', () => {
                editForm.action = button.dataset.updateUrl;
                editTitle.value = button.dataset.taskTitle;
                editDescription.value = button.dataset.taskDescription;
                editCategory.value = button.dataset.taskCategoryId || '';
                document.getElementById('edit-task-id').value = button.dataset.taskId;
                editDialog.showModal();
            });
        });

        document.querySelectorAll('form[data-confirmation]').forEach((form) => {
            form.addEventListener('submit', (event) => {
                event.preventDefault();

                if (!form.reportValidity()) {
                    return;
                }

                pendingForm = form;
                confirmationHeading.textContent = form.dataset.confirmationTitle || 'Please confirm';
                confirmationMessage.textContent = form.dataset.confirmationMessage || 'Are you sure?';
                confirmButton.textContent = form.dataset.confirmationTitle === 'Delete task' ? 'Delete' : 'Confirm';
                confirmationDialog.showModal();
            });
        });

        document.querySelectorAll('[data-close-dialog]').forEach((button) => {
            button.addEventListener('click', () => {
                document.getElementById(button.dataset.closeDialog).close();
            });
        });

        confirmButton.addEventListener('click', () => {
            if (pendingForm) {
                const form = pendingForm;
                pendingForm = null;
                confirmationDialog.close();
                form.submit();
            }
        });

        const reopenTaskId = editDialog.dataset.reopenTaskId;

        if (reopenTaskId) {
            const editButton = [...document.querySelectorAll('[data-edit-task]')]
                .find((button) => button.dataset.taskId === reopenTaskId);

            if (editButton) {
                editButton.click();
                editTitle.value = editDialog.dataset.restoreTitle;
                editDescription.value = editDialog.dataset.restoreDescription;
                editCategory.value = editDialog.dataset.restoreCategory;
            }
        }
    </script>
</x-layout>
