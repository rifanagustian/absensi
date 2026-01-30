<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit User') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('admin.users.update', $user) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <x-input-label for="name" :value="__('Nama')" />
                                <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name', $user->name)" required autofocus />
                                <x-input-error :messages="$errors->get('name')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="email" :value="__('Email')" />
                                <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email', $user->email)" required />
                                <x-input-error :messages="$errors->get('email')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="role" :value="__('Role')" />
                                <select id="role" name="role" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                    <option value="user" {{ old('role', $user->role) == 'user' ? 'selected' : '' }}>User / Magang</option>
                                    <option value="coordinator" {{ old('role', $user->role) == 'coordinator' ? 'selected' : '' }}>Koordinator</option>
                                    <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                                </select>
                                <x-input-error :messages="$errors->get('role')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="division_id" :value="__('Unit Kerja / Divisi')" />
                                <select id="division_id" name="division_id" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                    <option value="">-- Pilih Unit Kerja (Optional) --</option>
                                    @foreach($divisions as $division)
                                        <option value="{{ $division->id }}" {{ old('division_id', $user->division_id) == $division->id ? 'selected' : '' }}>{{ $division->name }}</option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('division_id')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="password" :value="__('Password (Kosongkan jika tidak ubah)')" />
                                <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" />
                                <x-input-error :messages="$errors->get('password')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="password_confirmation" :value="__('Konfirmasi Password')" />
                                <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" />
                                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                            </div>

                            <!-- Shift Configuration -->
                             <div class="md:col-span-2 border-t pt-4 mt-2">
                                <h3 class="text-lg font-medium text-gray-900 mb-4">Pengaturan Shift Khusus</h3>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                    <div>
                                        <x-input-label for="shift_start" :value="__('Jam Masuk')" />
                                        <x-text-input id="shift_start" class="block mt-1 w-full" type="time" name="shift_start" :value="old('shift_start', $user->shift_start)" />
                                        <x-input-error :messages="$errors->get('shift_start')" class="mt-2" />
                                    </div>
                                    <div>
                                        <x-input-label for="shift_end" :value="__('Jam Pulang')" />
                                        <x-text-input id="shift_end" class="block mt-1 w-full" type="time" name="shift_end" :value="old('shift_end', $user->shift_end)" />
                                        <x-input-error :messages="$errors->get('shift_end')" class="mt-2" />
                                    </div>
                                     <div class="flex items-center mt-8">
                                        <input id="is_shift_active" type="checkbox" name="is_shift_active" value="1" {{ old('is_shift_active', $user->is_shift_active) ? 'checked' : '' }} class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                                        <label for="is_shift_active" class="ml-2 block text-sm text-gray-900">
                                            {{ __('Aktifkan Shift Khusus') }}
                                        </label>
                                    </div>
                                </div>
                                <p class="text-xs text-gray-500 mt-2">*Jika dinonaktifkan, akan mengikuti jam default divisi atau sistem (08:00 - 16:00).</p>
                             </div>
                        </div>

                        <div class="flex items-center gap-4 mt-6">
                            <x-primary-button>{{ __('Update') }}</x-primary-button>
                            <a href="{{ route('admin.users.index') }}" class="text-gray-600 hover:text-gray-900">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
