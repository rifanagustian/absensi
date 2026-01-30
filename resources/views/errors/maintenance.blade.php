<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Maintenance Mode</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased bg-slate-100 min-h-screen flex items-center justify-center">
        <div class="max-w-xl w-full px-6 py-12 bg-white shadow-xl rounded-2xl text-center relative overflow-hidden">
             <!-- Decor -->
             <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-teal-400 to-blue-500"></div>

             <div class="mb-8 flex justify-center">
                <div class="w-24 h-24 bg-blue-50 text-blue-500 rounded-full flex items-center justify-center animate-pulse">
                    <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.384-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                </div>
             </div>
            
            <h1 class="text-3xl font-bold text-slate-800 mb-4">Sistem Sedang Maintenance</h1>
            <p class="text-slate-600 mb-8">
                Kami sedang melakukan pemeliharaan sistem untuk meningkatkan performa. <br>
                Silakan kembali lagi beberapa saat lagi.
            </p>

            <a href="{{ route('login') }}" class="inline-flex items-center text-sm font-semibold text-blue-600 hover:text-blue-800 transition">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path></svg>
                Login Admin
            </a>
            
             <div class="mt-8 text-xs text-slate-400">
                &copy; {{ date('Y') }} Tim IT Rumah Sakit
            </div>
        </div>
    </body>
</html>
