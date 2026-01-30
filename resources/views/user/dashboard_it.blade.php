<x-app-layout>
    <div class="min-h-screen bg-slate-50 relative pb-12 overflow-hidden font-sans">
        
        <!-- Header Section -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-10 pb-12 relative z-10">
            <div class="flex flex-col md:flex-row justify-between items-end md:items-center gap-6">
                <div class="flex items-center gap-6">
                    <div class="relative group">
                        @if(Auth::user()->profile_photo)
                            <img src="{{ asset('storage/' . Auth::user()->profile_photo) }}" class="relative w-20 h-20 rounded-full border border-slate-200 shadow-sm object-cover">
                        @else
                            <div class="relative w-20 h-20 rounded-full bg-slate-100 border border-slate-200 flex items-center justify-center text-2xl font-bold text-slate-400">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </div>
                        @endif
                         <div class="absolute bottom-1 right-1 w-4 h-4 bg-green-500 border-2 border-white rounded-full"></div>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-slate-500 mb-1">Selamat Datang,</p>
                        <h1 class="text-2xl md:text-3xl font-bold text-slate-800 tracking-tight">{{ Auth::user()->name }}</h1>
                         <p class="text-slate-500 mt-1 text-sm font-medium flex items-center gap-2">
                             <span class="inline-block w-2 h-2 rounded-full bg-slate-300"></span>
                             Tenaga IT
                        </p>
                    </div>
                </div>

                <!-- Minimal Clock -->
                <div class="bg-white border border-slate-200 px-6 py-3 rounded-xl shadow-sm text-center">
                    <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Waktu Saat Ini</div>
                    <div class="text-3xl font-bold text-slate-800 font-mono" id="clock">
                        {{ \Carbon\Carbon::now()->format('H:i') }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Function Cards -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 relative z-20">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                
                <!-- Absensi Card -->
                <a href="{{ route('attendance.index') }}" class="group bg-white rounded-2xl p-6 shadow-sm border border-slate-100 hover:shadow-md hover:border-teal-200 transition-all duration-200">
                    <div class="flex items-center gap-4 mb-4">
                         <div class="w-12 h-12 bg-teal-50 text-teal-600 rounded-xl flex items-center justify-center group-hover:bg-teal-600 group-hover:text-white transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <h3 class="text-lg font-bold text-slate-800">Absensi Harian</h3>
                    </div>
                    <p class="text-slate-500 text-sm mb-4 leading-relaxed">Catat waktu kehadiran Anda hari ini.</p>
                     <div class="flex items-center text-sm font-semibold text-teal-600 group-hover:translate-x-1 transition-transform">
                        <span>Mulai Absen</span>
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                    </div>
                </a>

                <!-- Izin Card -->
                 <a href="{{ route('attendance.index') }}#permissionFormSection" class="group bg-white rounded-2xl p-6 shadow-sm border border-slate-100 hover:shadow-md hover:border-orange-200 transition-all duration-200">
                    <div class="flex items-center gap-4 mb-4">
                        <div class="w-12 h-12 bg-orange-50 text-orange-600 rounded-xl flex items-center justify-center group-hover:bg-orange-600 group-hover:text-white transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        </div>
                         <h3 class="text-lg font-bold text-slate-800">Pengajuan Izin</h3>
                    </div>
                    <p class="text-slate-500 text-sm mb-4 leading-relaxed">Formulir izin sakit atau keperluan lain.</p>
                    <div class="flex items-center text-sm font-semibold text-orange-600 group-hover:translate-x-1 transition-transform">
                        <span>Buat Pengajuan</span>
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                    </div>
                </a>

                <!-- Tech Status (Placeholder for IT Specific) -->
                <!-- Tech Status (Placeholder for IT Specific) -->
                 <div class="bg-gradient-to-br from-slate-900 to-slate-800 rounded-3xl p-8 shadow-xl shadow-slate-500/20 text-white relative overflow-hidden">
                    <div class="absolute top-0 right-0 p-4 opacity-10">
                        <svg class="w-32 h-32" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path></svg>
                    </div>
                    <div class="relative z-10">
                        <h3 class="text-lg font-bold text-white mb-4 flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></span> System Status
                        </h3>
                        <div class="space-y-4 font-mono text-sm max-w-[80%]">
                            <div class="flex justify-between border-b border-white/10 pb-2">
                                <span class="text-slate-400">Server</span>
                                <span class="text-green-400 font-bold">ONLINE</span>
                            </div>
                            <div class="flex justify-between border-b border-white/10 pb-2">
                                <span class="text-slate-400">Database</span>
                                <span class="text-green-400 font-bold">CONNECTED</span>
                            </div>
                        </div>
                    </div>
                 </div>
            </div>
        </div>

        <!-- Announcement Section -->
        @if(isset($announcements) && $announcements->count() > 0)
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-12 relative z-20">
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

        @php
                     $manualReqs = \App\Models\Attendance::where('user_id', Auth::id())->whereNotNull('manual_request_status')->get();
                     $hasManualRequests = $manualReqs->isNotEmpty();
                     
                     // Check if signature needed: (pending OR approved) AND (check_in set but no sig OR check_out set but no sig)
                     $needsSignatureCount = $manualReqs->filter(function($att) {
                        return in_array($att->manual_request_status, ['pending', 'approved']) && 
                               (($att->manual_check_in && !$att->check_in_signature) || 
                                ($att->manual_check_out && !$att->check_out_signature));
                     })->count();
                 @endphp
                 
                 <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6 relative z-20">
                     @if($hasManualRequests)
                     <!-- Manual Attendance Status Card (User) -->
                     <a href="{{ route('user.manual.index') }}" class="group relative {{ $needsSignatureCount > 0 ? 'bg-amber-50 border-amber-200 ring-2 ring-amber-400 ring-offset-2' : 'bg-white border-slate-100' }} rounded-3xl p-8 shadow-xl shadow-slate-200/50 border overflow-hidden hover:shadow-2xl hover:shadow-purple-500/20 transition-all duration-300 transform hover:-translate-y-1 block">
                        
                        @if($needsSignatureCount > 0)
                            <div class="absolute top-0 right-0 bg-red-500 text-white text-xs font-bold px-3 py-1 rounded-bl-xl shadow-md z-20 animate-pulse">
                                {{ $needsSignatureCount }} Perlu TTD!
                            </div>
                        @endif

                        <div class="absolute top-0 right-0 w-32 h-32 {{ $needsSignatureCount > 0 ? 'bg-amber-100' : 'bg-purple-50' }} rounded-bl-[100px] transition-all duration-300 group-hover:scale-110"></div>
                        <div class="relative z-10">
                            <div class="w-14 h-14 {{ $needsSignatureCount > 0 ? 'bg-amber-100 text-amber-600' : 'bg-purple-100 text-purple-600' }} rounded-2xl flex items-center justify-center mb-6 shadow-sm group-hover:bg-opacity-80 transition-colors duration-300">
                                 @if($needsSignatureCount > 0)
                                    <svg class="w-7 h-7 animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                 @else
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                                 @endif
                            </div>
                            <h3 class="text-xl font-bold {{ $needsSignatureCount > 0 ? 'text-amber-900' : 'text-slate-800' }} mb-2">
                                {{ $needsSignatureCount > 0 ? 'Tanda Tangan Pending' : 'Riwayat Lupa Absen' }}
                            </h3>
                            <p class="{{ $needsSignatureCount > 0 ? 'text-amber-800 font-medium' : 'text-slate-500' }} text-sm leading-relaxed mb-6">
                                {{ $needsSignatureCount > 0 ? "PENTING: Terdapat $needsSignatureCount pengajuan yang menunggu tanda tangan Anda." : 'Cek status pengajuan koreksi absensi manual Anda.' }}
                            </p>
                            <div class="flex items-center text-sm font-bold {{ $needsSignatureCount > 0 ? 'text-amber-700' : 'text-purple-600' }} transition-all duration-300 group-hover:translate-x-2">
                                {{ $needsSignatureCount > 0 ? 'Tanda Tangan Sekarang' : 'Lihat Status' }} <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                            </div>
                        </div>
                     </a>
                     @endif
                 </div>

            </div>
        </div>
    </div>
    
    <script>
        setInterval(() => {
            const now = new Date();
            document.getElementById('clock').innerText = now.toLocaleTimeString('en-GB', { timeZone: 'Asia/Jakarta', hour: '2-digit', minute: '2-digit' });
        }, 1000);
    </script>
</x-app-layout>
