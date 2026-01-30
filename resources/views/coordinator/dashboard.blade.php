<x-app-layout>
    <div class="min-h-screen bg-slate-50 relative pb-12 overflow-x-hidden font-sans">
        
        <!-- Animated Background Blobs -->
        <!-- Header Section -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-10 pb-8 relative z-10">
            <div class="flex flex-col md:flex-row justify-between items-end md:items-center gap-6">
                
                <div class="flex items-center gap-6">
                    <div class="relative group cursor-pointer" onclick="window.location='{{ route('profile.edit') }}'">
                        @if(Auth::user()->profile_photo)
                            <img src="{{ asset('storage/' . Auth::user()->profile_photo) }}" class="relative w-24 h-24 rounded-full border border-slate-200 shadow-sm object-cover">
                        @else
                            <div class="relative w-24 h-24 rounded-full bg-slate-100 border border-slate-200 flex items-center justify-center text-2xl font-bold text-slate-400">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </div>
                        @endif
                         <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition duration-300 z-10 pointer-events-none">
                             <span class="bg-black/70 text-white text-xs px-2 py-1 rounded-full backdrop-blur-sm">Edit</span>
                         </div>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-teal-600 uppercase tracking-wider mb-1">Dashboard Koordinator</p>
                        <h1 class="text-3xl md:text-4xl font-extrabold text-slate-800 tracking-tight mb-2">{{ Auth::user()->name }}</h1>
                        <span class="inline-flex items-center px-3 py-1 rounded-full bg-slate-100 text-slate-600 text-sm font-medium border border-slate-200 shadow-sm">
                            <svg class="w-4 h-4 mr-1.5 text-teal-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                            Divisi {{ Auth::user()->division ? Auth::user()->division->name : '-' }}
                        </span>
                    </div>
                </div>

                <!-- Modern Clock -->
                <div class="text-center md:text-right bg-white border border-slate-200 px-6 py-4 rounded-xl shadow-sm">
                    <div class="text-slate-500 font-medium mb-1 text-sm">{{ \Carbon\Carbon::now()->format('l, d F Y') }}</div>
                     <div class="text-slate-800 px-2 py-1 font-mono text-3xl font-bold tracking-wider inline-block min-w-[120px] text-center" id="clock">
                        {{ \Carbon\Carbon::now()->format('H:i') }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content Grid -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
             <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                 
                 <!-- Actions Column -->
                 <div class="lg:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-6">
                    
                    <!-- Card: Catat Kehadiran -->
                    <a href="{{ route('attendance.index') }}" class="group bg-white rounded-2xl p-6 shadow-sm border border-slate-100 hover:shadow-md hover:border-teal-200 transition-all duration-200">
                        <div class="flex items-center gap-4 mb-4">
                            <div class="w-12 h-12 bg-teal-50 text-teal-600 rounded-xl flex items-center justify-center group-hover:bg-teal-600 group-hover:text-white transition-colors">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <h3 class="text-lg font-bold text-slate-800">Catat Kehadiran</h3>
                        </div>
                        <p class="text-slate-500 text-sm mb-4 line-clamp-2">Lakukan check-in atau check-out harian.</p>
                        <span class="inline-flex items-center text-sm font-semibold text-teal-600 group-hover:translate-x-1 transition-transform">
                            Akses Sekarang <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        </span>
                    </a>

                    <!-- Card: Laporan -->
                    <a href="{{ route('coordinator.attendance') }}" class="group bg-white rounded-2xl p-6 shadow-sm border border-slate-100 hover:shadow-md hover:border-blue-200 transition-all duration-200">
                        <div class="flex items-center gap-4 mb-4">
                            <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center group-hover:bg-blue-600 group-hover:text-white transition-colors">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            </div>
                            <h3 class="text-lg font-bold text-slate-800">Laporan Divisi</h3>
                        </div>
                        <p class="text-slate-500 text-sm mb-4 line-clamp-2">Pantau kehadiran staff divisi Anda.</p>
                        <span class="inline-flex items-center text-sm font-semibold text-blue-600 group-hover:translate-x-1 transition-transform">
                            Lihat Data <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        </span>
                    </a>

                    <!-- Card: Approval Izin -->
                    <a href="{{ route('coordinator.permissions') }}" class="group bg-white rounded-2xl p-6 shadow-sm border border-slate-100 hover:shadow-md hover:border-amber-200 transition-all duration-200">
                        <div class="flex items-center gap-4 mb-4">
                            <div class="w-12 h-12 bg-amber-50 text-amber-600 rounded-xl flex items-center justify-center group-hover:bg-amber-600 group-hover:text-white transition-colors">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <h3 class="text-lg font-bold text-slate-800">Approval Izin</h3>
                        </div>
                        <p class="text-slate-500 text-sm mb-4 line-clamp-2">Tinjau pengajuan izin pegawai.</p>
                        <span class="inline-flex items-center text-sm font-semibold text-amber-600 group-hover:translate-x-1 transition-transform">
                            Tinjau <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        </span>
                    </a>
                    
                    @if(auth()->user()->division && auth()->user()->division->allows_manual_attendance)
                    <!-- Card: Lupa Absen -->
                    <a href="{{ route('coordinator.manual.create') }}" class="group bg-white rounded-2xl p-6 shadow-sm border border-slate-100 hover:shadow-md hover:border-purple-200 transition-all duration-200">
                        <div class="flex items-center gap-4 mb-4">
                            <div class="w-12 h-12 bg-purple-50 text-purple-600 rounded-xl flex items-center justify-center group-hover:bg-purple-600 group-hover:text-white transition-colors">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                            </div>
                            <h3 class="text-lg font-bold text-slate-800">Input Lupa Absen</h3>
                        </div>
                        <p class="text-slate-500 text-sm mb-4 line-clamp-2">Formulir manual untuk staff lupa absen.</p>
                        <span class="inline-flex items-center text-sm font-semibold text-purple-600 group-hover:translate-x-1 transition-transform">
                            Buat Input <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        </span>
                    </a>
                    @endif
                 </div>

                 <!-- Stats Column -->
                 <div class="lg:col-span-1">
                     <div class="bg-white/70 backdrop-blur-xl border border-white/50 rounded-[2rem] shadow-xl shadow-slate-200/50 p-8 h-full">
                        <h4 class="font-bold text-slate-800 text-xl mb-6 flex items-center">
                            <span class="w-2 h-8 bg-indigo-500 rounded-full mr-3"></span>
                            Statistik Hari Ini
                        </h4>
                        
                        <div class="space-y-4">
                            <!-- Total Staff -->
                            <div class="flex items-center justify-between p-4 bg-white rounded-2xl shadow-sm border border-slate-100">
                                <div class="flex items-center gap-3">
                                    <div class="p-2 bg-slate-100 rounded-lg text-slate-600">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                    </div>
                                    <span class="text-slate-600 font-medium text-sm">Total Staff</span>
                                </div>
                                <span class="text-xl font-bold text-slate-800">{{ $stats['total_users'] }}</span>
                            </div>

                            <!-- Hadir -->
                            <div class="flex items-center justify-between p-4 bg-green-50/50 rounded-2xl border border-green-100">
                                <span class="text-green-700 font-medium text-sm flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-green-500"></span> Hadir
                                </span>
                                <span class="text-xl font-bold text-green-700">{{ $stats['present'] }}</span>
                            </div>

                             <!-- Terlambat -->
                            <div class="flex items-center justify-between p-4 bg-yellow-50/50 rounded-2xl border border-yellow-100">
                                <span class="text-yellow-700 font-medium text-sm flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-yellow-500"></span> Terlambat
                                </span>
                                <span class="text-xl font-bold text-yellow-700">{{ $stats['late'] }}</span>
                            </div>

                             <!-- Izin -->
                            <div class="flex items-center justify-between p-4 bg-blue-50/50 rounded-2xl border border-blue-100">
                                <span class="text-blue-700 font-medium text-sm flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-blue-500"></span> Izin
                                </span>
                                <span class="text-xl font-bold text-blue-700">{{ $stats['permission'] }}</span>
                            </div>

                             <!-- Belum Absen -->
                            <div class="flex items-center justify-between p-4 bg-red-50/50 rounded-2xl border border-red-100">
                                <span class="text-red-700 font-medium text-sm flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-red-500"></span> Belum Absen
                                </span>
                                <span class="text-xl font-bold text-red-700">{{ $stats['absent'] }}</span>
                            </div>
                        </div>

                        <!-- Mini Chart Visual -->
                        <div class="mt-6 pt-6 border-t border-slate-100">
                             <div class="text-center text-xs text-slate-400 mb-2">Persentase Kehadiran</div>
                             <div class="h-3 w-full bg-slate-100 rounded-full overflow-hidden flex">
                                 @php
                                     $total = $stats['total_users'] > 0 ? $stats['total_users'] : 1;
                                     $presentPercent = ($stats['present'] / $total) * 100;
                                     $latePercent = ($stats['late'] / $total) * 100;
                                     $permissionPercent = ($stats['permission'] / $total) * 100;
                                 @endphp
                                 <div style="width: {{ $presentPercent }}%" class="h-full bg-green-500"></div>
                                 <div style="width: {{ $latePercent }}%" class="h-full bg-yellow-400"></div>
                                 <div style="width: {{ $permissionPercent }}%" class="h-full bg-blue-400"></div>
                             </div>
                        </div>
                    </div>
                 </div>
             </div>
        </div>
        <!-- Announcement Section -->
        @if(isset($announcements) && $announcements->count() > 0)
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-12 relative z-10">
             <div class="bg-white rounded-[2.5rem] p-8 md:p-10 shadow-xl shadow-slate-200/50 border border-slate-100">
                <h3 class="text-2xl font-bold text-slate-800 mb-8 flex items-center gap-3">
                    <span class="p-3 bg-yellow-100 rounded-2xl text-yellow-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path></svg>
                    </span>
                    Pengumuman Terbaru
                </h3>

                <div class="space-y-6">
                    @foreach($announcements as $announcement)
                        <div class="group bg-slate-50 border border-slate-100 hover:border-indigo-200 hover:shadow-lg hover:shadow-indigo-500/10 rounded-3xl p-6 transition-all duration-300">
                            <div class="flex flex-col md:flex-row justify-between md:items-start gap-4 mb-3">
                                <h4 class="text-lg font-bold text-slate-800 group-hover:text-indigo-700 transition-colors">{{ $announcement->title }}</h4>
                                <span class="px-3 py-1 bg-white border border-slate-200 rounded-full text-xs font-bold text-slate-500 whitespace-nowrap shadow-sm">
                                    {{ $announcement->created_at->format('d M Y, H:i') }}
                                </span>
                            </div>
                            <div class="prose prose-sm text-slate-600 max-w-none">
                                {!! nl2br(e($announcement->content)) !!}
                            </div>
                        </div>
                    @endforeach
                </div>
             </div>
        </div>
        @endif
    </div>
</x-app-layout>

<script>
    setInterval(() => {
        const now = new Date();
        document.getElementById('clock').innerText = now.toLocaleTimeString('en-GB', { 
            timeZone: 'Asia/Jakarta', 
            hour: '2-digit', 
            minute: '2-digit',
            hour12: false
        }).replace('.', ':'); // Ensure colon separator just in case
    }, 1000);
</script>
