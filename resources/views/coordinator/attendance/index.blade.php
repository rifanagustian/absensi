<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Rekap Absensi Divisi') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <!-- Filter & Export -->
                    <div class="mb-6 p-4 bg-gray-50 rounded-lg border">
                        <form action="{{ route('coordinator.attendance.export') }}" method="GET" class="flex flex-wrap items-end gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Mulai</label>
                                <input type="date" name="start_date" value="{{ request('start_date', \Carbon\Carbon::now()->startOfMonth()->toDateString()) }}" class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Selesai</label>
                                <input type="date" name="end_date" value="{{ request('end_date', \Carbon\Carbon::now()->endOfWeek()->toDateString()) }}" class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            </div>
                            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700">Export CSV</button>
                            <a href="#" onclick="this.href='{{ route('coordinator.attendance.print') }}' + window.location.search; return true;" class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700 flex items-center">
                                Export PDF
                            </a>
                        </form>
                    </div>

                    <!-- Table (Displaying today's or selected date attendance for quick view) -->
                    <h3 class="font-bold text-lg mb-4">Absensi Hari Ini ({{ \Carbon\Carbon::today()->format('d M Y') }})</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white border border-gray-200">
                            <thead>
                                <tr>
                                    <th class="py-2 px-4 border-b text-left">Nama Pegawai</th>
                                    <th class="py-2 px-4 border-b text-left">Jam Masuk</th>
                                    <th class="py-2 px-4 border-b text-left">Jam Pulang</th>
                                    <th class="py-2 px-4 border-b text-left">Status</th>
                                    <th class="py-2 px-4 border-b text-left">Tanda Tangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($attendances as $attendance)
                                    <tr>
                                        <td class="py-2 px-4 border-b">{{ $attendance->user->name }}</td>
                                        <td class="py-2 px-4 border-b text-green-600 font-bold">{{ $attendance->check_in_time }}</td>
                                        <td class="py-2 px-4 border-b text-red-600 font-bold">{{ $attendance->check_out_time ?? '-' }}</td>
                                        <td class="py-2 px-4 border-b">
                                            <span class="px-2 py-1 rounded text-xs text-white {{ $attendance->status == 'late' ? 'bg-red-500' : 'bg-green-500' }}">
                                                {{ ucfirst($attendance->status) }}
                                            </span>
                                        </td>
                                        <td class="py-2 px-4 border-b">
                                            @if($attendance->check_in_signature)
                                                <img src="{{ $attendance->check_in_signature }}" class="h-8 border bg-white" alt="Sig">
                                            @else
                                                -
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="py-4 px-4 text-center text-gray-500">Belum ada data absensi hari ini.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
