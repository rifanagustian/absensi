<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Persetujuan Izin') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                            <span class="block sm:inline">{{ session('success') }}</span>
                        </div>
                    @endif

                    <h3 class="font-bold text-lg mb-4">Daftar Pengajuan Izin Menunggu Persetujuan</h3>

                    @if($permissions->isEmpty())
                        <p class="text-gray-500 text-center py-8 bg-gray-50 rounded-lg">Tidak ada pengajuan izin yang menunggu persetujuan.</p>
                    @else
                        <div class="grid grid-cols-1 gap-6">
                            @foreach($permissions as $permission)
                                <div class="border rounded-lg p-6 flex flex-col md:flex-row gap-6 items-start bg-gray-50">
                                    <div class="w-full md:w-1/3">
                                        @if($permission->permission_proof)
                                            <a href="{{ asset('storage/' . $permission->permission_proof) }}" target="_blank">
                                                <img src="{{ asset('storage/' . $permission->permission_proof) }}" class="rounded-lg shadow-sm w-full object-cover h-48 hover:opacity-90 transition" alt="Bukti Izin">
                                                <p class="text-xs text-center text-blue-500 mt-2">Klik untuk memperbesar</p>
                                            </a>
                                        @else
                                            <div class="bg-gray-200 h-48 rounded-lg flex items-center justify-center text-gray-500">Tidak ada foto</div>
                                        @endif
                                    </div>
                                    <div class="flex-1">
                                        <div class="flex justify-between items-start">
                                            <div>
                                                <h4 class="text-xl font-bold text-gray-800">{{ $permission->user->name }}</h4>
                                                <p class="text-sm text-gray-500">{{ \Carbon\Carbon::parse($permission->date)->format('l, d F Y') }}</p>
                                            </div>
                                            <span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-sm font-semibold uppercase">{{ $permission->permission_type }}</span>
                                        </div>
                                        
                                        <div class="mt-4 bg-white p-4 rounded border">
                                            <h5 class="text-sm font-bold text-gray-700 mb-1">Keterangan:</h5>
                                            <p class="text-gray-600 italic">"{{ $permission->permission_description }}"</p>
                                        </div>

                                        <div class="mt-6 flex gap-3">
                                            <form action="{{ route('coordinator.permissions.update', $permission->id) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="approved">
                                                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-6 rounded-lg transition">
                                                    ✔ Setujui
                                                </button>
                                            </form>

                                            <form action="{{ route('coordinator.permissions.update', $permission->id) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="rejected">
                                                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-6 rounded-lg transition" onclick="return confirm('Apakah Anda yakin ingin menolak izin ini?')">
                                                    ✖ Tolak
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
