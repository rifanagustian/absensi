<aside class="w-64 bg-white border-r border-gray-200 hidden md:block min-h-screen">
    <div class="py-6 px-4">
        <h3 class="text-lg font-bold text-gray-800 border-b pb-2 mb-4">Admin Menu</h3>
        <nav class="space-y-2">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-2 text-gray-700 bg-gray-100 rounded-lg group hover:bg-indigo-50 hover:text-indigo-700 {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-50 text-indigo-700 font-bold' : '' }}">
                <svg class="w-5 h-5 mr-3 text-gray-500 group-hover:text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                Dashboard
            </a>
            <a href="{{ route('admin.users.index') }}" class="flex items-center px-4 py-2 text-gray-700 rounded-lg group hover:bg-indigo-50 hover:text-indigo-700 {{ request()->routeIs('admin.users.*') ? 'bg-indigo-50 text-indigo-700 font-bold' : '' }}">
                <svg class="w-5 h-5 mr-3 text-gray-500 group-hover:text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                Manajemen User
            </a>
            <a href="{{ route('admin.divisions.index') }}" class="flex items-center px-4 py-2 text-gray-700 rounded-lg group hover:bg-indigo-50 hover:text-indigo-700 {{ request()->routeIs('admin.divisions.*') ? 'bg-indigo-50 text-indigo-700 font-bold' : '' }}">
                 <svg class="w-5 h-5 mr-3 text-gray-500 group-hover:text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                Manajemen Divisi
            </a>
            <a href="{{ route('admin.manual.index') }}" class="flex items-center px-4 py-2 text-gray-700 rounded-lg group hover:bg-indigo-50 hover:text-indigo-700 {{ request()->routeIs('admin.manual.*') ? 'bg-indigo-50 text-indigo-700 font-bold' : '' }}">
                 <svg class="w-5 h-5 mr-3 text-gray-500 group-hover:text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                Approval Lupa Absen
            </a>
            <a href="{{ route('admin.announcements.index') }}" class="flex items-center px-4 py-2 text-gray-700 rounded-lg group hover:bg-indigo-50 hover:text-indigo-700 {{ request()->routeIs('admin.announcements.*') ? 'bg-indigo-50 text-indigo-700 font-bold' : '' }}">
                 <svg class="w-5 h-5 mr-3 text-gray-500 group-hover:text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path></svg>
                Pengumuman
            </a>
        </nav>
    </div>
</aside>
