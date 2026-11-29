<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0b1220">
    <title>{{ $title ?? 'Daylight Tasks' }} · Daylight</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="min-h-screen bg-slate-950 font-sans text-slate-100 antialiased selection:bg-cyan-300/30">
    <div class="pointer-events-none fixed inset-0 overflow-hidden" aria-hidden="true">
        <div class="absolute -left-40 -top-40 size-96 rounded-full bg-cyan-500/10 blur-3xl"></div>
        <div class="absolute -right-40 top-1/3 size-96 rounded-full bg-violet-500/10 blur-3xl"></div>
    </div>

    <nav class="relative border-b border-white/10 bg-slate-950/70 backdrop-blur-xl">
        <div class="mx-auto flex max-w-5xl items-center justify-between px-5 py-4 sm:px-8">
            <a href="{{ route('tasks.index') }}" class="flex items-center gap-3">
                <span class="grid size-10 place-items-center rounded-2xl bg-gradient-to-br from-cyan-300 to-teal-400 text-slate-950 shadow-lg shadow-cyan-950/40">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" aria-hidden="true">
                        <path d="m5 12 4 4L19 6"></path>
                    </svg>
                </span>
                <span>
                    <span class="block text-sm font-bold tracking-wide text-white">Daylight</span>
                    <span class="block text-xs text-slate-400">A little more focus</span>
                </span>
            </a>
            <span class="hidden rounded-full border border-white/10 bg-white/5 px-3 py-1.5 text-xs font-medium text-slate-300 sm:inline-flex">
                Your space to get things done
            </span>
        </div>
    </nav>

    <main class="relative mx-auto max-w-5xl px-5 py-10 sm:px-8 sm:py-14">
        {{ $slot }}
    </main>

    <footer class="relative px-5 pb-8 text-center text-xs text-slate-500">
        Make space for what matters.
    </footer>
</body>
</html>