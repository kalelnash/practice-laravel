<x-layout>
    <x-slot:title>Tasks</x-slot>

    <section class="mb-10 flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
        <div class="max-w-2xl">
            <span class="mb-4 inline-flex items-center gap-2 rounded-full border border-cyan-300/20 bg-cyan-300/10 px-3 py-1.5 text-xs font-semibold tracking-wide text-cyan-200">
                <span class="size-1.5 rounded-full bg-cyan-300"></span>
                YOUR PERSONAL TASK SPACE
            </span>
            <h1 class="text-4xl font-semibold tracking-tight text-white sm:text-5xl">
                Make room for<br class="hidden sm:block"> what matters.
            </h1>
            <p class="mt-4 max-w-xl text-base leading-7 text-slate-400">
                Keep your next steps in sight. A clear list makes it easier to focus on one thing at a time.
            </p>
        </div>
        <div class="rounded-2xl border border-white/10 bg-white/[0.04] px-5 py-4 shadow-xl shadow-black/10">
            <p class="text-xs font-medium uppercase tracking-widest text-slate-500">On your list</p>
            <p class="mt-1 text-3xl font-semibold text-white">
                {{ $tasks->total() }}
                <span class="text-sm font-normal text-slate-400">{{ \Illuminate\Support\Str::plural('task', $tasks->total()) }}</span>
            </p>
        </div>
    </section>

    @if (session('success'))
        <div role="status" class="mb-5 flex items-center gap-3 rounded-2xl border border-emerald-300/20 bg-emerald-300/10 px-4 py-3 text-sm text-emerald-100">
            <span class="grid size-7 shrink-0 place-items-center rounded-full bg-emerald-300/15 text-emerald-200">
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                    <path d="m5 12 4 4L19 6"></path>
                </svg>
            </span>
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div role="alert" class="mb-5 rounded-2xl border border-amber-300/20 bg-amber-300/10 px-4 py-3 text-sm text-amber-100">
            {{ session('error') }}
        </div>
    @endif

    <section class="mb-10 rounded-3xl border border-white/10 bg-slate-900/80 p-5 shadow-2xl shadow-black/20 sm:p-7">
        <div class="mb-5">
            <h2 class="text-lg font-semibold text-white">Add something to your list</h2>
            <p class="mt-1 text-sm text-slate-400">Start with one small next step.</p>
        </div>
        <form method="POST" action="{{ route('tasks.store') }}" class="grid gap-3 sm:grid-cols-[1fr_1.2fr_auto]">
            @csrf
            <div>
                <label for="new-task-title" class="sr-only">Task title</label>
                <input id="new-task-title" name="title" type="text" required maxlength="100"
                       value="{{ old('_form') === 'edit' ? '' : old('title') }}" placeholder="What needs doing?"
                       class="w-full rounded-xl border border-white/10 bg-slate-950/70 px-4 py-3 text-sm text-white outline-none transition placeholder:text-slate-500 focus:border-cyan-300/50 focus:ring-4 focus:ring-cyan-300/10">
                @if (old('_form') !== 'edit')
                    @error('title')
                        <p class="mt-2 text-sm text-rose-300">{{ $message }}</p>
                    @enderror
                @endif
            </div>
            <div>
                <label for="new-task-description" class="sr-only">Task description</label>
                <input id="new-task-description" name="description" type="text" maxlength="255"
                       value="{{ old('_form') === 'edit' ? '' : old('description') }}" placeholder="Add a note (optional)"
                       class="w-full rounded-xl border border-white/10 bg-slate-950/70 px-4 py-3 text-sm text-white outline-none transition placeholder:text-slate-500 focus:border-cyan-300/50 focus:ring-4 focus:ring-cyan-300/10">
                @if (old('_form') !== 'edit')
                    @error('description')
                        <p class="mt-2 text-sm text-rose-300">{{ $message }}</p>
                    @enderror
                @endif
            </div>
            <button type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-cyan-300 to-teal-300 px-5 py-3 text-sm font-bold text-slate-950 shadow-lg shadow-cyan-950/30 transition hover:-translate-y-0.5 hover:shadow-cyan-900/30 focus:outline-none focus:ring-4 focus:ring-cyan-200/30">
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                    <path d="M12 5v14M5 12h14"></path>
                </svg>
                Add task
            </button>
        </form>
    </section>

    <section>
        <div class="mb-4 flex items-center justify-between gap-4">
            <div>
                <h2 class="text-xl font-semibold text-white">Your tasks</h2>
                <p class="mt-1 text-sm text-slate-500">One step at a time.</p>
            </div>
            @if ($tasks->count() > 0)
                <span class="rounded-full border border-white/10 bg-white/[0.04] px-3 py-1.5 text-xs font-medium text-slate-400">
                    {{ $tasks->count() }} shown
                </span>
            @endif
        </div>

        <ul class="space-y-3">
            @forelse ($tasks as $task)
                <li class="group flex flex-col gap-4 rounded-2xl border border-white/[0.08] bg-slate-900/70 p-4 shadow-lg shadow-black/10 transition hover:border-cyan-200/20 hover:bg-slate-900 sm:flex-row sm:items-center sm:justify-between sm:p-5">
                    <div class="flex min-w-0 items-start gap-4">
                        <span class="mt-1 grid size-10 shrink-0 place-items-center rounded-xl {{ $task->is_done ? 'bg-emerald-300/10 text-emerald-200' : 'bg-cyan-300/10 text-cyan-200' }}">
                            @if ($task->is_done)
                                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                    <path d="m5 12 4 4L19 6"></path>
                                </svg>
                            @else
                                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <circle cx="12" cy="12" r="8"></circle>
                                </svg>
                            @endif
                        </span>
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="break-words font-medium text-white">{{ $task->title }}</h3>
                                <span class="rounded-full px-2 py-0.5 text-[11px] font-semibold {{ $task->is_done ? 'bg-emerald-300/10 text-emerald-200' : 'bg-slate-700/70 text-slate-300' }}">
                                    {{ $task->is_done ? 'Done' : 'Pending' }}
                                </span>
                            </div>
                            @if ($task->description)
                                <p class="mt-1.5 break-words text-sm leading-6 text-slate-400">{{ $task->description }}</p>
                            @endif
                            <p class="mt-2 text-xs text-slate-600">Added {{ $task->created_at->format('M j, Y') }}</p>
                        </div>
                    </div>

                    <div class="flex shrink-0 items-center gap-2 border-t border-white/[0.06] pt-3 sm:border-0 sm:pt-0">
                        <button type="button"
                                data-edit-task
                                data-task-id="{{ $task->id }}"
                                data-task-title="{{ $task->title }}"
                                data-task-description="{{ $task->description }}"
                                data-update-url="{{ route('tasks.update', ['task' => $task]) }}"
                                class="inline-flex items-center gap-2 rounded-lg border border-white/10 bg-white/[0.04] px-3 py-2 text-sm font-medium text-slate-300 transition hover:border-cyan-200/30 hover:bg-cyan-200/10 hover:text-cyan-100 focus:outline-none focus:ring-4 focus:ring-cyan-200/10">
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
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
                                    class="inline-flex items-center gap-2 rounded-lg border border-rose-300/10 bg-rose-300/[0.04] px-3 py-2 text-sm font-medium text-rose-200/80 transition hover:border-rose-300/30 hover:bg-rose-300/10 hover:text-rose-100 focus:outline-none focus:ring-4 focus:ring-rose-200/10">
                                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path d="M3 6h18M8 6V4h8v2m3 0-1 14H6L5 6m4 4v6m6-6v6"></path>
                                </svg>
                                Delete
                            </button>
                        </form>
                    </div>
                </li>
            @empty
                <li class="rounded-3xl border border-dashed border-white/10 bg-white/[0.02] px-6 py-14 text-center">
                    <span class="mx-auto grid size-14 place-items-center rounded-2xl bg-cyan-300/10 text-cyan-200">
                        <svg class="size-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                            <path d="M8 6h13M8 12h13M8 18h13"></path>
                            <path d="M3 6h.01M3 12h.01M3 18h.01"></path>
                        </svg>
                    </span>
                    <h3 class="mt-4 text-base font-semibold text-white">A fresh start</h3>
                    <p class="mt-1 text-sm text-slate-400">Add your first task above and take it from there.</p>
                </li>
            @endforelse
        </ul>

        @if ($tasks->hasPages())
            <div class="mt-6 rounded-2xl border border-white/[0.08] bg-slate-900/70 p-3">
                {{ $tasks->links() }}
            </div>
        @endif
    </section>

    <dialog id="edit-task-dialog"
            data-reopen-task-id="{{ old('_form') === 'edit' ? old('_task_id') : '' }}"
            data-restore-title="{{ old('_form') === 'edit' ? old('title') : '' }}"
            data-restore-description="{{ old('_form') === 'edit' ? old('description') : '' }}"
            aria-labelledby="edit-task-heading"
            class="m-auto w-[calc(100%-2rem)] max-w-lg rounded-3xl border border-white/10 bg-slate-900 p-0 text-slate-100 shadow-2xl shadow-black/50 backdrop:bg-slate-950/80 backdrop:backdrop-blur-sm">
        <div class="border-b border-white/10 px-6 py-5">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-cyan-200">A small adjustment</p>
            <h2 id="edit-task-heading" class="mt-2 text-2xl font-semibold text-white">Edit task</h2>
            <p class="mt-1 text-sm text-slate-400">Update the details and keep moving forward.</p>
        </div>
        <form id="edit-task-form" method="POST" action="" data-confirmation
              data-confirmation-message="Save these task changes?">
            @csrf
            @method('PUT')
            <input id="edit-task-form-context" type="hidden" name="_form" value="edit">
            <input id="edit-task-id" type="hidden" name="_task_id" value="">

            <div class="space-y-4 px-6 py-5">
                <div>
                    <label for="edit-task-title" class="mb-2 block text-sm font-medium text-slate-200">Task title</label>
                    <input id="edit-task-title" name="title" type="text" required maxlength="100"
                           class="w-full rounded-xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white outline-none transition focus:border-cyan-300/50 focus:ring-4 focus:ring-cyan-300/10">
                    @if ($errors->any() && old('_form') === 'edit')
                        @error('title')
                            <p class="mt-2 text-sm text-rose-300">{{ $message }}</p>
                        @enderror
                    @endif
                </div>
                <div>
                    <label for="edit-task-description" class="mb-2 block text-sm font-medium text-slate-200">Description <span class="font-normal text-slate-500">· optional</span></label>
                    <textarea id="edit-task-description" name="description" rows="3" maxlength="255"
                              class="w-full resize-y rounded-xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white outline-none transition focus:border-cyan-300/50 focus:ring-4 focus:ring-cyan-300/10"></textarea>
                    @if ($errors->any() && old('_form') === 'edit')
                        @error('description')
                            <p class="mt-2 text-sm text-rose-300">{{ $message }}</p>
                        @enderror
                    @endif
                </div>
            </div>
            <div class="flex flex-col-reverse gap-2 border-t border-white/10 bg-white/[0.02] px-6 py-4 sm:flex-row sm:justify-end">
                <button type="button" data-close-dialog="edit-task-dialog"
                        class="rounded-xl border border-white/10 px-4 py-2.5 text-sm font-semibold text-slate-300 transition hover:bg-white/5">
                    Cancel
                </button>
                <button type="submit"
                        class="rounded-xl bg-gradient-to-r from-cyan-300 to-teal-300 px-5 py-2.5 text-sm font-bold text-slate-950 transition hover:brightness-105 focus:outline-none focus:ring-4 focus:ring-cyan-200/30">
                    Save changes
                </button>
            </div>
        </form>
    </dialog>

    <dialog id="confirmation-dialog"
            aria-labelledby="confirmation-heading"
            class="m-auto w-[calc(100%-2rem)] max-w-md rounded-3xl border border-white/10 bg-slate-900 p-0 text-slate-100 shadow-2xl shadow-black/50 backdrop:bg-slate-950/80 backdrop:backdrop-blur-sm">
        <div class="p-6">
            <span class="grid size-12 place-items-center rounded-2xl bg-amber-300/10 text-amber-200">
                <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path d="M12 9v4m0 4h.01M10.3 3.9 2.8 17a2 2 0 0 0 1.7 3h15a2 2 0 0 0 1.7-3l-7.5-13.1a2 2 0 0 0-3.4 0Z"></path>
                </svg>
            </span>
            <h2 id="confirmation-heading" class="mt-4 text-xl font-semibold text-white">Are you sure?</h2>
            <p id="confirmation-message" class="mt-2 text-sm leading-6 text-slate-400"></p>
        </div>
        <div class="flex flex-col-reverse gap-2 border-t border-white/10 bg-white/[0.02] px-6 py-4 sm:flex-row sm:justify-end">
            <button type="button" data-close-dialog="confirmation-dialog"
                    class="rounded-xl border border-white/10 px-4 py-2.5 text-sm font-semibold text-slate-300 transition hover:bg-white/5">
                Cancel
            </button>
            <button id="confirm-action" type="button"
                    class="rounded-xl bg-amber-300 px-4 py-2.5 text-sm font-bold text-slate-950 transition hover:bg-amber-200 focus:outline-none focus:ring-4 focus:ring-amber-200/30">
                Confirm
            </button>
        </div>
    </dialog>

    <script>
        const editDialog = document.getElementById('edit-task-dialog');
        const editForm = document.getElementById('edit-task-form');
        const editTitle = document.getElementById('edit-task-title');
        const editDescription = document.getElementById('edit-task-description');
        const confirmationDialog = document.getElementById('confirmation-dialog');
        const confirmationMessage = document.getElementById('confirmation-message');
        let pendingForm = null;

        document.querySelectorAll('[data-edit-task]').forEach((button) => {
            button.addEventListener('click', () => {
                editForm.action = button.dataset.updateUrl;
                editTitle.value = button.dataset.taskTitle;
                editDescription.value = button.dataset.taskDescription;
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
            }
        }
    </script>
</x-layout>
