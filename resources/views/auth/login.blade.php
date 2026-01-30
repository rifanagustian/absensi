<x-guest-layout>
    <div class="mb-6 text-center">
        <h2 class="text-2xl font-extrabold text-gray-900 tracking-tight">
            Absensi Magang Manual
        </h2>
        <p class="mt-2 text-sm font-medium text-teal-600">
            RSUD Dr. M. Soewandhie
        </p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-6">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email Address')" class="text-gray-700 font-semibold" />
            <x-text-input id="email" class="block mt-1 w-full rounded-xl border-gray-300 focus:border-teal-500 focus:ring-teal-500 bg-gray-50/50" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="nama@rsud-soewandhie.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" class="text-gray-700 font-semibold" />
            <x-text-input id="password" class="block mt-1 w-full rounded-xl border-gray-300 focus:border-teal-500 focus:ring-teal-500 bg-gray-50/50"
                            type="password"
                            name="password"
                            required autocomplete="current-password" 
                            placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me & Forgot Password -->
        <div class="flex items-center justify-between mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-teal-600 shadow-sm focus:ring-teal-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('Ingat Saya') }}</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-sm font-medium text-teal-600 hover:text-teal-500 transition" href="{{ route('password.request') }}">
                    {{ __('Lupa Password?') }}
                </a>
            @endif
        </div>

        <div class="mt-6">
            <button type="submit" class="w-full justify-center px-4 py-3 bg-gradient-to-r from-teal-500 to-blue-600 border border-transparent rounded-xl font-bold text-white uppercase tracking-wider hover:from-teal-600 hover:to-blue-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-lg shadow-teal-500/30 hover:-translate-y-0.5 transform">
                {{ __('Masuk Sekarang') }}
            </button>
        </div>
        
        <div class="mt-6 text-center text-sm text-gray-600">
            Belum punya akun? 
            @if (Route::has('register'))
                <a href="{{ route('register') }}" class="font-bold text-teal-600 hover:text-teal-500 transition">
                    Daftar disini
                </a>
            @endif
        </div>
    </form>
</x-guest-layout>
