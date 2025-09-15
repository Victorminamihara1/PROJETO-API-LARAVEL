<x-layouts.auth :title="__('Forgot Password')">
    <!-- Forgot Password Card -->
    <div class="bg-pink-50 rounded-lg shadow-md border border-pink-300 overflow-hidden">
        <div class="p-6">
            <!-- Título -->
            <div class="text-center mb-6">
                <h1 class="text-2xl font-bold text-pink-700">{{ __('Forgot Password') }}</h1>
                <p class="text-pink-600 mt-1">
                    {{ __('Enter your email to receive a password reset link') }}
                </p>
            </div>

            <!-- Status Message -->
            @if (session('status'))
                <div class="mb-4 font-medium text-sm text-green-600">
                    {{ session('status') }}
                </div>
            @endif

            <!-- Formulário -->
            <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
                @csrf

                <!-- Email Input -->
                <div>
                    <x-forms.input 
                        name="email" 
                        type="email" 
                        label="Email" 
                        placeholder="your@email.com" 
                        class="border-pink-300 focus:ring-pink-400 focus:border-pink-400"
                        labelClass="text-pink-700"
                    />
                </div>

                <!-- Send Reset Link Button -->
                <x-button type="primary" buttonType="submit" class="w-full bg-pink-500 hover:bg-pink-600 border-pink-500">
                    {{ __('Send Password Reset Link') }}
                </x-button>
            </form>

            <!-- Back to Login Link -->
            <div class="text-center mt-6">
                <a href="{{ route('login') }}"
                    class="text-pink-600 hover:underline font-medium">{{ __('Back to login') }}</a>
            </div>
        </div>
    </div>
</x-layouts.auth>
