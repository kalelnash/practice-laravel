<x-layout>
    <x-slot:title>Login</x-slot>

    <div class="mx-auto max-w-md">
        <h1 class="mb-4 text-3xl font-medium">Login</h1>

        <form method="POST" action="{{ route('login') }}" class="panel space-y-4 p-6">
            @csrf

            <div>
                <label for="email" class="mb-1.5 block text-sm font-medium">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}"
                       class="input" required autocomplete="email" placeholder="enter your email">
                @error('email')
                    <p class="mt-1.5 text-xs" style="color: var(--danger);">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="mb-1.5 block text-sm font-medium">Password</label>
                <input id="password" name="password" type="password"
                       class="input" required autocomplete="current-password" placeholder="enter your password">
                @error('password')
                    <p class="mt-1.5 text-xs" style="color: var(--danger);">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center gap-2">
                <input id="remember" name="remember" type="checkbox" value="1">
                <label for="remember" class="text-sm">Remember me</label>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <button type="submit" class="btn btn-primary">Login</button>
                <a href="{{ route('register') }}" class="text-sm" style="color: var(--muted);">Create account</a>
            </div>
        </form>
    </div>
</x-layout>
