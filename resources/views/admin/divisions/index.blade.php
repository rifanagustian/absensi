<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Admin - Manajemen Divisi / Unit Kerja') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-bold">Daftar Divisi</h3>
                        <a href="{{ route('admin.divisions.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700">Tambah Divisi Baru</a>
                    </div>

                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                            <span class="block sm:inline">{{ session('success') }}</span>
                        </div>
                    @endif

                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white border border-gray-200">
                            <thead>
                                <tr>
                                    <th class="py-2 px-4 border-b text-left">ID</th>
                                    <th class="py-2 px-4 border-b text-left">Nama Divisi</th>
                                    <th class="py-2 px-4 border-b text-center">Fitur Lupa Absen</th>
                                    <th class="py-2 px-4 border-b text-left">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($divisions as $division)
                                    <tr>
                                        <td class="py-2 px-4 border-b">{{ $division->id }}</td>
                                        <td class="py-2 px-4 border-b">{{ $division->name }}</td>
                                        <td class="py-2 px-4 border-b text-center">
                                            <form action="{{ route('admin.divisions.toggle-manual', $division) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" 
                                                    class="px-3 py-1 rounded-full text-xs font-bold transition {{ $division->allows_manual_attendance ? 'bg-green-100 text-green-700 hover:bg-green-200' : 'bg-gray-100 text-gray-500 hover:bg-gray-200' }}">
                                                    {{ $division->allows_manual_attendance ? 'AKTIF' : 'NONAKTIF' }}
                                                </button>
                                            </form>
                                        </td>
                                        <td class="py-2 px-4 border-b flex space-x-2">
                                            <a href="{{ route('admin.divisions.edit', $division) }}" class="text-blue-600 hover:text-blue-900">Edit</a>
                                            <form action="{{ route('admin.divisions.destroy', $division) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus divisi ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-900">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
