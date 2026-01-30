<x-app-layout>
    <div class="min-h-screen bg-teal-50 pb-12">
        <!-- Hero Section -->
        <div class="bg-gradient-to-r from-teal-500 to-emerald-600 pb-24 pt-12 rounded-b-[3rem] shadow-xl relative overflow-hidden">
             <!-- Background Pattern -->
            <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(#ffffff 2px, transparent 2px); background-size: 30px 30px;"></div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 flex flex-col md:flex-row items-center justify-between gap-6">
                <div class="flex items-center gap-6">
                    <div class="relative">
                        @if(Auth::user()->profile_photo)
                            <img src="{{ asset('storage/' . Auth::user()->profile_photo) }}" class="w-24 h-24 rounded-full border-4 border-white/30 shadow-lg object-cover">
                        @else
                             <div class="w-24 h-24 rounded-full bg-white/20 border-4 border-white/30 flex items-center justify-center text-3xl font-bold text-white shadow-lg">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </div>
                        @endif
                         <div class="absolute bottom-0 right-0 w-8 h-8 bg-red-500 border-4 border-teal-500 rounded-full flex items-center justify-center text-white font-bold text-xs" title="Emergency Ready">+</div>
                    </div>
                    <div class="text-center md:text-left">
                        <p class="text-teal-100 text-lg font-medium mb-1">Selamat Bertugas,</p>
                        <h1 class="text-3xl md:text-4xl font-bold text-white tracking-tight">{{ Auth::user()->name }}</h1>
                        <p class="text-teal-50 mt-2 flex items-center justify-center md:justify-start gap-2">
                             <span class="bg-white/20 px-2 py-0.5 rounded text-sm">Tenaga Medis</span>
                        </p>
                    </div>
                </div>

                <!-- Clock Widget -->
                <div class="bg-white/10 backdrop-blur-md border border-white/20 p-4 rounded-2xl text-center min-w-[150px]">
                    <div class="text-teal-50 text-sm font-medium mb-1">{{ \Carbon\Carbon::now()->format('d M Y') }}</div>
                     <div class="text-4xl font-bold text-white tracking-wide" id="clock">
                        {{ \Carbon\Carbon::now()->format('H:i') }}
                    </div>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-16 relative z-20">
            <!-- Main Actions -->
             <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                 <!-- Absensi Card -->
                 <a href="{{ route('attendance.index') }}" class="group bg-white rounded-2xl p-6 shadow-xl border-t-4 border-teal-500 hover:shadow-2xl transition duration-300 transform hover:-translate-y-1 relative">
                     <div class="flex items-center justify-between mb-4">
                         <div class="w-12 h-12 bg-teal-100 rounded-full flex items-center justify-center text-teal-600">
                              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                         </div>
                         <span class="text-xs font-bold text-teal-500 bg-teal-50 px-2 py-1 rounded-full uppercase">Wajib</span>
                     </div>
                     <h3 class="text-xl font-bold text-gray-800 mb-1">Absensi Jaga</h3>
                     <p class="text-gray-500 text-sm">Catat kehadiran shift pagi/siang/malam.</p>
                 </a>

                 <!-- Izin Card -->
                  <a href="{{ route('attendance.index') }}#permissionFormSection" class="group bg-white rounded-2xl p-6 shadow-xl border-t-4 border-orange-500 hover:shadow-2xl transition duration-300 transform hover:-translate-y-1 relative">
                     <div class="flex items-center justify-between mb-4">
                         <div class="w-12 h-12 bg-orange-100 rounded-full flex items-center justify-center text-orange-600">
                             <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                         </div>
                     </div>
                     <h3 class="text-xl font-bold text-gray-800 mb-1">Izin / Sakit</h3>
                     <p class="text-gray-500 text-sm">Formulir ketidakhadiran dinas.</p>
                 </a>

                  <!-- Profile Card -->
                  <a href="{{ route('profile.edit') }}" class="group bg-white rounded-2xl p-6 shadow-xl border-t-4 border-pink-500 hover:shadow-2xl transition duration-300 transform hover:-translate-y-1 relative">
                     <div class="flex items-center justify-between mb-4">
                         <div class="w-12 h-12 bg-pink-100 rounded-full flex items-center justify-center text-pink-600">
                             <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                         </div>
                     </div>
                     <h3 class="text-xl font-bold text-gray-800 mb-1">Profil Saya</h3>
                     <p class="text-gray-500 text-sm">Update data diri & foto.</p>
                 </a>
             </div>

             <!-- Info List -->
             <div class="bg-white rounded-2xl shadow-xl p-6 border border-gray-100">
                 <h3 class="font-bold text-lg text-gray-800 mb-4 border-b pb-2">Pengingat Protokol</h3>
                 <ul class="space-y-3">
                     <li class="flex items-center text-gray-600">
                         <svg class="w-5 h-5 text-green-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                         <span>Cuci tangan sebelum dan sesudah tindakan.</span>
                     </li>
                      <li class="flex items-center text-gray-600">
                         <svg class="w-5 h-5 text-green-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                         <span>Gunakan APD lengkap sesuai zona.</span>
                     </li>
                      <li class="flex items-center text-gray-600">
                         <svg class="w-5 h-5 text-green-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                         <span>Lakukan operan jaga dengan teliti.</span>
                     </li>
                 </ul>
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
