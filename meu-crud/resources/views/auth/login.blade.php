<x-layouts.auth :title="__('Login')">
    <!-- Login Card -->
    <div class="bg-pink-50 rounded-lg shadow-md border border-pink-300 overflow-hidden">
        <div class="p-6">
            <!-- Título -->
            <div class="mb-6 text-center">
                <h1 class="text-2xl font-bold text-pink-700">{{ __('Log in to your account') }}</h1>
            </div>

            <!-- Formulário -->
            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf

                <!-- Email Input -->
                <div>
                    <x-forms.input 
                        label="Email" 
                        name="email" 
                        type="email" 
                        placeholder="your@email.com" 
                        autofocus
                        class="border-pink-300 focus:ring-pink-400 focus:border-pink-400"
                        labelClass="text-pink-700"
                    />
                </div>

                <!-- Password Input -->
                <div>
                    <x-forms.input 
                        label="Password" 
                        name="password" 
                        type="password" 
                        placeholder="••••••••"
                        class="border-pink-300 focus:ring-pink-400 focus:border-pink-400"
                        labelClass="text-pink-700"
                    />

                    <!-- Remember me & password reset -->
                    <div class="flex items-center justify-between mt-2">
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}"
                                class="text-pink-600 hover:underline text-sm">{{ __('Forgot password?') }}</a>
                        @endif
                        <x-forms.checkbox label="Remember me" name="remember" class="text-pink-700" />
                    </div>
                </div>

                <!-- Login Button -->
                <x-button type="primary" class="w-full bg-pink-500 hover:bg-pink-600 border-pink-500">
                    {{ __('Sign In') }}
                </x-button>
            </form>

            <!-- Register Link -->
            @if (Route::has('register'))
                <div class="text-center mt-6">
                    <p class="text-sm text-pink-700">
                        {{ __('Don\'t have an account?') }}
                        <a href="{{ route('register') }}"
                            class="text-pink-600 hover:underline font-medium">{{ __('Sign up') }}</a>
                    </p>
                </div>
            @endif
        </div>
    </div>
</x-layouts.auth>
