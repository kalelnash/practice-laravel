<x-layout>
    <x-slot:title>Tasks</x-slot>

    @php
        $percentDone = $totalTasks > 0 ? (int) round(($doneTasks / $totalTasks) * 100) : 0;
    @endphp

    <div class="grid gap-10 lg:grid-cols-[minmax(0,1fr)_300px]">
        <div>
            <div class="mb-8">
                <h1 class="text-4xl font-medium">Today</h1>
                <p class="mt-2 text-[15px]" style="color: var(--muted);">
                    {{ $totalTasks }} {{ \Illuminate\Support\Str::plural('task', $totalTasks) }} on your list
                </p>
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

            <form method="POST" action="{{ route('tasks.store') }}" class="panel mb-8 p-4 sm:p-5">
                @csrf
                <div class="grid gap-3 sm:grid-cols-[1fr_1.2fr_1fr_auto]">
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
                    <button type="submit" class="btn btn-primary">
                        Add
                    </button>
                </div>
            </form>

            <section>
                <div class="mb-2 flex items-baseline justify-between">
                    <h2 class="text-lg font-medium" style="color: var(--muted);">Tasks</h2>
                    @if ($tasks->count() > 0)
                        <span class="text-xs" style="color: var(--faint);">{{ $tasks->count() }} shown</span>
                    @endif
                </div>

                <ul>
                    @forelse ($tasks as $task)
                        <li class="task-row group" style="{{ $task->is_done ? 'opacity: 0.55;' : '' }}">
                            <form method="POST" action="{{ route('tasks.toggle-completion', ['task' => $task]) }}" class="shrink-0">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                        class="mt-0.5 grid size-5 place-items-center rounded-md border transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-700"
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
                                    <h3 class="break-words text-[15px] font-medium leading-snug {{ $task->is_done ? 'line-through' : '' }}" style="{{ $task->is_done ? 'color: var(--faint);' : '' }}">{{ $task->title }}</h3>
                                    <span class="badge {{ $task->is_done ? 'badge-done' : 'badge-pending' }}">
                                        {{ $task->is_done ? 'Done' : 'Pending' }}
                                    </span>
                                    <span class="ml-2 rounded bg-slate-700 px-2 py-0.5 text-xs text-sky-300">
                                        {{ $task->category->name ?? 'No category' }}
                                    </span>
                                </div>
                                @if ($task->description)
                                    <p class="mt-1 break-words text-sm leading-6" style="color: var(--muted);">{{ $task->description }}</p>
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
                            <p class="text-[15px] font-medium" style="color: var(--muted);">Nothing here yet.</p>
                            <p class="mt-1 text-sm" style="color: var(--faint);">Add your first task above.</p>
                        </li>
                    @endforelse
                </ul>

                @if ($tasks->hasPages())
                    <div class="mt-4">
                        {{ $tasks->links() }}
                    </div>
                @endif
            </section>
        </div>

        <aside class="space-y-4 lg:sticky lg:top-20 lg:self-start">
            <div class="panel p-5">
                <p class="text-xs font-medium uppercase tracking-[0.14em]" style="color: var(--faint);">Progress</p>
                <p class="mt-2 text-4xl font-medium" style="font-family: 'Fraunces', Georgia, serif;">
                    {{ $doneTasks }}<span style="color: var(--faint); font-size: 1.25rem;">/{{ $totalTasks }}</span>
                </p>
                <div class="progress-track mt-3">
                    <div class="progress-fill" style="width: {{ $percentDone }}%;"></div>
                </div>
                <p class="mt-2.5 text-xs" style="color: var(--muted);">
                    {{ $percentDone }}% complete · {{ $totalTasks - $doneTasks }} remaining
                </p>
            </div>

            <div class="panel p-5">
                <p class="text-xs font-medium uppercase tracking-[0.14em]" style="color: var(--faint);">Up next</p>
                @if ($upNext)
                    <p class="mt-2.5 text-[15px] font-medium leading-snug">{{ $upNext->title }}</p>
                    @if ($upNext->description)
                        <p class="mt-1 line-clamp-2 text-sm leading-6" style="color: var(--muted);">{{ $upNext->description }}</p>
                    @endif
                    <p class="mt-2.5 text-xs" style="color: var(--faint);">Added {{ $upNext->created_at->format('M j, Y') }}</p>
                @else
                    <p class="mt-2.5 text-sm" style="color: var(--muted);">All caught up — nothing pending.</p>
                @endif
            </div>

            @if ($tasks->isNotEmpty())
                @php $latest = $tasks->first(); @endphp
                <div class="panel p-5">
                    <p class="text-xs font-medium uppercase tracking-[0.14em]" style="color: var(--faint);">Latest added</p>
                    <p class="mt-2.5 text-[15px] font-medium leading-snug">{{ $latest->title }}</p>
                    <p class="mt-1 text-xs" style="color: var(--muted);">{{ $latest->created_at->diffForHumans() }}</p>
                </div>
            @endif
        </aside>
    </div>

    <dialog id="edit-task-dialog"
            data-reopen-task-id="{{ old('_form') === 'edit' ? old('_task_id') : '' }}"
            data-restore-title="{{ old('_form') === 'edit' ? old('title') : '' }}"
            data-restore-description="{{ old('_form') === 'edit' ? old('description') : '' }}"
            data-restore-category="{{ old('_form') === 'edit' ? old('category_id') : '' }}"
            aria-labelledby="edit-task-heading"
            class="w-[calc(100%-2rem)] max-w-lg">
        <div class="border-b px-6 py-5" style="border-color: var(--border);">
            <h2 id="edit-task-heading" class="text-xl font-medium">Edit task</h2>
        </div>
        <form id="edit-task-form" method="POST" action="" data-confirmation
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
            <h2 id="confirmation-heading" class="text-lg font-medium">Delete this task?</h2>
            <p id="confirmation-message" class="mt-2 text-sm leading-6" style="color: var(--muted);"></p>
        </div>
        <div class="flex flex-col-reverse gap-2 border-t px-6 py-4 sm:flex-row sm:justify-end" style="border-color: var(--border); background: var(--surface-2);">
            <button type="button" data-close-dialog="confirmation-dialog" class="btn btn-ghost">Cancel</button>
            <button id="confirm-action" type="button" class="btn" style="background: var(--danger); color: #fff;">Delete</button>
        </div>
    </dialog>

    <script>
        const editDialog = document.getElementById('edit-task-dialog');
        const editForm = document.getElementById('edit-task-form');
        const editTitle = document.getElementById('edit-task-title');
        const editDescription = document.getElementById('edit-task-description');
        const editCategory = document.getElementById('edit-task-category');
        const confirmationDialog = document.getElementById('confirmation-dialog');
        const confirmationMessage = document.getElementById('confirmation-message');
        let pendingForm = null;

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
                confirmationMessage.textContent = form.dataset.confirmationMessage;
                confirmationDialog.showModal();
            });
        });

        document.querySelectorAll('[data-close-dialog]').forEach((button) => {
            button.addEventListener('click', () => {
                document.getElementById(button.dataset.closeDialog).close();
            });
        });

        document.getElementById('confirm-action').addEventListener('click', () => {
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
