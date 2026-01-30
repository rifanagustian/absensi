<x-app-layout>
    <div class="min-h-screen bg-gray-50 pb-12">
        <!-- Hero Section -->
        <div class="bg-gradient-to-r from-blue-600 to-indigo-700 pb-24 pt-12 rounded-b-[3rem] shadow-xl relative overflow-hidden">
            <!-- Decorative Circles -->
            <div class="absolute top-0 left-0 w-64 h-64 bg-white opacity-5 rounded-full -translate-x-1/2 -translate-y-1/2"></div>
            <div class="absolute bottom-0 right-0 w-96 h-96 bg-white opacity-5 rounded-full translate-x-1/3 translate-y-1/3"></div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 flex flex-col md:flex-row items-center justify-between gap-6">
                <div class="flex items-center gap-6">
                    <div class="relative">
                        @if(Auth::user()->profile_photo)
                            <img src="{{ asset('storage/' . Auth::user()->profile_photo) }}" class="w-24 h-24 rounded-full border-4 border-white/20 shadow-lg object-cover">
                        @else
                            <div class="w-24 h-24 rounded-full bg-white/10 border-4 border-white/20 flex items-center justify-center text-3xl font-bold text-white shadow-lg">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </div>
                        @endif
                        <div class="absolute bottom-1 right-1 w-6 h-6 bg-green-400 border-4 border-blue-700 rounded-full"></div>
                    </div>
                    <div class="text-center md:text-left">
                        <p class="text-blue-100 text-lg font-medium mb-1">Selamat Datang,</p>
                        <h1 class="text-3xl md:text-4xl font-bold text-white tracking-tight">{{ Auth::user()->name }}</h1>
                        <p class="text-blue-200 mt-2 flex items-center justify-center md:justify-start gap-2">
                             <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                             {{ Auth::user()->division ? Auth::user()->division->name : 'Peserta Magang' }}
                        </p>
                    </div>
                </div>

                <!-- Clock Widget -->
                <div class="bg-white/10 backdrop-blur-md border border-white/20 p-4 rounded-2xl text-center min-w-[150px]">
                    <div class="text-blue-100 text-sm font-medium mb-1">{{ \Carbon\Carbon::now()->format('l, d F Y') }}</div>
                     <div class="text-4xl font-mono font-bold text-white tracking-widest" id="clock">
                        {{ \Carbon\Carbon::now()->format('H:i') }}
                    </div>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-16 relative z-20">
            <!-- Main Actions -->
             <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                 <!-- Absensi Card -->
                 <a href="{{ route('attendance.index') }}" class="group bg-white rounded-2xl p-6 shadow-xl border border-gray-100 hover:shadow-2xl transition duration-300 transform hover:-translate-y-1 relative overflow-hidden">
                     <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition duration-300">
                         <svg class="w-32 h-32 text-blue-600 transform rotate-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                     </div>
                     <div class="relative z-10 flex flex-col h-full justify-between">
                         <div>
                             <div class="w-14 h-14 bg-blue-100 rounded-2xl flex items-center justify-center text-blue-600 mb-4 group-hover:scale-110 transition duration-300">
                                 <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                             </div>
                             <h3 class="text-xl font-bold text-gray-800 mb-1">Absensi Harian</h3>
                             <p class="text-gray-500 text-sm">Check-in kehadiran masuk dan pulang.</p>
                         </div>
                         <div class="mt-6 flex items-center text-blue-600 font-semibold text-sm group-hover:translate-x-2 transition duration-300">
                             Buka Absensi <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                         </div>
                     </div>
                 </a>

                 <!-- Izin Card -->
                  <a href="{{ route('attendance.index') }}#permissionFormSection" class="group bg-white rounded-2xl p-6 shadow-xl border border-gray-100 hover:shadow-2xl transition duration-300 transform hover:-translate-y-1 relative overflow-hidden">
                     <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition duration-300">
                         <svg class="w-32 h-32 text-orange-500 transform -rotate-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                     </div>
                     <div class="relative z-10 flex flex-col h-full justify-between">
                         <div>
                             <div class="w-14 h-14 bg-orange-100 rounded-2xl flex items-center justify-center text-orange-600 mb-4 group-hover:scale-110 transition duration-300">
                                 <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path></svg>
                             </div>
                             <h3 class="text-xl font-bold text-gray-800 mb-1">Izin / Sakit</h3>
                             <p class="text-gray-500 text-sm">Ajukan izin jika berhalangan hadir.</p>
                         </div>
                          <div class="mt-6 flex items-center text-orange-600 font-semibold text-sm group-hover:translate-x-2 transition duration-300">
                             Ajukan Izin <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                         </div>
                     </div>
                 </a>

                  <!-- Profile Card -->
                  <a href="{{ route('profile.edit') }}" class="group bg-white rounded-2xl p-6 shadow-xl border border-gray-100 hover:shadow-2xl transition duration-300 transform hover:-translate-y-1 relative overflow-hidden">
                     <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition duration-300">
                         <svg class="w-32 h-32 text-purple-600 transform rotate-45" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                     </div>
                     <div class="relative z-10 flex flex-col h-full justify-between">
                         <div>
                             <div class="w-14 h-14 bg-purple-100 rounded-2xl flex items-center justify-center text-purple-600 mb-4 group-hover:scale-110 transition duration-300">
                                 <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                             </div>
                             <h3 class="text-xl font-bold text-gray-800 mb-1">Pengaturan Profil</h3>
                             <p class="text-gray-500 text-sm">Update foto & data diri.</p>
                         </div>
                         <div class="mt-6 flex items-center text-purple-600 font-semibold text-sm group-hover:translate-x-2 transition duration-300">
                             Edit Profil <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                         </div>
                     </div>
                 </a>
             </div>

             <!-- Info Section or Stats -->
             <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
                    <h3 class="font-bold text-lg text-gray-800 mb-4 flex items-center">
                        <svg class="w-5 h-5 text-indigo-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Informasi Penting
                    </h3>
                    <div class="space-y-4">
                        <div class="flex bg-blue-50 p-4 rounded-xl items-start">
                             <div class="flex-shrink-0 text-blue-500 mt-1">
                                 <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                             </div>
                             <div class="ml-3">
                                 <h4 class="text-sm font-bold text-blue-800">Jam Kerja Shift</h4>
                                 <p class="text-xs text-blue-600 mt-1">Pagi: 07:00 - 14:00 | Siang: 14:00 - 21:00 | Malam: 21:00 - 07:00</p>
                             </div>
                        </div>
                        <div class="flex bg-green-50 p-4 rounded-xl items-start">
                             <div class="flex-shrink-0 text-green-500 mt-1">
                                 <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                             </div>
                             <div class="ml-3">
                                 <h4 class="text-sm font-bold text-green-800">Disiplin Absensi</h4>
                                 <p class="text-xs text-green-600 mt-1">Lakukan check-in 15 menit sebelum check-in dan jangan lupa check-out saat pulang.</p>
                             </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 flex flex-col justify-center">
                    <h3 class="font-bold text-lg text-gray-800 mb-4 text-center">Quote Hari Ini</h3>
                    <blockquote class="text-center italic text-gray-600 text-lg">
                        "Kesehatan adalah kekayaan terbesar, dan pelayanan adalah kehormatan tertinggi."
                    </blockquote>
                    <div class="text-center mt-4 font-bold text-indigo-600">- RSUD Soewandhie</div>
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
