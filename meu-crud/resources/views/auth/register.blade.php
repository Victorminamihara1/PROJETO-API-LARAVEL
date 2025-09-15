<x-layouts.auth>
    <div class="bg-pink-50 rounded-lg shadow-md border border-pink-300 overflow-hidden">
        <div class="p-6">
            <div class="mb-3">
                <h1 class="text-2xl font-bold text-pink-700">{{ __('Register an account') }}</h1>
            </div>

            <form method="POST" action="{{ route('register') }}" class="space-y-3">
                @csrf
                <!-- Full Name Input -->
                <div>
                    <x-forms.input 
                        label="Full Name" 
                        name="name" 
                        type="text" 
                        placeholder="{{ __('Full Name') }}" 
                        class="border-pink-300 focus:ring-pink-400 focus:border-pink-400"
                        labelClass="text-pink-700" 
                        autofocus 
                    />
                </div>

                <!-- Email Input -->
                <div>
                    <x-forms.input 
                        label="Email" 
                        name="email" 
                        type="email" 
                        placeholder="your@email.com" 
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
                </div>

                <!-- Confirm Password Input -->
                <div>
                    <x-forms.input 
                        label="Confirm Password" 
                        name="password_confirmation" 
                        type="password" 
                        placeholder="••••••••" 
                        class="border-pink-300 focus:ring-pink-400 focus:border-pink-400"
                        labelClass="text-pink-700"
                    />
                </div>

                <!-- Register Button -->
                <x-button type="primary" class="w-full bg-pink-500 hover:bg-pink-600 border-pink-500">
                    {{ __('Create Account') }}
                </x-button>
            </form>

            <!-- Login Link -->
            <div class="text-center mt-6">
                <p class="text-sm text-pink-600">
                    Already have an account?
                    <a href="{{ route('login') }}"
                        class="text-pink-700 hover:underline font-medium">{{ __('Sign in') }}</a>
                </p>
            </div>
        </div>
    </div>
</x-layouts.auth>
