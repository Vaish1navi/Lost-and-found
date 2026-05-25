<x-guest-layout>
    <div class="mb-4 text-sm leading-6 text-gray-600">
        {{ __('Thanks for signing up! Before getting started, verify your email address by clicking the link we sent to your inbox. If it did not arrive, you can request a new one below.') }}
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 rounded-lg bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">
            {{ __('A new verification link has been sent to the email address you provided during registration.') }}
        </div>
    @endif

    @if (app()->environment('local') && auth()->check())
        @php
            $localVerificationUrl = \Illuminate\Support\Facades\URL::temporarySignedRoute(
                'verification.verify',
                now()->addMinutes(config('auth.verification.expire', 60)),
                [
                    'id' => auth()->id(),
                    'hash' => sha1(auth()->user()->getEmailForVerification()),
                ]
            );
        @endphp

        <div class="mb-5 rounded-xl border border-blue-100 bg-blue-50 p-4 text-sm text-blue-900">
            <p class="font-semibold">Local development shortcut</p>
            <p class="mt-1 leading-6">
                Your app is currently using the log mailer, so emails are not sent to a real inbox yet.
            </p>
            <a href="{{ $localVerificationUrl }}" class="mt-3 inline-flex rounded-lg bg-blue-600 px-4 py-2 text-sm font-bold text-white hover:bg-blue-700">
                Verify this email now
            </a>
        </div>
    @endif

    <div class="mt-4 flex items-center justify-between">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <div>
                <x-primary-button>
                    {{ __('Resend Verification Email') }}
                </x-primary-button>
            </div>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                {{ __('Log Out') }}
            </button>
        </form>
    </div>
</x-guest-layout>
