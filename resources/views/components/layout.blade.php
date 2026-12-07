<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#e4f1f9">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <title>{{ $title ?? 'Daylight' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Source+Serif+4:opsz,wght@8..60,400;8..60,500;8..60,600;8..60,700&display=swap" rel="stylesheet">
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
            --bg: #e4f1f9;
            --surface: #ffffff;
            --surface-2: #e9f5fb;
            --border: #bfdff0;
            --border-strong: #8fc6de;
            --text: #07273a;
            --muted: #3c5b70;
            --faint: #647f92;
            --accent: #0ebcf2;
            --accent-deep: #0b8fc4;
            --accent-soft: #d8f2fd;
            --accent-ink: #04222e;
            --accent-ring: rgba(14, 188, 242, 0.3);
            --brand-blue: #75b2e0;
            --danger: #c93b3b;
            --danger-soft: #fbeaea;
            --success: #1f8a45;
            --success-soft: #e2f5e9;
            --warning: #8f5c00;
            --warning-soft: #faf0d9;
            --shadow: 0 1px 2px rgba(7, 39, 58, 0.05);
            color-scheme: light;
        }

        .dark {
            --bg: #0a1626;
            --surface: #101f30;
            --surface-2: #17293d;
            --border: #274058;
            --border-strong: #3a5f7d;
            --text: #eaf4fb;
            --muted: #a4bfd2;
            --faint: #6f8ba0;
            --accent: #2fd3f7;
            --accent-deep: #0ebcf2;
            --accent-soft: rgba(47, 211, 247, 0.14);
            --accent-ink: #04222e;
            --accent-ring: rgba(47, 211, 247, 0.3);
            --brand-blue: #4a9fd0;
            --danger: #f08a80;
            --danger-soft: rgba(240, 138, 128, 0.13);
            --success: #4ecb7a;
            --success-soft: rgba(78, 203, 122, 0.12);
            --warning: #e0b96a;
            --warning-soft: rgba(224, 185, 106, 0.12);
            --shadow: 0 1px 2px rgba(0, 0, 0, 0.35);
            color-scheme: dark;
        }

        body {
            background-color: var(--bg);
            color: var(--text);
            font-family: 'Inter', ui-sans-serif, system-ui, -apple-system, sans-serif;
            font-size: 16px;
        }

        h1, h2, h3, .brand {
            font-family: 'Source Serif 4', Georgia, 'Times New Roman', serif;
            font-weight: 600;
            letter-spacing: -0.01em;
        }

        ::selection {
            background: var(--accent-soft);
        }

        input[type="checkbox"] {
            accent-color: var(--accent);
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
            background: linear-gradient(90deg, var(--accent), var(--brand-blue));
            transition: width 0.4s ease;
        }

        .input {
            width: 100%;
            border-radius: 12px;
            border: 1px solid var(--border);
            background: var(--surface);
            padding: 0.8rem 1rem;
            font-size: 1rem;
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

        .file-input {
            width: 100%;
            min-width: 0;
            height: 2.5rem;
            border: 1px solid var(--border);
            border-radius: 12px;
            background: var(--surface);
            color: var(--muted);
            font-size: 0.875rem;
            cursor: pointer;
        }

        .file-input::file-selector-button {
            height: 100%;
            margin-right: 0.65rem;
            border: 0;
            border-right: 1px solid var(--border);
            border-radius: 11px 0 0 11px;
            background: var(--surface-2);
            padding: 0 0.85rem;
            color: var(--text);
            font: inherit;
            font-weight: 600;
            cursor: pointer;
        }

        .file-input:focus-visible {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px var(--accent-ring);
        }

        .task-image {
            width: 8.5rem;
            height: 6rem;
            border: 1px solid var(--border);
            border-radius: 10px;
            object-fit: cover;
            background: var(--surface-2);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            border-radius: 12px;
            padding: 0.75rem 1.2rem;
            font-size: 0.95rem;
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
            background: var(--accent);
            color: var(--accent-ink);
        }

        .btn-primary:hover {
            opacity: 0.9;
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
            padding: 0.2rem 0.65rem;
            font-size: 0.75rem;
            font-weight: 500;
            letter-spacing: 0.02em;
        }

        .badge-accent {
            background: var(--accent-soft);
            color: var(--accent);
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
            padding: 0.8rem 1rem;
            font-size: 0.9rem;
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
            padding: 1.1rem 0.75rem;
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
                        <form method="POST" action="{{ route('logout') }}" class="inline" data-global-confirm
                              data-confirm-title="Log out"
                              data-confirm-message="Are you sure you want to log out?">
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

    <dialog id="global-confirm-dialog"
            aria-labelledby="global-confirm-heading"
            class="w-[calc(100%-2rem)] max-w-md">
        <div class="p-6">
            <h2 id="global-confirm-heading" class="text-xl">Please confirm</h2>
            <p id="global-confirm-message" class="mt-2 text-sm leading-6" style="color: var(--muted);"></p>
        </div>
        <div class="flex flex-col-reverse gap-2 border-t px-6 py-4 sm:flex-row sm:justify-end" style="border-color: var(--border); background: var(--surface-2);">
            <button type="button" data-close-global-confirm class="btn btn-ghost">Cancel</button>
            <button id="global-confirm-action" type="button" class="btn" style="background: var(--danger); color: #fff;">Confirm</button>
        </div>
    </dialog>

    <script>
        (function () {
            var meta = document.querySelector('meta[name="theme-color"]');
            var toggle = document.getElementById('theme-toggle');
            var icons = document.querySelectorAll('[data-theme-icon]');
            var themeColors = { light: '#e4f1f9', dark: '#0a1626' };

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

        // Global confirmation dialog for [data-global-confirm] forms (e.g. logout)
        (function () {
            var dialog = document.getElementById('global-confirm-dialog');
            var heading = document.getElementById('global-confirm-heading');
            var message = document.getElementById('global-confirm-message');
            var action = document.getElementById('global-confirm-action');
            var pendingForm = null;

            document.querySelectorAll('form[data-global-confirm]').forEach(function (form) {
                form.addEventListener('submit', function (event) {
                    event.preventDefault();
                    pendingForm = form;
                    heading.textContent = form.dataset.confirmTitle || 'Please confirm';
                    message.textContent = form.dataset.confirmMessage || 'Are you sure?';
                    action.textContent = form.dataset.confirmTitle === 'Log out' ? 'Log out' : 'Confirm';
                    dialog.showModal();
                });
            });

            document.querySelector('[data-close-global-confirm]').addEventListener('click', function () {
                dialog.close();
            });

            action.addEventListener('click', function () {
                if (pendingForm) {
                    var form = pendingForm;
                    pendingForm = null;
                    dialog.close();
                    form.submit();
                }
            });
        })();

        // Password visibility toggles
        (function () {
            var eyeOpen = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"></path><circle cx="12" cy="12" r="3"></circle></svg>';
            var eyeClosed = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9.9 4.24A9.5 9.5 0 0 1 12 4c6.5 0 10 8 10 8a18.4 18.4 0 0 1-2.16 3.19M6.61 6.61A18.4 18.4 0 0 0 2 12s3.5 8 10 8a9.7 9.7 0 0 0 5.39-1.61"></path><path d="m2 2 20 20"></path><path d="M14.12 14.12a3 3 0 1 1-4.24-4.24"></path></svg>';

            document.querySelectorAll('input[type="password"]').forEach(function (input) {
                var wrap = document.createElement('div');
                wrap.className = 'relative';
                input.parentNode.insertBefore(wrap, input);
                wrap.appendChild(input);
                input.style.paddingRight = '2.75rem';

                var btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'absolute right-3 top-1/2 -translate-y-1/2 transition hover:opacity-70';
                btn.style.color = 'var(--faint)';
                btn.setAttribute('aria-label', 'Show password');
                btn.innerHTML = eyeOpen;

                btn.addEventListener('click', function () {
                    var showing = input.type === 'text';
                    input.type = showing ? 'password' : 'text';
                    btn.innerHTML = showing ? eyeOpen : eyeClosed;
                    btn.setAttribute('aria-label', showing ? 'Show password' : 'Hide password');
                });

                wrap.appendChild(btn);
            });
        })();
    </script>
</body>
</html>
