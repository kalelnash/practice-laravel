<x-layout>
    <x-slot:title>Edit task</x-slot>

    <div class="mx-auto max-w-xl">
    <a href="{{ route('tasks.index') }}" class="mb-8 inline-flex items-center gap-1.5 text-sm transition hover:opacity-70" style="color: var(--muted);">
        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M19 12H5m7-7-7 7 7 7"></path>
        </svg>
        Back
    </a>

    <div class="mt-6">
        <h1 class="text-3xl font-medium tracking-tight">Edit task</h1>
    </div>

    <form id="standalone-edit-form" method="POST" action="{{ route('tasks.update', ['task' => $task]) }}" class="panel mt-6 max-w-xl space-y-5 p-6">
        @csrf
        @method('PUT')

        <div>
            <label for="title" class="mb-1.5 block text-sm font-medium">Title</label>
            <input id="title" name="title" type="text" value="{{ old('title', $task->title) }}"
                   class="input" required maxlength="100">
            @error('title')
                <p class="mt-1.5 text-xs" style="color: var(--danger);">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="description" class="mb-1.5 block text-sm font-medium">Description <span class="font-normal" style="color: var(--faint);">· optional</span></label>
            <textarea id="description" name="description" rows="4" maxlength="255"
                      class="input">{{ old('description', $task->description) }}</textarea>
            @error('description')
                <p class="mt-1.5 text-xs" style="color: var(--danger);">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="category_id" class="mb-1.5 block text-sm font-medium">Category</label>
            <select id="category_id" name="category_id" class="input">
                <option value="" @selected(old('category_id', $task->category_id) === null)>No category</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}"
                            @selected((string) old('category_id', $task->category_id) === (string) $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
                <p class="mt-1.5 text-xs" style="color: var(--danger);">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center gap-2 border-t pt-5" style="border-color: var(--border);">
            <button type="submit" class="btn btn-primary">Save changes</button>
            <a href="{{ route('tasks.index') }}" class="btn btn-ghost">Cancel</a>
        </div>
    </form>
    </div>

    <dialog id="standalone-confirmation-dialog"
            aria-labelledby="standalone-confirmation-heading"
            class="w-[calc(100%-2rem)] max-w-md">
        <div class="p-6">
            <h2 id="standalone-confirmation-heading" class="text-lg font-medium">Save these changes?</h2>
            <p class="mt-2 text-sm leading-6" style="color: var(--muted);">Your task will be updated with the information above.</p>
        </div>
        <div class="flex flex-col-reverse gap-2 border-t px-6 py-4 sm:flex-row sm:justify-end" style="border-color: var(--border); background: var(--surface-2);">
            <button id="cancel-standalone-save" type="button" class="btn btn-ghost">Keep editing</button>
            <button id="confirm-standalone-save" type="button" class="btn btn-primary">Save changes</button>
        </div>
    </dialog>

    <script>
        const editForm = document.getElementById('standalone-edit-form');
        const confirmationDialog = document.getElementById('standalone-confirmation-dialog');

        editForm.addEventListener('submit', (event) => {
            event.preventDefault();

            if (editForm.reportValidity()) {
                confirmationDialog.showModal();
            }
        });

        document.getElementById('cancel-standalone-save').addEventListener('click', () => {
            confirmationDialog.close();
        });

        document.getElementById('confirm-standalone-save').addEventListener('click', () => {
            editForm.submit();
        });
    </script>
</x-layout>
