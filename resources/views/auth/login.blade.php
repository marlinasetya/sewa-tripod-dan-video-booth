<x-guest-layout>
    <div class="mb-4">
        <h1 class="text-2xl font-bold text-gray-800 mb-2">Login</h1>
        <p class="text-gray-600 text-sm">Masukkan email dan password Anda untuk masuk</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <!-- Login Form -->
    <form method="POST" action="{{ route('login') }}" class="space-y-6">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email Address')" />
            <x-text-input 
                id="email" 
                class="block mt-2 w-full px-4 py-2" 
                type="email" 
                name="email" 
                :value="old('email')" 
                required 
                autofocus 
                autocomplete="username"
                placeholder="your.email@example.com"
            />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input 
                id="password" 
                class="block mt-2 w-full px-4 py-2"
                type="password"
                name="password"
                required 
                autocomplete="current-password"
                placeholder="••••••••"
            />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center">
            <input 
                id="remember_me" 
                type="checkbox" 
                class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500 cursor-pointer" 
                name="remember"
            >
            <label for="remember_me" class="inline-flex items-center ms-2">
                <span class="text-sm text-gray-600 cursor-pointer">{{ __('Remember me') }}</span>
            </label>
        </div>

        <!-- Login Button -->
        <div class="flex items-center justify-between pt-4">
            @if (Route::has('password.request'))
                <a 
                    class="underline text-sm text-indigo-600 hover:text-indigo-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition" 
                    href="{{ route('password.request') }}"
                >
                    {{ __('Forgot your password?') }}
                </a>
            @else
                <div></div>
            @endif

            <button 
                type="submit" 
                class="inline-flex items-center px-6 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-sm text-white hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-md"
            >
                {{ __('Log in') }}
            </button>
        </div>
    </form>

    <!-- Register Link -->
    <div class="mt-6 text-center border-t pt-4">
        @if (Route::has('register'))
            <p class="text-sm text-gray-600">
                {{ __("Don't have an account?") }} 
                <a 
                    class="text-indigo-600 hover:text-indigo-900 font-medium rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition" 
                    href="{{ route('register') }}"
                >
                    {{ __('Register here') }}
                </a>
            </p>
        @endif
    </div>
</x-guest-layout>
