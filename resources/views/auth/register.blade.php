<x-guest-layout>
    <div class="mb-6 text-center">
        <h2 class="text-2xl font-extrabold text-gray-900 tracking-tight">
            Absensi Magang Manual
        </h2>
        <p class="mt-2 text-sm font-medium text-teal-600">
            Registrasi Peserta Magang
        </p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Nama Lengkap')" class="text-gray-700 font-semibold" />
            <x-text-input id="name" class="block mt-1 w-full rounded-xl border-gray-300 focus:border-teal-500 focus:ring-teal-500 bg-gray-50/50" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="Nama Anda" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email Address')" class="text-gray-700 font-semibold"  />
            <x-text-input id="email" class="block mt-1 w-full rounded-xl border-gray-300 focus:border-teal-500 focus:ring-teal-500 bg-gray-50/50" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="email@rsud-soewandhie.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Division / Unit Kerja -->
        <div>
            <x-input-label for="division_id" :value="__('Unit Kerja / Devisi')" class="text-gray-700 font-semibold" />
            <div class="relative">
                <select id="division_id" name="division_id" class="block mt-1 w-full rounded-xl border-gray-300 focus:border-teal-500 focus:ring-teal-500 bg-gray-50/50 appearance-none">
                    <option value="">-- Pilih Unit Kerja --</option>
                    @foreach($divisions as $division)
                        <option value="{{ $division->id }}" {{ old('division_id') == $division->id ? 'selected' : '' }}>{{ $division->name }}</option>
                    @endforeach
                </select>
                <!-- Custom Arrow Icon -->
                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-500">
                    <svg class="h-4 w-4 fill-current" viewBox="0 0 20 20"><path d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" fill-rule="evenodd"></path></svg>
                </div>
            </div>
            <x-input-error :messages="$errors->get('division_id')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('Password')" class="text-gray-700 font-semibold" />
            <x-text-input id="password" class="block mt-1 w-full rounded-xl border-gray-300 focus:border-teal-500 focus:ring-teal-500 bg-gray-50/50"
                            type="password"
                            name="password"
                            required autocomplete="new-password"
                            placeholder="Minimal 8 karakter" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div>
            <x-input-label for="password_confirmation" :value="__('Konfirmasi Password')" class="text-gray-700 font-semibold" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full rounded-xl border-gray-300 focus:border-teal-500 focus:ring-teal-500 bg-gray-50/50"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password"
                            placeholder="Ulangi password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="mt-6">
            <button type="submit" class="w-full justify-center px-4 py-3 bg-gradient-to-r from-teal-500 to-blue-600 border border-transparent rounded-xl font-bold text-white uppercase tracking-wider hover:from-teal-600 hover:to-blue-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-lg shadow-teal-500/30 hover:-translate-y-0.5 transform">
                {{ __('Daftar Sekarang') }}
            </button>
        </div>
        
        <div class="mt-6 text-center text-sm text-gray-600">
            Sudah punya akun? 
            <a href="{{ route('login') }}" class="font-bold text-teal-600 hover:text-teal-500 transition">
                Masuk disini
            </a>
        </div>
    </form>
</x-guest-layout>
