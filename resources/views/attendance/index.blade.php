<x-app-layout>
    <div class="px-4 pb-20 pt-6 bg-slate-50 min-h-screen">
        <x-slot name="header">
            <div class="flex justify-between items-center bg-white/50 backdrop-blur-md sticky top-0 z-50 py-4 px-6 rounded-2xl shadow-sm border border-slate-100">
                <h2 class="font-bold text-xl text-slate-800 leading-tight flex items-center gap-2">
                    <span class="w-8 h-8 bg-teal-500 rounded-lg flex items-center justify-center text-white">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </span>
                    {{ __('Absensi Harian') }}
                </h2>
                @if(Auth::user()->role === 'user')
                    <a href="{{ route('dashboard') }}" class="group inline-flex items-center px-4 py-2 bg-white border border-slate-200 rounded-xl font-semibold text-xs text-slate-600 uppercase tracking-widest shadow-sm hover:bg-slate-50 hover:text-teal-600 focus:outline-none transition ease-in-out duration-150">
                        <svg class="w-4 h-4 mr-2 text-slate-400 group-hover:text-teal-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                        Dashboard
                    </a>
                @endif
            </div>
        </x-slot>

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 mt-6">
            <div class="bg-white overflow-hidden shadow-xl shadow-slate-200/50 sm:rounded-3xl border border-slate-100 relative">
                
                <!-- Decorative Top Bar -->
                <div class="h-2 w-full bg-gradient-to-r from-teal-400 via-blue-500 to-indigo-500"></div>

                <div class="p-8">
                    
                    @if(session('success'))
                        <div class="bg-green-50 border border-green-200 text-green-700 px-6 py-4 rounded-2xl mb-6 flex items-start shadow-sm" role="alert">
                            <svg class="w-6 h-6 mr-3 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <span class="block sm:inline font-medium">{{ session('success') }}</span>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="bg-red-50 border border-red-200 text-red-700 px-6 py-4 rounded-2xl mb-6 flex items-start shadow-sm" role="alert">
                            <svg class="w-6 h-6 mr-3 text-red-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <span class="block sm:inline font-medium">{{ session('error') }}</span>
                        </div>
                    @endif

                    <div id="timeWarning" class="hidden bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-r shadow-md animate-pulse">
                        <p class="font-bold">⚠️ Peringatan Waktu Sistem</p>
                        <p class="text-sm">Waktu di perangkat Anda tidak sesuai dengan waktu server. Mohon perbaiki jam di HP/Laptop Anda agar bisa melakukan absensi.</p>
                    </div>

                    <div class="text-center mb-10">
                        <h3 class="text-lg font-medium text-slate-500 uppercase tracking-wide">{{ \Carbon\Carbon::now()->format('l, d F Y') }}</h3>
                        <p class="text-6xl font-black text-slate-800 tracking-tighter mt-2 font-mono" id="clock">--:--:--</p>
                    </div>

    <script>
        // Server Time Logic to Prevent Manipulation
        const initialServerTime = {{ \Carbon\Carbon::now()->timestamp * 1000 }};
        const startPerformanceTime = performance.now();

        function updateClock() {
            const elapsed = performance.now() - startPerformanceTime;
            const currentServerTime = new Date(initialServerTime + elapsed);
            
            // Format time for display
            document.getElementById('clock').innerText = currentServerTime.toLocaleTimeString('en-GB', { timeZone: 'Asia/Jakarta' });

            // Detect Client Time Manipulation
            const clientTime = new Date();
            const timeDiff = Math.abs(clientTime.getTime() - currentServerTime.getTime());
            
            // If difference > 5 minutes (300000 ms)
            const warningEl = document.getElementById('timeWarning');
            const submitButtons = document.querySelectorAll('button[type="button"]'); // Signature submit buttons

            if (timeDiff > 300000) {
                 if (warningEl.classList.contains('hidden')) {
                    warningEl.classList.remove('hidden');
                    // Disable all submit buttons
                    submitButtons.forEach(btn => {
                        btn.disabled = true;
                        btn.classList.add('opacity-50', 'cursor-not-allowed');
                        btn.title = "Perbaiki waktu perangkat Anda terlebih dahulu";
                    });
                 }
            } else {
                 if (!warningEl.classList.contains('hidden')) {
                    warningEl.classList.add('hidden');
                    // Enable buttons
                    submitButtons.forEach(btn => {
                        btn.disabled = false;
                        btn.classList.remove('opacity-50', 'cursor-not-allowed');
                        btn.title = "";
                    });
                 }
            }
        }

        setInterval(updateClock, 1000);
        updateClock(); // Run immediately

                    <!-- Announcement / Alert -->
                    @php
                        $user = Auth::user();
                        $isFriday = \Carbon\Carbon::now()->isFriday();
                        $isIT = $user->division && $user->division->name === 'Tenaga IT';
                    @endphp

                    @if($isIT && $isFriday)
                         <div class="bg-purple-50 border border-purple-100 rounded-2xl p-5 mb-8 flex items-start gap-4 animate-pulse">
                            <div class="p-2 bg-purple-100 rounded-lg text-purple-600">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <div>
                                <p class="font-bold text-purple-800">Jadwal Khusus Jumat</p>
                                <p class="text-sm text-purple-600 mt-1 leading-relaxed">
                                    Halo Tim IT! Mengingatkan bahwa jadwal kepulangan hari Jumat adalah pukul <span class="font-bold underline">16:30 WIB</span>.
                                </p>
                            </div>
                        </div>
                    @else
                        <div class="bg-blue-50 border border-blue-100 rounded-2xl p-5 mb-8 flex items-start gap-4">
                            <div class="p-2 bg-blue-100 rounded-lg text-blue-600">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <div>
                                <p class="font-bold text-blue-800">Pengingat Jadwal</p>
                                <p class="text-sm text-blue-600 mt-1 leading-relaxed">Mohon lakukan absensi <strong>15 menit sebelum</strong> jam kerja dimulai.</p>
                            </div>
                        </div>
                    @endif

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <!-- Check In Section -->
                        <div class="group relative bg-white border border-slate-200 rounded-3xl p-8 shadow-sm hover:shadow-xl hover:shadow-teal-500/10 hover:border-teal-200 transition-all duration-300">
                            <div class="absolute top-0 right-0 w-24 h-24 bg-teal-50 rounded-bl-[80px] -z-0 group-hover:bg-teal-100 transition-colors"></div>
                            
                            <h4 class="text-xl font-bold mb-6 text-slate-800 flex items-center gap-2 relative z-10">
                                <span class="w-8 h-8 rounded-full bg-teal-100 text-teal-600 flex items-center justify-center text-sm">IN</span>
                                Check In
                            </h4>
                            
                            @if($attendance && $attendance->check_in_time)
                                <div class="bg-teal-50 border border-teal-100 p-6 rounded-2xl text-center relative overflow-hidden">
                                    <div class="absolute -right-4 -top-4 text-teal-100 opacity-50">
                                        <svg class="w-24 h-24" fill="currentColor" viewBox="0 0 24 24"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    </div>
                                    <p class="text-teal-800 font-medium relative z-10">Waktu Masuk Tercatat:</p>
                                    <p class="text-4xl font-bold text-teal-600 mt-2 relative z-10 tracking-tight">{{ $attendance->check_in_time }}</p>
                                    <div class="mt-6 border-t border-teal-200 pt-4">
                                        <p class="text-xs text-teal-600 mb-2 uppercase tracking-wide font-bold">Bukti Tanda Tangan</p>
                                        <div class="bg-white p-2 rounded-xl border border-teal-100 inline-block shadow-sm">
                                            <img src="{{ $attendance->check_in_signature }}" class="h-16 object-contain" alt="Signature">
                                        </div>
                                    </div>
                                </div>
                            @elseif($attendance && $attendance->permission_type)
                                <div class="bg-slate-50 border border-slate-200 p-8 rounded-2xl text-center h-full flex flex-col justify-center items-center">
                                     <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center text-blue-500 mb-4">
                                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                     </div>
                                     <p class="text-slate-600 font-medium">Anda sedang dalam status izin/sakit.</p>
                                </div>
                            @else
                                <form action="{{ route('attendance.store') }}" method="POST" id="checkInForm" class="relative z-10">
                                    @csrf
                                    <input type="hidden" name="type" value="check_in">
                                    <input type="hidden" name="signature" id="checkInSignature">
                                    
                                    <div class="mb-6">
                                        <label class="block text-sm font-semibold text-slate-700 mb-3 ml-1">Tanda Tangan Digital</label>
                                        <div class="border-2 border-dashed border-slate-300 rounded-2xl overflow-hidden bg-slate-50 hover:border-teal-400 transition-colors relative">
                                            <canvas id="checkInCanvas" class="w-full h-48 touch-none cursor-crosshair"></canvas>
                                            <div class="absolute bottom-2 right-2">
                                                 <button type="button" id="clearCheckIn" class="text-xs bg-white border border-slate-200 text-slate-500 px-3 py-1 rounded-full hover:bg-red-50 hover:text-red-500 hover:border-red-200 transition">Hapus</button>
                                            </div>
                                        </div>
                                        <p class="text-xs text-slate-400 mt-2 ml-1">*Tanda tangan pada area di atas</p>
                                    </div>

                                    <button type="button" onclick="submitCheckIn()" class="w-full bg-teal-600 hover:bg-teal-700 text-white font-bold py-4 px-6 rounded-xl shadow-lg shadow-teal-500/30 transition transform active:scale-95 flex items-center justify-center gap-2">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path></svg>
                                        Konfirmasi Masuk
                                    </button>
                                </form>
                            @endif
                        </div>

                        <!-- Check Out Section -->
                        <div class="group relative bg-white border border-slate-200 rounded-3xl p-8 shadow-sm hover:shadow-xl hover:shadow-red-500/10 hover:border-red-200 transition-all duration-300">
                             <div class="absolute top-0 right-0 w-24 h-24 bg-red-50 rounded-bl-[80px] -z-0 group-hover:bg-red-100 transition-colors"></div>

                            <h4 class="text-xl font-bold mb-6 text-slate-800 flex items-center gap-2 relative z-10">
                                <span class="w-8 h-8 rounded-full bg-red-100 text-red-600 flex items-center justify-center text-sm">OUT</span>
                                Check Out
                            </h4>

                             @if($attendance && $attendance->check_out_time)
                                <div class="bg-red-50 border border-red-100 p-6 rounded-2xl text-center relative overflow-hidden">
                                     <div class="absolute -right-4 -top-4 text-red-100 opacity-50">
                                        <svg class="w-24 h-24" fill="currentColor" viewBox="0 0 24 24"><path d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                    </div>
                                    <p class="text-red-800 font-medium relative z-10">Waktu Pulang Tercatat:</p>
                                    <p class="text-4xl font-bold text-red-600 mt-2 relative z-10 tracking-tight">{{ $attendance->check_out_time }}</p>
                                    <div class="mt-6 border-t border-red-200 pt-4">
                                        <p class="text-xs text-red-600 mb-2 uppercase tracking-wide font-bold">Bukti Tanda Tangan</p>
                                        <div class="bg-white p-2 rounded-xl border border-red-100 inline-block shadow-sm">
                                            <img src="{{ $attendance->check_out_signature }}" class="h-16 object-contain" alt="Signature">
                                        </div>
                                    </div>
                                </div>
                            @elseif(!$attendance || ($attendance && !$attendance->check_in_time && !$attendance->permission_type))
                                 <div class="bg-slate-50 border border-slate-200 p-8 rounded-2xl text-center h-full flex flex-col justify-center items-center">
                                    <div class="w-16 h-16 bg-slate-200 rounded-full flex items-center justify-center text-slate-400 mb-4">
                                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                    </div>
                                    <p class="text-slate-500 font-medium">Silakan selesaikan Check In terlebih dahulu.</p>
                                </div>
                            @elseif($attendance && $attendance->permission_type)
                                <div class="bg-yellow-50 border border-yellow-100 p-6 rounded-2xl text-center h-full flex flex-col justify-center">
                                    <div class="mx-auto w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center text-yellow-600 mb-3">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                    </div>
                                    <p class="text-yellow-800 font-medium">Absensi ditutup</p>
                                    <p class="text-yellow-600 text-sm mt-1">Status: <span class="uppercase font-bold">{{ $attendance->permission_type }}</span></p>
                                </div>
                            @else
                                <form action="{{ route('attendance.store') }}" method="POST" id="checkOutForm" class="relative z-10">
                                    @csrf
                                    <input type="hidden" name="type" value="check_out">
                                    <input type="hidden" name="signature" id="checkOutSignature">
                                    
                                    <div class="mb-6">
                                        <label class="block text-sm font-semibold text-slate-700 mb-3 ml-1">Tanda Tangan Digital</label>
                                        <div class="border-2 border-dashed border-slate-300 rounded-2xl overflow-hidden bg-slate-50 hover:border-red-400 transition-colors relative">
                                            <canvas id="checkOutCanvas" class="w-full h-48 touch-none cursor-crosshair"></canvas>
                                            <div class="absolute bottom-2 right-2">
                                                 <button type="button" id="clearCheckOut" class="text-xs bg-white border border-slate-200 text-slate-500 px-3 py-1 rounded-full hover:bg-red-50 hover:text-red-500 hover:border-red-200 transition">Hapus</button>
                                            </div>
                                        </div>
                                         <p class="text-xs text-slate-400 mt-2 ml-1">*Tanda tangan pada area di atas</p>
                                    </div>

                                    <button type="button" onclick="submitCheckOut()" class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-4 px-6 rounded-xl shadow-lg shadow-red-500/30 transition transform active:scale-95 flex items-center justify-center gap-2">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                        Konfirmasi Pulang
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>

                    <!-- Permission Section -->
                     @if(!$attendance || ($attendance && $attendance->permission_status == 'rejected'))
                        <div class="mt-12 border-t border-slate-100 pt-10" id="permissionFormSection">
                             <div class="bg-gradient-to-br from-blue-50 to-indigo-50 border border-blue-100 rounded-3xl p-8 shadow-sm relative overflow-hidden">
                                <div class="absolute top-0 right-0 -mt-4 -mr-4 w-32 h-32 bg-blue-100 rounded-full blur-3xl opacity-50"></div>
                                
                                <div class="relative z-10">
                                    <div class="flex items-center gap-4 mb-2">
                                        <div class="p-3 bg-white rounded-xl text-blue-600 shadow-sm border border-blue-50">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                        </div>
                                        <h4 class="text-xl font-bold text-slate-800">
                                            {{ $attendance && $attendance->permission_status == 'rejected' ? 'Ajukan Ulang Izin' : 'Tidak Bisa Hadir?' }}
                                        </h4>
                                    </div>
                                    <p class="text-slate-500 mb-8 ml-16 max-w-2xl">
                                        {{ $attendance && $attendance->permission_status == 'rejected' ? 'Izin sebelumnya ditolak. Silakan kirim bukti baru yang valid.' : 'Jika Anda sakit atau memiliki halangan mendesak, silakan isi formulir di bawah ini.' }}
                                    </p>
                                    
                                    <form action="{{ route('attendance.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-6 bg-white/60 p-6 rounded-2xl border border-blue-100/50">
                                        @csrf
                                        <input type="hidden" name="type" value="permission">
                                        
                                        <div>
                                            <label class="block text-sm font-semibold text-slate-700 mb-2">Jenis Izin</label>
                                            <select name="permission_type" class="w-full rounded-xl border-slate-200 shadow-sm focus:border-blue-500 focus:ring-blue-500 bg-white py-3">
                                                <option value="sakit">Sakit</option>
                                                <option value="izin">Izin / Halangan</option>
                                            </select>
                                        </div>
    
                                        <div>
                                             <label class="block text-sm font-semibold text-slate-700 mb-2">Bukti (Surat Dokter / Foto)</label>
                                             <div class="relative">
                                                 <input type="file" name="permission_proof" class="block w-full text-sm text-slate-500
                                                    file:mr-4 file:py-3 file:px-6
                                                    file:rounded-xl file:border-0
                                                    file:text-sm file:font-semibold
                                                    file:bg-blue-50 file:text-blue-700
                                                    hover:file:bg-blue-100
                                                    transition file:cursor-pointer
                                                  " required />
                                             </div>
                                        </div>
    
                                        <div class="md:col-span-2">
                                            <label class="block text-sm font-semibold text-slate-700 mb-2">Keterangan Tambahan</label>
                                            <textarea name="permission_description" rows="3" class="w-full rounded-xl border-slate-200 shadow-sm focus:border-blue-500 focus:ring-blue-500 py-3 px-4 resize-none" placeholder="Jelaskan alasan izin Anda secara detail..." required></textarea>
                                        </div>
    
                                        <div class="md:col-span-2 text-right">
                                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-xl shadow-lg shadow-blue-500/30 transition transform active:scale-95">
                                                Kirim Pengajuan
                                            </button>
                                        </div>
                                    </form>
                                 </div>
                             </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Signature Pad Script -->
    <script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script>
    <script>
        // Clock already initialized above with server sync logic

        function initSignaturePad(canvasId, clearBtnId, inputId, formId, submitFunctionName) {
            const canvas = document.getElementById(canvasId);
            if (!canvas) return;

            // Make canvas responsive
            function resizeCanvas() {
                const ratio = Math.max(window.devicePixelRatio || 1, 1);
                // Adjust for parent width
                canvas.width = canvas.parentElement.offsetWidth * ratio;
                canvas.height = canvas.parentElement.offsetHeight * ratio;
                canvas.getContext("2d").scale(ratio, ratio);
                // signaturePad.clear(); // Careful: this clears signature on resize
            }
            window.addEventListener("resize", resizeCanvas);
            // Delay slightly to allow layout to settle
            setTimeout(resizeCanvas, 100);

            // Prevent scrolling on mobile when touching canvas
            canvas.style.touchAction = 'none';

            const signaturePad = new SignaturePad(canvas, {
                backgroundColor: 'rgba(255, 255, 255, 0)',
                penColor: 'rgb(30, 41, 59)' // Slate-800
            });

            document.getElementById(clearBtnId).addEventListener('click', () => {
                signaturePad.clear();
            });

            window[submitFunctionName] = function() {
                if (signaturePad.isEmpty()) {
                    alert("Mohon tanda tangan terlebih dahulu pada kolom yang tersedia.");
                    return;
                }
                document.getElementById(inputId).value = signaturePad.toDataURL();
                document.getElementById(formId).submit();
            };
        }

        initSignaturePad('checkInCanvas', 'clearCheckIn', 'checkInSignature', 'checkInForm', 'submitCheckIn');
        initSignaturePad('checkOutCanvas', 'clearCheckOut', 'checkOutSignature', 'checkOutForm', 'submitCheckOut');

        // Auto-refresh page at midnight to reset attendance state
        (function() {
            let lastDate = new Date().getDate();
            setInterval(() => {
                const currentDate = new Date().getDate();
                if (currentDate !== lastDate) {
                    window.location.reload();
                }
            }, 60000); // Check every minute
        })();
    </script>
</x-app-layout>
