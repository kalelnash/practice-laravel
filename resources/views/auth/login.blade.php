<x-layout>
    <x-slot:title>Login</x-slot>

    <div class="mx-auto flex max-w-md flex-col items-center pt-6 sm:pt-14">
        <p class="brand text-2xl font-semibold tracking-tight">
            Daylight<span style="color: var(--accent);">.</span>
        </p>
        <h1 class="mt-6 text-4xl">Welcome back</h1>
        <p class="mt-2 text-sm" style="color: var(--muted);">Sign in to continue to your tasks.</p>

        <form method="POST" action="{{ route('login') }}" class="panel mt-8 w-full space-y-5 p-6 sm:p-8">
            @csrf

            <div>
                <label for="email" class="mb-1.5 block text-sm font-medium">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}"
                       class="input" required autocomplete="email" placeholder="you@example.com">
                @error('email')
                    <p class="mt-1.5 text-xs" style="color: var(--danger);">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="mb-1.5 block text-sm font-medium">Password</label>
                <input id="password" name="password" type="password"
                       class="input" required autocomplete="current-password" placeholder="Enter your password">
                @error('password')
                    <p class="mt-1.5 text-xs" style="color: var(--danger);">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center gap-2">
                <input id="remember" name="remember" type="checkbox" value="1" class="size-4 rounded">
                <label for="remember" class="text-sm" style="color: var(--muted);">Remember me</label>
            </div>

            <button type="submit" class="btn btn-primary h-11 w-full text-sm font-semibold">
                Sign in
            </button>

            <p class="text-center text-sm" style="color: var(--muted);">
                Don't have an account?
                <a href="{{ route('register') }}" class="font-medium" style="color: var(--accent);">Create one</a>
            </p>
        </form>
    </div>
</x-layout>
