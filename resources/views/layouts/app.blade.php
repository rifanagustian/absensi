<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0, viewport-fit=cover">
        <meta name="theme-color" content="#ffffff">
        <meta name="apple-mobile-web-app-capable" content="yes">
        <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>🔍</text></svg>">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            @include('layouts.navigation')

            <div x-data="{ sidebarOpen: true }" class="flex">
                <div x-show="sidebarOpen" class="transition-all duration-300 ease-in-out md:block" :class="{'block': sidebarOpen, 'hidden': !sidebarOpen}">
                    @if(auth()->check() && auth()->user()->role === 'admin')
                        @include('layouts.admin_sidebar')
                    @elseif(auth()->check() && auth()->user()->role === 'coordinator')
                        @include('layouts.coordinator_sidebar')
                    @endif
                </div>
                
                <div class="flex-1 w-full">
                    <!-- Page Heading -->
                    @isset($header)
                        <header class="bg-white shadow flex items-center">
                            <button @click="sidebarOpen = !sidebarOpen" class="p-4 text-gray-500 focus:outline-none focus:bg-gray-100 hover:bg-gray-100 transition">
                                <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                                </svg>
                            </button>
                            <div class="max-w-7xl py-6 px-4 sm:px-6 lg:px-8 flex-1">
                                {{ $header }}
                            </div>
                        </header>
                    @endisset

                    <!-- Page Content -->
                    <main>
                        {{ $slot }}
                    </main>
                </div>
            </div>
        </div>
    </body>
</html>
