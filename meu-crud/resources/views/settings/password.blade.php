<x-layouts.app>
    <!-- Breadcrumbs -->
    <div class="mb-6 flex items-center text-sm">
        <a href="{{ route('dashboard') }}"
            class="text-pink-600 dark:text-pink-300 hover:underline">{{ __('Dashboard') }}</a>
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mx-2 text-gray-400" fill="none" viewBox="0 0 24 24"
            stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg>
        <a href="{{ route('settings.profile.edit') }}"
           class="text-pink-600 dark:text-pink-300 hover:underline">{{ __('Profile') }}</a>
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mx-2 text-gray-400" fill="none" viewBox="0 0 24 24"
            stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg>
        <span class="text-gray-500 dark:text-gray-400">{{ __('Password') }}</span>
    </div>

    <!-- Page Title -->
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-pink-600 dark:text-pink-300">{{ __('Update password') }}</h1>
        <p class="text-gray-600 dark:text-gray-400 mt-1">
            {{ __('Ensure your account is using a long, random password to stay secure') }}
        </p>
    </div>

    <div class="p-6">
        <div class="flex flex-col md:flex-row gap-6">
            <!-- Sidebar Navigation -->
            @include('settings.partials.navigation')

            <!-- Password Update Content -->
            <div class="flex-1">
                <div
                    class="bg-pink-50 dark:bg-pink-900 rounded-lg shadow-md border border-pink-200 dark:border-pink-700 overflow-hidden mb-6">
                    <div class="p-6">
                        <!-- Password Form -->
                        <form class="max-w-md mb-10" action="{{ route('settings.password.update') }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="mb-4">
                                <x-forms.input label="Current Password" name="current_password" type="password"
                                    class="bg-white dark:bg-pink-100 border border-pink-200 dark:border-pink-300 focus:ring-pink-200 focus:border-pink-400" />
                            </div>

                            <div class="mb-6">
                                <x-forms.input label="New Password" name="password" type="password"
                                    class="bg-white dark:bg-pink-100 border border-pink-200 dark:border-pink-300 focus:ring-pink-200 focus:border-pink-400" />
                            </div>

                            <div class="mb-6">
                                <x-forms.input label="Confirm Password" name="password_confirmation" type="password"
                                    class="bg-white dark:bg-pink-100 border border-pink-200 dark:border-pink-300 focus:ring-pink-200 focus:border-pink-400" />
                            </div>

                            <div>
                                <x-button type="primary" class="bg-pink-600 hover:bg-pink-500 dark:bg-pink-500 dark:hover:bg-pink-400">
                                    {{ __('Update Password') }}
                                </x-button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
