<x-layouts.auth :title="__('Verify Email')">
    <!-- Verify Email Card -->
    <div class="bg-pink-50 rounded-lg shadow-md border border-pink-300 overflow-hidden">
        <div class="p-6">
            <!-- Título -->
            <div class="text-center mb-6">
                <h1 class="text-2xl font-bold text-pink-700">{{ __('Verify Your Email Address') }}</h1>
                <p class="text-pink-600 mt-1 text-sm">
                    {{ __('Before proceeding, please check your email for a verification link.') }}<br>
                    {{ __('If you did not receive the email, you can request another below.') }}
                </p>
            </div>

            <!-- Status Message -->
            @if (session('status') === 'verification-link-sent')
                <div class="mb-4 font-medium text-sm text-green-600">
                    {{ __('A new verification link has been sent to your email address.') }}
                </div>
            @endif

            <!-- Resend Verification Email -->
            <form method="POST" action="{{ route('verification.store') }}" class="space-y-4">
                @csrf
                <x-button type="primary" buttonType="submit" class="w-full bg-pink-500 hover:bg-pink-600 border-pink-500">
                    {{ __('Resend Verification Email') }}
                </x-button>
            </form>

            <!-- Logout -->
            <div class="text-center mt-6">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-pink-600 hover:underline font-medium">
                        {{ __('Log out') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-layouts.auth>
