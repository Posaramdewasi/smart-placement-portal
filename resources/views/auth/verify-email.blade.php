<x-guest-layout>
    <h2 class="h4 fw-bold text-center mb-1">Verify Email</h2>
    <p class="text-muted text-center small mb-4">
        Thanks for signing up! Before getting started, please verify your email address by clicking the link we sent you.
        If you did not receive the email, we will gladly send another.
    </p>

    @if (session('status') == 'verification-link-sent')
        <div class="alert alert-success">
            A new verification link has been sent to the email address you provided during registration.
        </div>
    @endif

    <div class="d-flex flex-column flex-sm-row gap-2 justify-content-between">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <x-primary-button>{{ __('Resend Verification Email') }}</x-primary-button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-outline-secondary">
                {{ __('Log Out') }}
            </button>
        </form>
    </div>
</x-guest-layout>
