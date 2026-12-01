<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#fafaf8">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <title>{{ $title ?? 'Daylight' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <script>
        (function () {
            var theme = localStorage.getItem('theme');
            if (theme === 'dark') {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style>
        :root {
            --bg: #fafaf8;
            --surface: #ffffff;
            --surface-2: #efeee9;
            --border: #ddd9cd;
            --border-strong: #c9c4b4;
            --text: #1c1b17;
            --muted: #737066;
            --faint: #a6a294;
            --accent: #b45309;
            --accent-soft: #f6ecdc;
            --accent-ink: #ffffff;
            --accent-ring: rgba(180, 83, 9, 0.18);
            --danger: #b3402f;
            --danger-soft: #f8ece9;
            --success: #3e7d54;
            --success-soft: #e9f1ea;
            --warning: #8a6414;
            --warning-soft: #f5efdd;
            --shadow: 0 1px 2px rgba(28, 27, 23, 0.05);
            color-scheme: light;
        }

        .dark {
            --bg: #141311;
            --surface: #201e1a;
            --surface-2: #2a2823;
            --border: #37342c;
            --border-strong: #4a463b;
            --text: #ecebe6;
            --muted: #a09d92;
            --faint: #6e6b61;
            --accent: #e09a4a;
            --accent-soft: rgba(224, 154, 74, 0.14);
            --accent-ink: #1c130a;
            --accent-ring: rgba(224, 154, 74, 0.28);
            --danger: #e08a7a;
            --danger-soft: rgba(224, 138, 122, 0.13);
            --success: #7cc493;
            --success-soft: rgba(124, 196, 147, 0.12);
            --warning: #d9b56a;
            --warning-soft: rgba(217, 181, 106, 0.12);
            --shadow: 0 1px 2px rgba(0, 0, 0, 0.4);
            color-scheme: dark;
        }

        body {
            background-color: var(--bg);
            color: var(--text);
            font-family: 'Inter', ui-sans-serif, system-ui, -apple-system, sans-serif;
            font-size: 15px;
        }

        h1, h2, h3, .brand {
            font-family: 'Fraunces', Georgia, 'Times New Roman', serif;
            font-weight: 500;
            letter-spacing: -0.01em;
        }

        ::selection {
            background: var(--accent-soft);
        }

        .panel {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 14px;
            box-shadow: var(--shadow);
        }

        .progress-track {
            height: 6px;
            border-radius: 9999px;
            background: var(--surface-2);
            border: 1px solid var(--border);
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            border-radius: 9999px;
            background: var(--accent);
            transition: width 0.4s ease;
        }

        .input {
            width: 100%;
            border-radius: 10px;
            border: 1px solid var(--border);
            background: var(--bg);
            padding: 0.7rem 0.9rem;
            font-size: 0.875rem;
            color: var(--text);
            outline: none;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .input::placeholder {
            color: var(--faint);
        }

        .input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px var(--accent-ring);
            background: var(--surface);
        }

        textarea.input {
            resize: vertical;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            border-radius: 10px;
            padding: 0.65rem 1.1rem;
            font-size: 0.85rem;
            font-weight: 500;
            line-height: 1;
            transition: background 0.15s ease, color 0.15s ease, border-color 0.15s ease, opacity 0.15s ease;
            cursor: pointer;
            border: 1px solid transparent;
            white-space: nowrap;
        }

        .btn:focus-visible {
            outline: none;
            box-shadow: 0 0 0 3px var(--accent-ring);
        }

        .btn-primary {
            background: var(--text);
            color: var(--bg);
        }

        .btn-primary:hover {
            opacity: 0.85;
        }

        .btn-ghost {
            border-color: var(--border);
            background: transparent;
            color: var(--muted);
        }

        .btn-ghost:hover {
            color: var(--text);
            border-color: var(--faint);
        }

        .btn-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 2.1rem;
            height: 2.1rem;
            border-radius: 8px;
            color: var(--faint);
            transition: color 0.15s ease, background 0.15s ease;
            cursor: pointer;
        }

        .btn-icon:hover {
            color: var(--text);
            background: var(--surface-2);
        }

        .btn-icon-danger:hover {
            color: var(--danger);
            background: var(--danger-soft);
        }

        .badge {
            display: inline-flex;
            align-items: center;
            border-radius: 9999px;
            padding: 0.15rem 0.6rem;
            font-size: 0.7rem;
            font-weight: 500;
            letter-spacing: 0.02em;
        }

        .badge-done {
            background: var(--success-soft);
            color: var(--success);
        }

        .badge-pending {
            border: 1px solid var(--border);
            color: var(--muted);
        }

        .notice {
            display: flex;
            align-items: center;
            gap: 0.7rem;
            border-radius: 10px;
            border: 1px solid;
            padding: 0.75rem 0.95rem;
            font-size: 0.85rem;
        }

        .notice-success {
            background: var(--success-soft);
            border-color: color-mix(in srgb, var(--success) 30%, transparent);
            color: var(--success);
        }

        .notice-error {
            background: var(--warning-soft);
            border-color: color-mix(in srgb, var(--warning) 35%, transparent);
            color: var(--warning);
        }

        .task-row {
            display: flex;
            align-items: flex-start;
            gap: 0.9rem;
            padding: 1rem 0.6rem;
            border-bottom: 1px solid var(--border);
            border-radius: 10px;
            transition: background 0.15s ease;
        }

        .task-row:last-child {
            border-bottom: none;
        }

        .task-row:hover {
            background: var(--surface-2);
        }

        dialog {
            background: var(--surface);
            color: var(--text);
            border: 1px solid var(--border);
            border-radius: 14px;
            box-shadow: 0 24px 60px -20px rgba(0, 0, 0, 0.35);
            padding: 0;
        }

        dialog[open] {
            position: fixed;
            inset: 0;
            margin: auto;
            max-height: calc(100dvh - 2.5rem);
            overflow-y: auto;
            height: fit-content;
        }

        dialog::backdrop {
            background: rgba(15, 13, 10, 0.45);
            backdrop-filter: blur(4px);
        }
    </style>
</head>
<body class="min-h-screen font-sans antialiased">
    <header class="sticky top-0 z-20 border-b backdrop-blur-md" style="border-color: var(--border); background: color-mix(in srgb, var(--bg) 85%, transparent);">
        <div class="mx-auto flex max-w-2xl items-center justify-between px-5 py-3.5">
            <a href="{{ route('tasks.index') }}" class="brand text-lg font-semibold tracking-tight">
                Daylight<span style="color: var(--accent);">.</span>
            </a>
            <div class="flex items-center gap-3">
                <nav class="flex items-center gap-3 text-sm">
                    @auth
                        <span class="hidden sm:inline" style="color: var(--muted);">Hi, {{ auth()->user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="btn btn-ghost">Logout</button>
                        </form>
                    @endauth
                    @guest
                        <a href="{{ route('login') }}" class="text-sm" style="color: var(--muted);">Login</a>
                    @endguest
                </nav>
                <button type="button" id="theme-toggle" aria-label="Toggle dark mode" title="Toggle theme" class="btn-icon" style="width: 2.25rem; height: 2.25rem;">
                    <svg data-theme-icon="light" width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round">
                        <circle cx="8" cy="8" r="3" />
                        <path d="M8 1.5v1.5M8 13v1.5M1.5 8H3M13 8h1.5M3.4 3.4l1 1M11.6 11.6l1 1M12.6 3.4l-1 1M4.4 11.6l-1 1" />
                    </svg>
                    <svg data-theme-icon="dark" class="hidden" width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M13.5 9.5A5.5 5.5 0 016.5 2.5a5.5 5.5 0 107 7z" />
                    </svg>
                </button>
            </div>
        </div>
    </header>

    <main class="relative mx-auto max-w-5xl px-5 pb-20 pt-10">
        {{ $slot }}
    </main>

    <script>
        (function () {
            var meta = document.querySelector('meta[name="theme-color"]');
            var toggle = document.getElementById('theme-toggle');
            var icons = document.querySelectorAll('[data-theme-icon]');
            var themeColors = { light: '#fafaf8', dark: '#141311' };

            function applyTheme(theme) {
                document.documentElement.classList.toggle('dark', theme === 'dark');
                localStorage.setItem('theme', theme);
                if (meta) {
                    meta.setAttribute('content', themeColors[theme]);
                }
                icons.forEach(function (icon) {
                    icon.classList.toggle('hidden', icon.dataset.themeIcon !== theme);
                });
            }

            toggle.addEventListener('click', function () {
                var current = document.documentElement.classList.contains('dark') ? 'dark' : 'light';
                applyTheme(current === 'dark' ? 'light' : 'dark');
            });

            applyTheme(localStorage.getItem('theme') === 'dark' ? 'dark' : 'light');
        })();
    </script>
</body>
</html>
