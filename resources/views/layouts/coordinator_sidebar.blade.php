<aside class="w-64 bg-white border-r border-gray-200 hidden md:block min-h-screen">
    <div class="py-6 px-4">
        <h3 class="text-lg font-bold text-gray-800 border-b pb-2 mb-4">Koordinator Menu</h3>
        <nav class="space-y-2">
            <a href="{{ route('coordinator.dashboard') }}" class="flex items-center px-4 py-2 text-gray-700 rounded-lg group hover:bg-blue-50 hover:text-blue-700 {{ request()->routeIs('coordinator.dashboard') ? 'bg-blue-50 text-blue-700 font-bold' : '' }}">
                <svg class="w-5 h-5 mr-3 text-gray-500 group-hover:text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                Dashboard
            </a>
            <a href="{{ route('attendance.index') }}" class="flex items-center px-4 py-2 text-gray-700 rounded-lg group hover:bg-blue-50 hover:text-blue-700 {{ request()->routeIs('attendance.*') ? 'bg-blue-50 text-blue-700 font-bold' : '' }}">
                <svg class="w-5 h-5 mr-3 text-gray-500 group-hover:text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                Cek Absensi Saya
            </a>
            <a href="{{ route('coordinator.attendance') }}" class="flex items-center px-4 py-2 text-gray-700 rounded-lg group hover:bg-blue-50 hover:text-blue-700 {{ request()->routeIs('coordinator.attendance') ? 'bg-blue-50 text-blue-700 font-bold' : '' }}">
                <svg class="w-5 h-5 mr-3 text-gray-500 group-hover:text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                Laporan Absensi (PDF/CSV)
            </a>
             <a href="{{ route('coordinator.permissions') }}" class="flex items-center px-4 py-2 text-gray-700 rounded-lg group hover:bg-blue-50 hover:text-blue-700 {{ request()->routeIs('coordinator.permissions') ? 'bg-blue-50 text-blue-700 font-bold' : '' }}">
                <svg class="w-5 h-5 mr-3 text-gray-500 group-hover:text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                Persetujuan Izin
            </a>
            @if(auth()->user()->division && auth()->user()->division->allows_manual_attendance)
            <a href="{{ route('coordinator.manual.create') }}" class="flex items-center px-4 py-2 text-gray-700 rounded-lg group hover:bg-blue-50 hover:text-blue-700 {{ request()->routeIs('coordinator.manual.*') ? 'bg-blue-50 text-blue-700 font-bold' : '' }}">
                <svg class="w-5 h-5 mr-3 text-gray-500 group-hover:text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                Pengajuan Lupa Absen
            </a>
            @endif
        </nav>
    </div>
</aside>
