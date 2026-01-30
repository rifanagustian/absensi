<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Panduan Fitur Aplikasi Absensi - RSUD Soewandhie</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .gradient-text {
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
            background-image: linear-gradient(135deg, #0d9488 0%, #2563eb 100%);
        }
    </style>
</head>
<body class="bg-slate-50 font-sans text-slate-800 antialiased">
    
    <!-- Navbar -->
    <nav class="bg-white border-b border-slate-200 sticky top-0 z-50 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center gap-3">
                     <a href="{{ url('/') }}" class="w-8 h-8 bg-gradient-to-br from-teal-500 to-blue-600 rounded-lg flex items-center justify-center text-white shadow-lg shadow-teal-500/30">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                     </a>
                     <span class="text-lg font-bold tracking-tight text-slate-800">Kembali ke Beranda</span>
                </div>
            </div>
        </div>
    </nav>

    <main class="py-12">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="text-center mb-16">
                <h1 class="text-4xl lg:text-5xl font-extrabold mb-6">
                    Panduan & <span class="gradient-text">Fitur Aplikasi</span>
                </h1>
                <p class="text-lg text-slate-500 max-w-2xl mx-auto">
                    Pelajari cara menggunakan sistem absensi magang RSUD Dr. M. Soewandhie dengan mudah, cepat, dan efisien.
                </p>
            </div>

            <!-- Features Grid -->
            <div class="grid md:grid-cols-2 gap-12">
                
                <!-- Feature 1: Absensi Realtime -->
                <div class="bg-white rounded-3xl p-8 shadow-xl shadow-slate-200/50 border border-slate-100 flex flex-col items-start gap-4 hover:border-teal-200 transition-colors">
                    <div class="w-14 h-14 bg-teal-50 rounded-2xl flex items-center justify-center text-teal-600 mb-2">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h3 class="text-2xl font-bold text-slate-800">1. Absensi Harian</h3>
                    <p class="text-slate-600 leading-relaxed">
                        Lakukan <strong>Check In</strong> saat datang dan <strong>Check Out</strong> saat pulang. 
                        Sistem mencatat waktu secara <em>real-time</em> menggunakan server time untuk mencegah manipulasi jam perangkat.
                    </p>
                    <div class="w-full bg-slate-50 p-4 rounded-xl border border-slate-200 mt-2 text-sm text-slate-500">
                        <span class="font-bold text-teal-600">Tips:</span> Pastikan jam kerja Anda sesuai. Keterlambatan >15 menit akan tercatat otomatis.
                    </div>
                </div>

                <!-- Feature 2: Tanda Tangan Digital -->
                <div class="bg-white rounded-3xl p-8 shadow-xl shadow-slate-200/50 border border-slate-100 flex flex-col items-start gap-4 hover:border-indigo-200 transition-colors">
                    <div class="w-14 h-14 bg-indigo-50 rounded-2xl flex items-center justify-center text-indigo-600 mb-2">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                    </div>
                    <h3 class="text-2xl font-bold text-slate-800">2. Validasi Tanda Tangan</h3>
                    <p class="text-slate-600 leading-relaxed">
                        Setiap absen wajib menyertakan <strong>Tanda Tangan Digital</strong> langsung di layar HP/Laptop Anda. 
                        Ini menjamin keaslian kehadiran peserta magang.
                    </p>
                     <div class="w-full bg-slate-50 p-4 rounded-xl border border-slate-200 mt-2 text-sm text-slate-500">
                        <span class="font-bold text-indigo-600">Info:</span> Tanda tangan disimpan aman dan tampil di laporan rekap bulanan.
                    </div>
                </div>

                <!-- Feature 3: Pengajuan Izin -->
                <div class="bg-white rounded-3xl p-8 shadow-xl shadow-slate-200/50 border border-slate-100 flex flex-col items-start gap-4 hover:border-blue-200 transition-colors">
                    <div class="w-14 h-14 bg-blue-50 rounded-2xl flex items-center justify-center text-blue-600 mb-2">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </div>
                    <h3 class="text-2xl font-bold text-slate-800">3. Izin & Sakit Online</h3>
                    <p class="text-slate-600 leading-relaxed">
                        Berhalangan hadir? Ajukan izin atau sakit langsung dari aplikasi. 
                        Upload bukti surat dokter (PDF/Foto) dan pantau status persetujuan dari Admin/Koordinator.
                    </p>
                </div>

                <!-- Feature 4: Shift Kerja Dinamis -->
                <div class="bg-white rounded-3xl p-8 shadow-xl shadow-slate-200/50 border border-slate-100 flex flex-col items-start gap-4 hover:border-amber-200 transition-colors">
                     <div class="w-14 h-14 bg-amber-50 rounded-2xl flex items-center justify-center text-amber-600 mb-2">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h3 class="text-2xl font-bold text-slate-800">4. Support Shift Kerja</h3>
                    <p class="text-slate-600 leading-relaxed">
                        Mendukung jadwal kerja non-kantoran (Shift Pagi/Sore/Malam). 
                        Jam masuk Anda akan disesuaikan dengan pengaturan shift masing-masing divisi untuk perhitungan terlambat yang adil.
                    </p>
                </div>
                
                 <!-- Feature 5: Koreksi Absensi -->
                <div class="bg-white rounded-3xl p-8 shadow-xl shadow-slate-200/50 border border-slate-100 flex flex-col items-start gap-4 hover:border-purple-200 transition-colors md:col-span-2">
                     <div class="w-14 h-14 bg-purple-50 rounded-2xl flex items-center justify-center text-purple-600 mb-2">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                    </div>
                    <h3 class="text-2xl font-bold text-slate-800">5. Lupa Absen? Koreksi Manual</h3>
                    <p class="text-slate-600 leading-relaxed">
                        Jika lupa Check-In/Out karena kendala teknis, Anda bisa mengajukan <strong>Koreksi Absensi Manual</strong>. 
                        Isi form tanggal & jam yang benar, lalu minta persetujuan Admin atau Koordinator.
                    </p>
                </div>

            </div>

            <!-- Call to Action -->
            <div class="mt-16 text-center bg-gradient-to-r from-teal-500 to-blue-600 rounded-3xl p-10 lg:p-16 text-white shadow-2xl relative overflow-hidden">
                <div class="absolute top-0 right-0 w-64 h-64 bg-white opacity-10 rounded-full -mr-16 -mt-16 blur-2xl"></div>
                <div class="absolute bottom-0 left-0 w-48 h-48 bg-white opacity-10 rounded-full -ml-10 -mb-10 blur-xl"></div>
                
                <h2 class="text-3xl font-bold mb-4 relative z-10">Siap Menggunakan Aplikasi?</h2>
                <p class="text-teal-100 mb-8 max-w-xl mx-auto relative z-10">Silakan login menggunakan akun yang telah didaftarkan untuk memulai absensi hari ini.</p>
                
                @auth
                     <a href="{{ route('dashboard') }}" class="inline-block bg-white text-teal-600 font-bold py-4 px-10 rounded-xl shadow-lg hover:shadow-xl hover:bg-slate-50 transition transform hover:-translate-y-1 relative z-10">
                        Buka Dashboard Saya
                    </a>
                @else
                    <a href="{{ route('login') }}" class="inline-block bg-white text-teal-600 font-bold py-4 px-10 rounded-xl shadow-lg hover:shadow-xl hover:bg-slate-50 transition transform hover:-translate-y-1 relative z-10">
                        Login Sekarang
                    </a>
                @endauth
            </div>

            <!-- Contact Support -->
            <div class="mt-12 text-center">
                <p class="text-slate-500 mb-4">Mengalami kendala teknis saat menggunakan aplikasi?</p>
                <a href="https://wa.me/6287701723283?text=Halo%20Admin,%20saya%20butuh%20bantuan%20terkait%20Aplikasi%20Absensi" target="_blank" class="inline-flex items-center gap-2 px-6 py-3 bg-green-50 text-green-700 rounded-full font-bold hover:bg-green-100 transition border border-green-200">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.017-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                    Hubungi Admin (0877-0172-3283)
                </a>
            </div>

        </div>
    </main>

    <footer class="bg-white border-t border-slate-200 py-8 mt-12">
        <div class="max-w-7xl mx-auto px-4 text-center text-slate-500 text-sm">
            &copy; {{ date('Y') }} IT RSUD Dr. M. Soewandhie. All rights reserved.
        </div>
    </footer>

</body>
</html>
