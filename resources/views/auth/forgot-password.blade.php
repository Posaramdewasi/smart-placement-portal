<x-guest-layout>
    <h2 class="h4 fw-bold text-center mb-1">Forgot Password</h2>
    <p class="text-muted text-center small mb-4">
        Enter your email address and we will send you a password reset link.
    </p>

    <x-auth-session-status class="mb-3" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="mb-4">
            <x-input-label for="email" :value="__('Email Address')" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div class="d-grid gap-2">
            <x-primary-button>{{ __('Email Password Reset Link') }}</x-primary-button>
        </div>

        <p class="text-center small mt-3 mb-0">
            <a href="{{ route('login') }}" class="text-decoration-none">{{ __('Back to login') }}</a>
        </p>
    </form>
</x-guest-layout>
