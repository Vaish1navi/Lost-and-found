<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div x-data="{ email: '{{ old('email') }}', password: '' }">
    <div class="mb-5 grid gap-3 sm:grid-cols-2">
        <button
            type="button"
            @click="email = 'admin@findit.local'; password = 'password'"
            class="rounded-2xl border border-blue-100 bg-blue-50 p-4 text-left transition hover:-translate-y-0.5 hover:shadow-md"
        >
            <span class="inline-flex rounded-full bg-blue-600 px-3 py-1 text-xs font-black uppercase text-white">Admin</span>
            <span class="mt-3 block text-sm font-black text-slate-950">Admin account</span>
            <span class="mt-1 block text-xs font-semibold text-slate-500">Can close lost and found reports.</span>
        </button>

        <button
            type="button"
            @click="email = 'test@example.com'; password = 'password'"
            class="rounded-2xl border border-slate-200 bg-slate-50 p-4 text-left transition hover:-translate-y-0.5 hover:shadow-md"
        >
            <span class="inline-flex rounded-full bg-slate-900 px-3 py-1 text-xs font-black uppercase text-white">User</span>
            <span class="mt-3 block text-sm font-black text-slate-950">Normal user</span>
            <span class="mt-1 block text-xs font-semibold text-slate-500">Can manage only their own reports.</span>
        </button>
    </div>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" x-model="email" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-password-input id="password" name="password" x-model="password" required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-4">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-primary-button class="ms-3">
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>
    </div>
</x-guest-layout>
