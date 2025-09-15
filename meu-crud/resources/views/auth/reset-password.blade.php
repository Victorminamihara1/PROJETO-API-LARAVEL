<x-layouts.auth :title="__('Reset Password')">
    <!-- Reset Password Card -->
    <div class="bg-pink-50 rounded-lg shadow-md border border-pink-300 overflow-hidden">
        <div class="p-6">
            <!-- Título -->
            <div class="text-center mb-6">
                <h1 class="text-2xl font-bold text-pink-700">{{ __('Reset Password') }}</h1>
                <p class="text-pink-600 mt-1 text-sm">{{ __('Enter your email and new password below.') }}</p>
            </div>

            <form method="POST" action="{{ route('password.store') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="token" value="{{ request()->route('token') }}">

                <!-- Email Input -->
                <div>
                    <x-forms.input 
                        name="email" 
                        type="email" 
                        label="Email" 
                        value="{{ old('email', request('email')) }}" 
                        placeholder="your@email.com" 
                        class="bg-white border border-pink-200 focus:border-pink-400 focus:ring focus:ring-pink-200 rounded-md"/>
                </div>

                <!-- Password Input -->
                <div>
                    <x-forms.input 
                        name="password" 
                        type="password" 
                        label="Password" 
                        placeholder="••••••••" 
                        class="bg-white border border-pink-200 focus:border-pink-400 focus:ring focus:ring-pink-200 rounded-md"/>
                </div>

                <!-- Confirm Password Input -->
                <div>
                    <x-forms.input 
                        name="password_confirmation" 
                        type="password" 
                        label="Confirm Password" 
                        placeholder="••••••••" 
                        class="bg-white border border-pink-200 focus:border-pink-400 focus:ring focus:ring-pink-200 rounded-md"/>
                </div>

                <!-- Reset Password Button -->
                <x-button type="primary" buttonType="submit" class="w-full bg-pink-500 hover:bg-pink-600 border-pink-500">
                    {{ __('Reset Password') }}
                </x-button>
            </form>

            <!-- Back to Login Link -->
            <div class="text-center mt-6">
                <a href="{{ route('login') }}" class="text-pink-600 hover:underline font-medium">
                    {{ __('Back to login') }}
                </a>
            </div>
        </div>
    </div>
</x-layouts.auth>
