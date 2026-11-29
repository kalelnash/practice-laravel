<x-layout>
    <x-slot:title>Edit task</x-slot>

    <h1 class="mb-4 text-2xl font-bold text-white">Edit task</h1>

    <form id="standalone-edit-form" method="POST" action="{{ route('tasks.update', ['task' => $task]) }}" class="space-y-4 rounded-3xl border border-white/10 bg-slate-900/80 p-6 shadow-2xl shadow-black/20">
        @csrf
        @method('PUT')

        <div>
            <label for="title" class="mb-1 block text-sm font-medium text-slate-200">Title</label>
            <input id="title" name="title" type="text" value="{{ old('title', $task->title) }}"
                   class="w-full rounded-xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white outline-none focus:border-cyan-300/50 focus:ring-4 focus:ring-cyan-300/10">
            @error('title')
                <p class="mt-1 text-sm text-rose-300">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="description" class="mb-1 block text-sm font-medium text-slate-200">Description</label>
            <textarea id="description" name="description" rows="3"
                      class="w-full rounded-xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white outline-none focus:border-cyan-300/50 focus:ring-4 focus:ring-cyan-300/10">{{ old('description', $task->description) }}</textarea>
            @error('description')
                <p class="mt-1 text-sm text-rose-300">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center gap-3">
            <button type="submit"
                    class="rounded-xl bg-gradient-to-r from-cyan-300 to-teal-300 px-5 py-2.5 text-sm font-bold text-slate-950 hover:brightness-105">Save changes</button>
            <a href="{{ route('tasks.index') }}" class="text-sm text-slate-400 hover:text-slate-200">Cancel</a>
        </div>
    </form>

    <dialog id="standalone-confirmation-dialog"
            aria-labelledby="standalone-confirmation-heading"
            class="m-auto w-[calc(100%-2rem)] max-w-md rounded-3xl border border-white/10 bg-slate-900 p-0 text-slate-100 shadow-2xl shadow-black/50 backdrop:bg-slate-950/80 backdrop:backdrop-blur-sm">
        <div class="p-6">
            <h2 id="standalone-confirmation-heading" class="text-xl font-semibold text-white">Save these changes?</h2>
            <p class="mt-2 text-sm leading-6 text-slate-400">Your task will be updated with the information above.</p>
        </div>
        <div class="flex flex-col-reverse gap-2 border-t border-white/10 bg-white/[0.02] px-6 py-4 sm:flex-row sm:justify-end">
            <button id="cancel-standalone-save" type="button"
                    class="rounded-xl border border-white/10 px-4 py-2.5 text-sm font-semibold text-slate-300 transition hover:bg-white/5">
                Keep editing
            </button>
            <button id="confirm-standalone-save" type="button"
                    class="rounded-xl bg-gradient-to-r from-cyan-300 to-teal-300 px-4 py-2.5 text-sm font-bold text-slate-950 transition hover:brightness-105">
                Save changes
            </button>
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