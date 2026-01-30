<x-app-layout>
    <div class="min-h-screen bg-slate-50 relative pb-20 overflow-hidden font-sans">
        
        <!-- Animated Background Blobs -->
        <div class="absolute top-[-10%] left-[-10%] w-[500px] h-[500px] bg-purple-200/40 rounded-full blur-[100px] animate-pulse"></div>
        <div class="absolute bottom-[-10%] right-[-10%] w-[500px] h-[500px] bg-indigo-200/40 rounded-full blur-[100px] animate-pulse delay-1000"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12 relative z-10">
            
            <!-- Header -->
            <div class="mb-10 text-center md:text-left">
                <span class="text-indigo-600 font-bold tracking-wider uppercase text-sm">Pengaturan Akun</span>
                <h2 class="text-4xl font-extrabold text-slate-800 tracking-tight mt-2">Profil Saya</h2>
                <p class="text-slate-500 mt-2 max-w-2xl">Kelola informasi profil Anda, perbarui foto, dan amankan akun Anda di sini.</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <!-- Left Column: Profile Information -->
                <div class="lg:col-span-2 space-y-8">
                    <div class="bg-white rounded-[2rem] p-8 shadow-xl shadow-slate-200/50 border border-slate-100 relative overflow-hidden">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-indigo-50 rounded-bl-[100px] -mr-8 -mt-8 z-0"></div>
                        <div class="relative z-10">
                            @include('profile.partials.update-profile-information-form')
                        </div>
                    </div>
                </div>

                <!-- Right Column: Password & Delete -->
                <div class="space-y-8">
                    <!-- Update Password -->
                    <div class="bg-white rounded-[2rem] p-8 shadow-xl shadow-slate-200/50 border border-slate-100 relative overflow-hidden">
                         <div class="absolute top-0 right-0 w-24 h-24 bg-amber-50 rounded-bl-[80px] -mr-6 -mt-6 z-0"></div>
                         <div class="relative z-10">
                            @include('profile.partials.update-password-form')
                         </div>
                    </div>

                    <!-- Delete Account -->
                    <div class="bg-white/80 backdrop-blur-sm rounded-[2rem] p-8 border border-red-100 shadow-lg shadow-red-100/50">
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
