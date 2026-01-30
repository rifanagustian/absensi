<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Administrasi') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                 <h1 class="text-2xl font-semibold text-gray-900 border-b pb-4 mb-4">Portal Administrasi: {{ Auth::user()->name }}</h1>
                 <p class="text-gray-600">Unit Kerja: Administrasi</p>
                 <div class="mt-6">
                      <a href="{{ route('attendance.index') }}" class="px-6 py-2 bg-gray-800 text-white rounded hover:bg-gray-700 transition">
                          Catat Kehadiran
                      </a>
                 </div>
            </div>
            
             <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                  <div class="bg-white p-6 rounded-lg shadow-sm">
                      <h3 class="font-bold text-gray-700 mb-2">Dokumen Masuk</h3>
                      <p class="text-3xl font-bold text-indigo-600">12</p>
                  </div>
                   <div class="bg-white p-6 rounded-lg shadow-sm">
                      <h3 class="font-bold text-gray-700 mb-2">Dokumen Keluar</h3>
                       <p class="text-3xl font-bold text-purple-600">8</p>
                  </div>
                   <div class="bg-white p-6 rounded-lg shadow-sm">
                      <h3 class="font-bold text-gray-700 mb-2">Tugas Pending</h3>
                       <p class="text-3xl font-bold text-orange-600">3</p>
                  </div>
             </div>
        </div>
    </div>
</x-app-layout>
