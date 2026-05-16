<x-guest-layout>
    <div class="mb-6 text-center">
        <h1 class="text-3xl font-bold text-white mb-2">📚 Admin Portal</h1>
        <p class="text-gray-400">Pageturner Bookstore Management</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('admin.login.store') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span class="ml-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-between mt-6">
            <a href="{{ route('login') }}" class="text-sm text-gray-600 hover:text-gray-900">
                User Login
            </a>

            <x-primary-button class="ml-3">
                {{ __('Admin Sign In') }}
            </x-primary-button>
        </div>
    </form>

    <div class="mt-6 pt-6 border-t border-gray-700">
        <div class="flex justify-between items-center">
            <p class="text-center text-sm text-gray-400 flex-1">
                Not an admin? <a href="{{ route('home') }}" class="text-blue-400 hover:text-blue-300">Back to Home</a>
            </p> <!-- registration link removed, administration accounts are preconfigured -->
        </div>
    </div>
</x-guest-layout>
