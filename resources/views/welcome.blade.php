<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0, viewport-fit=cover">
        <meta name="theme-color" content="#ffffff">
        <meta name="apple-mobile-web-app-capable" content="yes">
        <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
        <title>{{ config('app.name', 'RSUD Soewandhie') }}</title>
        <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>🔍</text></svg>">
        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,800&display=swap" rel="stylesheet" />
        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            .glass-effect {
                background: rgba(255, 255, 255, 0.7);
                backdrop-filter: blur(10px);
                -webkit-backdrop-filter: blur(10px);
                border: 1px solid rgba(255, 255, 255, 0.5);
            }
            .gradient-text {
                background-clip: text;
                -webkit-background-clip: text;
                color: transparent;
                background-image: linear-gradient(135deg, #0d9488 0%, #2563eb 100%);
            }
            .blob {
                position: absolute;
                filter: blur(80px);
                z-index: 0;
                opacity: 0.6;
                animation: float 10s ease-in-out infinite;
            }
            @keyframes float {
                0% { transform: translate(0px, 0px) scale(1); }
                33% { transform: translate(30px, -50px) scale(1.1); }
                66% { transform: translate(-20px, 20px) scale(0.9); }
                100% { transform: translate(0px, 0px) scale(1); }
            }
        </style>
    </head>
    <body class="antialiased font-sans text-gray-900 bg-slate-50 relative overflow-x-hidden min-h-screen flex flex-col">
        
        <!-- Animated Background Blobs -->
        <div class="blob bg-teal-200 w-96 h-96 rounded-full top-0 left-0 -translate-x-1/2 -translate-y-1/2"></div>
        <div class="blob bg-blue-200 w-[500px] h-[500px] rounded-full bottom-0 right-0 translate-x-1/3 translate-y-1/3 animation-delay-2000"></div>
        <div class="blob bg-indigo-200 w-80 h-80 rounded-full top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 opacity-30"></div>

        <!-- Navbar -->
        <nav class="relative z-50 max-w-7xl mx-auto w-full px-6 py-6 flex justify-between items-center">
            <div class="flex items-center gap-3">
                 <div class="w-10 h-10 bg-gradient-to-br from-teal-500 to-blue-600 rounded-xl flex items-center justify-center text-white shadow-lg shadow-teal-500/30">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                 </div>
                 <span class="text-xl font-bold tracking-tight text-gray-800">RSUD Soewandhie</span>
            </div>
            
            <div class="hidden md:flex items-center gap-6">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="font-medium text-gray-600 hover:text-teal-600 transition">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="font-medium text-gray-600 hover:text-teal-600 transition">Masuk</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="group relative px-6 py-2.5 bg-gray-900 text-white font-semibold rounded-full overflow-hidden transition-all hover:shadow-xl hover:shadow-gray-900/20 hover:-translate-y-0.5">
                                <span class="relative z-10">Daftar Akun</span>
                                <div class="absolute inset-0 h-full w-full scale-0 rounded-full transition-all duration-300 group-hover:scale-100 group-hover:bg-gray-800"></div>
                            </a>
                        @endif
                    @endauth
                @endif
            </div>
        </nav>

        <!-- Hero Section -->
        <main class="flex-1 relative z-10 flex flex-col justify-center px-6 lg:px-8 pb-20 pt-10">
            <div class="max-w-7xl mx-auto w-full grid lg:grid-cols-2 gap-16 items-center">
                
                <!-- Left Content -->
                <div class="space-y-8 text-center lg:text-left">
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white border border-gray-200 shadow-sm text-sm font-medium text-gray-600 mb-4 animate-fade-in-up">
                        <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
                        Sistem Absensi Online Terintegrasi
                    </div>
                    
                    <h1 class="text-5xl lg:text-7xl font-extrabold tracking-tight text-gray-900 leading-[1.1]">
                        Efisiensi Magang <br>
                        <span class="gradient-text">Dimulai Disini.</span>
                    </h1>
                    
                    <p class="text-lg text-gray-600 leading-relaxed max-w-2xl mx-auto lg:mx-0">
                        Platform manajemen kehadiran modern untuk peserta magang di RSUD Dr. M. Soewandhie Surabaya. Pantau jadwal, ajukan izin, dan rekap kehadiran secara realtime dan akurat.
                    </p>

                    <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start pt-4">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="px-8 py-4 bg-teal-600 text-white rounded-2xl font-bold shadow-xl shadow-teal-500/20 hover:bg-teal-700 transition transform hover:-translate-y-1 flex items-center justify-center gap-2">
                                Akses Dashboard
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="px-8 py-4 bg-gradient-to-r from-teal-600 to-blue-600 text-white rounded-2xl font-bold shadow-xl shadow-blue-500/20 hover:shadow-2xl transition transform hover:-translate-y-1 flex items-center justify-center gap-2">
                                Login Peserta Magang
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path></svg>
                            </a>
                        @endauth
                        <a href="{{ route('features') }}" class="px-8 py-4 bg-white text-gray-700 border border-gray-200 rounded-2xl font-bold hover:bg-gray-50 transition transform hover:-translate-y-1 flex items-center justify-center">
                            Pelajari Fitur
                        </a>
                    </div>

                    <div class="pt-8 flex items-center justify-center lg:justify-start gap-4 opacity-80 mt-auto">
                        <!-- Hospital Icon -->
                        <div class="p-2 bg-rose-50 rounded-lg text-rose-500">
                             <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                        </div>
                        <!-- Verified Icon -->
                         <div class="p-2 bg-blue-50 rounded-lg text-blue-500">
                             <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                        </div>
                        <!-- Team Icon -->
                         <div class="p-2 bg-teal-50 rounded-lg text-teal-500">
                             <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        </div>

                        <span class="text-sm font-medium text-gray-400 pl-4 border-l border-gray-300 ml-2">Absensi Magang Rsud Soewandhie</span>
                    </div>
                </div>

                <!-- Right Visual -->
                <div class="relative hidden lg:block">
                    <!-- Cards Composition -->
                    <div class="relative w-full max-w-lg mx-auto perspective-1000">
                        <!-- Card 1: Back Background -->
                        <div class="absolute top-0 right-0 w-72 h-80 bg-gradient-to-br from-blue-100 to-indigo-50 rounded-3xl transform rotate-6 translate-x-10 translate-y-[-20px] shadow-lg border border-white/50"></div>
                        
                        <!-- Card 2: Main UI -->
                        <div class="relative glass-effect rounded-3xl p-6 shadow-2xl border border-white/60 transform transition hover:scale-[1.02] duration-500">
                            <!-- Fake UI Header -->
                            <div class="flex items-center justify-between mb-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-gray-200 overflow-hidden">
                                        <svg class="w-full h-full text-gray-400" fill="currentColor" viewBox="0 0 24 24"><path d="M24 20.993V24H0v-2.996A14.977 14.977 0 0112.004 15c4.904 0 9.26 2.354 11.996 5.993zM16.002 8.999a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                                    </div>
                                    <div>
                                        <div class="h-2.5 w-24 bg-gray-800 rounded-full mb-1.5"></div>
                                        <div class="h-2 w-16 bg-gray-400 rounded-full"></div>
                                    </div>
                                </div>
                                <div class="w-8 h-8 rounded-full bg-teal-50 text-teal-600 flex items-center justify-center">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                                </div>
                            </div>

                            <!-- Fake Stats Grid -->
                            <div class="grid grid-cols-2 gap-4 mb-6">
                                <div class="p-4 rounded-2xl bg-teal-50 border border-teal-100">
                                    <div class="w-8 h-8 rounded-lg bg-teal-500/20 text-teal-600 flex items-center justify-center mb-2">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    </div>
                                    <div class="h-5 w-8 bg-teal-900/10 rounded mb-1"></div>
                                    <div class="h-2 w-12 bg-teal-900/10 rounded"></div>
                                </div>
                                <div class="p-4 rounded-2xl bg-blue-50 border border-blue-100">
                                    <div class="w-8 h-8 rounded-lg bg-blue-500/20 text-blue-600 flex items-center justify-center mb-2">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    </div>
                                    <div class="h-5 w-8 bg-blue-900/10 rounded mb-1"></div>
                                    <div class="h-2 w-12 bg-blue-900/10 rounded"></div>
                                </div>
                            </div>

                            <!-- Fake List -->
                            <div class="space-y-3">
                                <div class="flex items-center gap-3 p-3 rounded-xl bg-white border border-gray-100 shadow-sm">
                                    <div class="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center text-green-600 text-xs font-bold">IN</div>
                                    <div class="flex-1">
                                        <div class="h-2 w-20 bg-gray-200 rounded-full mb-1"></div>
                                        <div class="h-1.5 w-12 bg-gray-100 rounded-full"></div>
                                    </div>
                                    <div class="h-2 w-8 bg-gray-200 rounded-full"></div>
                                </div>
                                <div class="flex items-center gap-3 p-3 rounded-xl bg-white border border-gray-100 shadow-sm opacity-60">
                                    <div class="w-8 h-8 rounded-full bg-red-100 flex items-center justify-center text-red-600 text-xs font-bold">OUT</div>
                                    <div class="flex-1">
                                        <div class="h-2 w-20 bg-gray-200 rounded-full mb-1"></div>
                                        <div class="h-1.5 w-12 bg-gray-100 rounded-full"></div>
                                    </div>
                                    <div class="h-2 w-8 bg-gray-200 rounded-full"></div>
                                </div>
                            </div>
                        </div>

                        <!-- Floating Notification -->
                        <div class="absolute -bottom-6 -left-6 glass-effect p-4 rounded-2xl shadow-xl flex items-center gap-3 animate-bounce border-l-4 border-green-500">
                            <div class="w-8 h-8 rounded-full bg-green-500 text-white flex items-center justify-center">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 font-semibold">Notifikasi Baru</p>
                                <p class="text-sm font-bold text-gray-800">Absensi Berhasil!</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <footer class="relative z-10 py-8 text-center">
            <div class="max-w-7xl mx-auto px-6 border-t border-gray-200 pt-8 flex flex-col md:flex-row items-center justify-between text-sm text-gray-500">
                <p>&copy; {{ date('Y') }} IT Magang Kemnaker RI. All rights reserved.</p>
                <div class="flex gap-4 mt-4 md:mt-0">
                    <a href="#" class="hover:text-teal-600 transition">Privacy Policy</a>
                    <a href="#" class="hover:text-teal-600 transition">Terms of Service</a>
                    <a href="https://wa.me/6287701723283?text=Halo%20Admin,%20saya%20butuh%20bantuan%20terkait%20Aplikasi%20Absensi" target="_blank" class="hover:text-teal-600 transition font-bold flex items-center gap-1">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.017-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                        Hubungi Admin
                    </a>
                </div>
            </div>
        </footer>
    </body>
</html>
