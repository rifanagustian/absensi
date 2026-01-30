<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Persetujuan Lupa Absen') }}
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

                    <h3 class="font-bold text-lg mb-4">Pengajuan Lupa Absen (Manual)</h3>

                    @if($requests->isEmpty())
                        <p class="text-gray-500 text-center py-8 bg-gray-50 rounded-lg">Tidak ada pengajuan pending.</p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full text-sm text-left">
                                <thead class="bg-gray-50 uppercase font-bold text-xs text-gray-500">
                                    <tr>
                                        <th class="px-4 py-3">Tanggal</th>
                                        <th class="px-4 py-3">Nama Pegawai / Divisi</th>
                                        <th class="px-4 py-3">Waktu Diajukan</th>
                                        <th class="px-4 py-3">Alasan</th>
                                        <th class="px-4 py-3 text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @foreach($requests as $req)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-4 py-3 font-semibold">{{ \Carbon\Carbon::parse($req->date)->format('d M Y') }}</td>
                                            <td class="px-4 py-3">
                                                <div class="font-bold">{{ $req->user->name }}</div>
                                                <div class="text-xs text-gray-500">{{ $req->user->division ? $req->user->division->name : '-' }}</div>
                                            </td>
                                            <td class="px-4 py-3">
                                                In: <span class="font-mono text-green-600 font-bold bg-green-50 px-2 rounded">{{ $req->manual_check_in ?? '-' }}</span> <br>
                                                Out: <span class="font-mono text-red-600 font-bold bg-red-50 px-2 rounded">{{ $req->manual_check_out ?? '-' }}</span>
                                            </td>
                                            <td class="px-4 py-3 italic text-gray-600 max-w-xs">{{ $req->manual_reason }}</td>
                                            <td class="px-4 py-3 text-right flex justify-end gap-2">
                                                <form action="{{ route('admin.manual.update', $req->id) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="approved">
                                                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-1 px-3 rounded text-xs transition">
                                                        SETUJUI
                                                    </button>
                                                </form>

                                                <form action="{{ route('admin.manual.update', $req->id) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="rejected">
                                                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold py-1 px-3 rounded text-xs transition" onclick="return confirm('Tolak pengajuan ini?')">
                                                        TOLAK
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
