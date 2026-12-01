<x-layout>
    <x-slot:title>Register</x-slot>

    <div class="mx-auto max-w-md">
        <h1 class="mb-4 text-3xl font-medium">Create account</h1>

        <form method="POST" action="{{ route('register') }}" class="panel space-y-4 p-6">
            @csrf

            <div>
                <label for="name" class="mb-1.5 block text-sm font-medium">Name</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}"
                       class="input" required maxlength="50" autocomplete="name" placeholder="enter your name">
                @error('name')
                    <p class="mt-1.5 text-xs" style="color: var(--danger);">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="mb-1.5 block text-sm font-medium" >Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}"
                       class="input" required autocomplete="email" placeholder="JohnSebastian@gmail.com">
                @error('email')
                    <p class="mt-1.5 text-xs" style="color: var(--danger);">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="mb-1.5 block text-sm font-medium">Password</label>
                <input id="password" name="password" type="password"
                       class="input" required minlength="8" autocomplete="new-password" placeholder="123******">
                @error('password')
                    <p class="mt-1.5 text-xs" style="color: var(--danger);">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="mb-1.5 block text-sm font-medium" >Confirm password</label>
                <input id="password_confirmation" name="password_confirmation" type="password"
                       class="input" required minlength="8" autocomplete="new-password" placeholder="re enter your password">
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <button type="submit" class="btn btn-primary">Register</button>
                <a href="{{ route('login') }}" class="text-sm" style="color: var(--muted);">I have an account</a>
            </div>
        </form>
    </div>
</x-layout>
