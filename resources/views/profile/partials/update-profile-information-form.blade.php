<section>
    <header class="mb-6">
        <h2 class="text-2xl font-bold text-slate-800 flex items-center gap-2">
            <span class="w-8 h-8 rounded-lg bg-indigo-100 text-indigo-600 flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
            </span>
            {{ __('Informasi Profil') }}
        </h2>
        <p class="mt-1 text-sm text-slate-500 ml-10">
            {{ __("Perbarui informasi profil akun dan alamat email Anda.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="space-y-6" enctype="multipart/form-data">
        @csrf
        @method('patch')

        <!-- Profile Photo -->
        <div>
            <label for="profile_photo" class="block text-sm font-bold text-slate-700 mb-2">{{ __('Foto Profil') }}</label>
            <div class="flex items-center gap-6">
                 @if(Auth::user()->profile_photo)
                    <div class="relative group">
                        <img src="{{ asset('storage/' . Auth::user()->profile_photo) }}" alt="Current Profile" class="w-24 h-24 rounded-full object-cover border-4 border-white shadow-lg">
                        <div class="absolute inset-0 rounded-full border-2 border-slate-200 pointer-events-none"></div>
                    </div>
                 @else
                    <div class="w-24 h-24 rounded-full bg-slate-100 flex items-center justify-center text-slate-400 text-3xl font-bold border-4 border-white shadow-lg">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                 @endif

                 <div class="flex-1">
                     <input id="profile_photo" name="profile_photo" type="file" class="block w-full text-sm text-slate-500
                        file:mr-4 file:py-2.5 file:px-6
                        file:rounded-full file:border-0
                        file:text-sm file:font-semibold
                        file:bg-indigo-50 file:text-indigo-700
                        hover:file:bg-indigo-100 transition file:cursor-pointer" accept="image/*" />
                     <p class="text-xs text-slate-400 mt-2">Format: JPG, PNG. Maks 2MB.</p>
                 </div>
            </div>
            <x-input-error class="mt-2" :messages="$errors->get('profile_photo')" />
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Name -->
            <div>
                <label for="name" class="block text-sm font-bold text-slate-700 mb-2">{{ __('Nama Lengkap') }}</label>
                <input id="name" name="name" type="text" class="w-full rounded-xl border-slate-200 bg-slate-50 focus:border-indigo-500 focus:ring-indigo-500 transition shadow-sm py-3 px-4 text-slate-800 font-medium" :value="old('name', $user->name)" required autofocus autocomplete="name" value="{{ old('name', $user->name) }}" />
                <x-input-error class="mt-2" :messages="$errors->get('name')" />
            </div>

            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-bold text-slate-700 mb-2">{{ __('Email Address') }}</label>
                <input id="email" name="email" type="email" class="w-full rounded-xl border-slate-200 bg-slate-50 focus:border-indigo-500 focus:ring-indigo-500 transition shadow-sm py-3 px-4 text-slate-800 font-medium" :value="old('email', $user->email)" required autocomplete="username" value="{{ old('email', $user->email) }}" />
                <x-input-error class="mt-2" :messages="$errors->get('email')" />

                @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                    <div class="mt-2">
                        <p class="text-sm text-amber-600 bg-amber-50 p-3 rounded-lg border border-amber-100 inline-block">
                            {{ __('Email Anda belum diverifikasi.') }}

                            <button form="send-verification" class="underline hover:text-amber-900 font-bold ml-1">
                                {{ __('Kirim ulang verifikasi.') }}
                            </button>
                        </p>

                        @if (session('status') === 'verification-link-sent')
                            <p class="mt-2 text-sm text-green-600 font-bold">
                                {{ __('Link verifikasi baru telah dikirim ke email Anda.') }}
                            </p>
                        @endif
                    </div>
                @endif
            </div>
        </div>

        <div class="flex items-center gap-4 pt-4 border-t border-slate-100">
            <button type="submit" class="bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-bold py-3 px-8 rounded-xl shadow-lg shadow-indigo-500/30 transition transform active:scale-95 flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                {{ __('Simpan Perubahan') }}
            </button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-green-600 font-bold flex items-center gap-1"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    {{ __('Disimpan.') }}
                </p>
            @endif
        </div>
    </form>
</section>
