<x-guest-layout>
    <h2 class="h4 fw-bold text-center mb-1">Create Account</h2>
    <p class="text-muted text-center small mb-4">Register as a student on the placement portal</p>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="mb-3">
            <x-input-label for="name" :value="__('Full Name')" />
            <x-text-input id="name" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" />
        </div>

        <div class="mb-3">
            <x-input-label for="email" :value="__('Email Address')" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div class="mb-3">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <div class="mb-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
            <x-text-input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" />
        </div>

        <div class="d-grid gap-2">
            <x-primary-button>{{ __('Register') }}</x-primary-button>
        </div>

        <p class="text-center small mt-3 mb-0">
            Already have an account?
            <a href="{{ route('login') }}" class="text-decoration-none">{{ __('Sign in') }}</a>
        </p>
    </form>
</x-guest-layout>
