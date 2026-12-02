<x-layout>
    <x-slot:title>Register</x-slot>

    <div class="mx-auto flex max-w-md flex-col items-center pt-6 sm:pt-14">
        <p class="brand text-2xl font-semibold tracking-tight">
            Daylight<span style="color: var(--accent);">.</span>
        </p>
        <h1 class="mt-6 text-4xl">Create your account</h1>
        <p class="mt-2 text-sm" style="color: var(--muted);">Get started with Daylight in under a minute.</p>

        <form method="POST" action="{{ route('register') }}" class="panel mt-8 w-full space-y-5 p-6 sm:p-8">
            @csrf

            <div>
                <label for="name" class="mb-1.5 block text-sm font-medium">Name</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}"
                       class="input" required maxlength="50" autocomplete="name" placeholder="Your name">
                @error('name')
                    <p class="mt-1.5 text-xs" style="color: var(--danger);">{{ $message }}</p>
                @enderror
            </div>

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
                       class="input" required minlength="8" autocomplete="new-password" placeholder="At least 8 characters">
                @error('password')
                    <p class="mt-1.5 text-xs" style="color: var(--danger);">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="mb-1.5 block text-sm font-medium">Confirm password</label>
                <input id="password_confirmation" name="password_confirmation" type="password"
                       class="input" required minlength="8" autocomplete="new-password" placeholder="Repeat your password">
                @error('password_confirmation')
                    <p class="mt-1.5 text-xs" style="color: var(--danger);">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary h-11 w-full text-sm font-semibold">
                Create account
            </button>

            <p class="text-center text-sm" style="color: var(--muted);">
                Already have an account?
                <a href="{{ route('login') }}" class="font-medium" style="color: var(--accent);">Sign in</a>
            </p>
        </form>
    </div>
</x-layout>
