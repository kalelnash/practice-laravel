<x-layout>
    <x-slot:title>{{ $task->title }}</x-slot>

    <div class="mx-auto max-w-xl">
    <a href="{{ route('tasks.index') }}" class="mb-8 inline-flex items-center gap-1.5 text-sm transition hover:opacity-70" style="color: var(--muted);">
        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M19 12H5m7-7-7 7 7 7"></path>
        </svg>
        Back
    </a>

    <article class="max-w-xl">
        <div class="flex flex-wrap items-center gap-3">
            <h1 class="text-3xl font-medium tracking-tight">{{ $task->title }}</h1>
            <span class="badge {{ $task->is_done ? 'badge-done' : 'badge-pending' }}">
                {{ $task->is_done ? 'Done' : 'Pending' }}
            </span>
        </div>

        <div class="mt-6 border-t pt-6" style="border-color: var(--border);">
            @if ($task->description)
                <p class="text-[15px] leading-7" style="color: var(--muted);">{{ $task->description }}</p>
            @else
                <p class="text-sm italic" style="color: var(--faint);">No description.</p>
            @endif
            <p class="mt-6 text-xs" style="color: var(--faint);">Added {{ $task->created_at->format('F j, Y') }}</p>
        </div>

        <div class="mt-8 flex items-center gap-2">
            <a href="{{ route('tasks.edit', ['task' => $task]) }}" class="btn btn-primary">Edit</a>
            <form method="POST" action="{{ route('tasks.destroy', ['task' => $task]) }}" data-confirmation
                  data-confirmation-message="Delete “{{ $task->title }}”? This action cannot be undone.">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-ghost" style="color: var(--danger);">Delete</button>
            </form>
        </div>
    </article>
    </div>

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
        const confirmationDialog = document.getElementById('confirmation-dialog');
        const confirmationMessage = document.getElementById('confirmation-message');
        let pendingForm = null;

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
    </script>
</x-layout>
