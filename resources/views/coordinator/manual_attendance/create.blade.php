<x-app-layout>
    <div class="min-h-screen bg-slate-50 relative pb-12 overflow-x-hidden font-sans">
        
        <!-- Animated Background Blobs -->
        <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-purple-100/40 rounded-full blur-[120px] -translate-y-1/2 translate-x-1/2"></div>
        <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-indigo-100/40 rounded-full blur-[100px] translate-y-1/2 -translate-x-1/3"></div>

        <!-- Header Section -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-10 pb-8 relative z-10">
            <div class="bg-white/70 backdrop-blur-xl border border-white/50 rounded-3xl p-8 shadow-xl shadow-slate-200/50 flex items-center justify-between gap-8">
                <div>
                     <nav class="flex mb-2" aria-label="Breadcrumb">
                        <ol class="inline-flex items-center space-x-1 md:space-x-3">
                            <li class="inline-flex items-center">
                            <a href="{{ route('coordinator.dashboard') }}" class="inline-flex items-center text-sm font-medium text-slate-500 hover:text-purple-600 transition">
                                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20"><path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path></svg>
                                Dashboard
                            </a>
                            </li>
                            <li>
                            <div class="flex items-center">
                                <svg class="w-6 h-6 text-slate-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg>
                                <span class="ml-1 text-sm font-medium text-purple-600 md:ml-2">Pengajuan Lupa Absen</span>
                            </div>
                            </li>
                        </ol>
                    </nav>
                    <h1 class="text-3xl font-extrabold text-slate-800 tracking-tight">Pengajuan Lupa Absen (Rapel)</h1>
                    <p class="text-slate-500 mt-1">Ajukan koreksi absensi untuk satu atau beberapa hari sekaligus.</p>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <!-- Form Section -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-[2rem] p-8 shadow-xl shadow-slate-200/60 border border-slate-100 relative overflow-hidden">
                        
                        @if(session('success'))
                            <div class="bg-green-50 border border-green-200 text-green-700 px-6 py-4 rounded-2xl mb-6 flex items-start shadow-sm" role="alert">
                                <span class="font-medium">{{ session('success') }}</span>
                            </div>
                        @endif
                        @if(session('error'))
                            <div class="bg-red-50 border border-red-200 text-red-700 px-6 py-4 rounded-2xl mb-6 flex items-start shadow-sm" role="alert">
                                <span class="font-medium">{{ session('error') }}</span>
                            </div>
                        @endif

                        <form action="{{ route('coordinator.manual.store') }}" method="POST" id="manualForm" class="space-y-6 relative z-10">
                            @csrf
                            <input type="hidden" name="signature" id="signatureInput">

                            <!-- User Selection -->
                            <div>
                                <label class="block text-sm font-bold text-slate-700 mb-2">Pilih Pegawai</label>
                                <div class="relative">
                                    <select name="user_id" class="w-full rounded-xl border-slate-200 shadow-sm focus:border-purple-500 focus:ring-purple-500 py-3 pl-4 pr-10 appearance-none bg-slate-50" required>
                                        <option value="">-- Cari Nama Pegawai --</option>
                                        @foreach($users as $user)
                                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                                        @endforeach
                                    </select>
                                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-slate-500">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                    </div>
                                </div>
                            </div>

                            <!-- Request Type Selection -->
                            <div>
                                <label class="block text-sm font-bold text-slate-700 mb-3">Jenis Pengajuan</label>
                                <div class="grid grid-cols-2 gap-4">
                                    <label class="relative cursor-pointer">
                                        <input type="radio" name="request_type" value="correction" class="peer sr-only" checked onchange="toggleRequestType()">
                                        <div class="p-4 rounded-xl border-2 border-slate-200 bg-white text-center hover:border-purple-300 peer-checked:border-purple-600 peer-checked:bg-purple-50 transition">
                                            <div class="font-bold text-slate-700 peer-checked:text-purple-700">Koreksi Absensi</div>
                                            <div class="text-xs text-slate-500 mt-1">Lupa absen masuk/pulang</div>
                                        </div>
                                    </label>
                                    <label class="relative cursor-pointer">
                                        <input type="radio" name="request_type" value="permission" class="peer sr-only" onchange="toggleRequestType()">
                                        <div class="p-4 rounded-xl border-2 border-slate-200 bg-white text-center hover:border-purple-300 peer-checked:border-purple-600 peer-checked:bg-purple-50 transition">
                                            <div class="font-bold text-slate-700 peer-checked:text-purple-700">Izin / Sakit</div>
                                            <div class="text-xs text-slate-500 mt-1">Tidak masuk kerja</div>
                                        </div>
                                    </label>
                                </div>
                            </div>

                            <!-- Date Range -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-bold text-slate-700 mb-2">Dari Tanggal</label>
                                    <input type="date" name="start_date" id="start_date" class="w-full rounded-xl border-slate-200 shadow-sm focus:border-purple-500 focus:ring-purple-500 py-3 bg-slate-50" max="{{ date('Y-m-d') }}" required>
                                </div>
                                <div>
                                    <label class="block text-sm font-bold text-slate-700 mb-2">Sampai Tanggal</label>
                                    <input type="date" name="end_date" id="end_date" class="w-full rounded-xl border-slate-200 shadow-sm focus:border-purple-500 focus:ring-purple-500 py-3 bg-slate-50" max="{{ date('Y-m-d') }}">
                                    <p class="text-xs text-slate-400 mt-1 ml-1">*Biarkan sama jika hanya 1 hari</p>
                                </div>
                            </div>

                            <!-- Time Selection (24H Format) - For Correction -->
                            <div id="timeInputs" class="grid grid-cols-1 md:grid-cols-2 gap-6 p-6 bg-slate-50 rounded-2xl border border-slate-100 transition-all duration-300">
                                
                                <!-- Jam Masuk -->
                                <div>
                                    <label class="block text-sm font-bold text-slate-700 mb-2 flex items-center gap-2">
                                        <span class="w-2 h-2 rounded-full bg-teal-500"></span> Jam Masuk (WIB)
                                    </label>
                                    <div class="flex gap-2">
                                        <select name="check_in_hour" class="w-full rounded-xl border-slate-200 shadow-sm focus:border-teal-500 focus:ring-teal-500 py-3 bg-white text-center font-mono text-lg">
                                            <option value="">Jam</option>
                                            @for ($i = 0; $i < 24; $i++)
                                                <option value="{{ sprintf('%02d', $i) }}" {{ $i == 8 ? 'selected' : '' }}>{{ sprintf('%02d', $i) }}</option>
                                            @endfor
                                        </select>
                                        <span class="flex items-center font-bold text-slate-400">:</span>
                                        <select name="check_in_minute" class="w-full rounded-xl border-slate-200 shadow-sm focus:border-teal-500 focus:ring-teal-500 py-3 bg-white text-center font-mono text-lg">
                                            <option value="">Mnt</option>
                                            @for ($i = 0; $i < 60; $i+=1)
                                                 <option value="{{ sprintf('%02d', $i) }}" {{ $i == 0 ? 'selected' : '' }}>{{ sprintf('%02d', $i) }}</option>
                                            @endfor
                                        </select>
                                    </div>
                                    <p class="text-xs text-slate-400 mt-2">*Format 24 Jam (00-23). Kosongkan jika tidak ada.</p>
                                </div>

                                <!-- Jam Pulang -->
                                <div>
                                    <label class="block text-sm font-bold text-slate-700 mb-2 flex items-center gap-2">
                                        <span class="w-2 h-2 rounded-full bg-red-500"></span> Jam Pulang (WIB)
                                    </label>
                                    <div class="flex gap-2">
                                        <select name="check_out_hour" class="w-full rounded-xl border-slate-200 shadow-sm focus:border-red-500 focus:ring-red-500 py-3 bg-white text-center font-mono text-lg">
                                            <option value="">Jam</option>
                                            @for ($i = 0; $i < 24; $i++)
                                                <option value="{{ sprintf('%02d', $i) }}" {{ $i == 17 ? 'selected' : '' }}>{{ sprintf('%02d', $i) }}</option>
                                            @endfor
                                        </select>
                                        <span class="flex items-center font-bold text-slate-400">:</span>
                                        <select name="check_out_minute" class="w-full rounded-xl border-slate-200 shadow-sm focus:border-red-500 focus:ring-red-500 py-3 bg-white text-center font-mono text-lg">
                                            <option value="">Mnt</option>
                                            @for ($i = 0; $i < 60; $i+=1)
                                                 <option value="{{ sprintf('%02d', $i) }}" {{ $i == 0 ? 'selected' : '' }}>{{ sprintf('%02d', $i) }}</option>
                                            @endfor
                                        </select>
                                    </div>
                                    <p class="text-xs text-slate-400 mt-2">*Format 24 Jam (00-23). Kosongkan jika tidak ada.</p>
                                </div>

                                <div class="col-span-full">
                                    <p class="text-xs text-slate-400 text-center">*Jam ini akan diterapkan ke semua tanggal yang dipilih.</p>
                                </div>
                            </div>

                            <!-- Permission Type - For Permission -->
                            <div id="permissionInputs" class="hidden p-6 bg-slate-50 rounded-2xl border border-slate-100 transition-all duration-300">
                                <label class="block text-sm font-bold text-slate-700 mb-2">Jenis Izin</label>
                                <select name="permission_type" class="w-full rounded-xl border-slate-200 shadow-sm focus:border-purple-500 focus:ring-purple-500 py-3 bg-white">
                                    <option value="">-- Pilih Jenis Izin --</option>
                                    <option value="sakit">Sakit</option>
                                    <option value="izin">Izin</option>
                                    <option value="cuti">Cuti</option>
                                </select>
                            </div>

                            <!-- Reason -->
                            <div>
                                <label class="block text-sm font-bold text-slate-700 mb-2">Keterangan / Alasan</label>
                                <textarea name="manual_reason" rows="3" class="w-full rounded-xl border-slate-200 shadow-sm focus:border-purple-500 focus:ring-purple-500 py-3 bg-slate-50" placeholder="Berikan keterangan detail..." required></textarea>
                            </div>

                            <!-- Signature Pad -->
                            <div id="signatureSection">
                                <label class="block text-sm font-bold text-slate-700 mb-2">Tanda Tangan (Sekali untuk Semua)</label>
                                <div class="border-2 border-dashed border-slate-300 rounded-2xl overflow-hidden bg-white hover:border-purple-400 transition-colors relative h-48">
                                    <canvas id="signatureCanvas" class="w-full h-full touch-none cursor-crosshair"></canvas>
                                    <div class="absolute bottom-2 right-2">
                                         <button type="button" id="clearSignature" class="text-xs bg-white border border-slate-200 text-slate-500 px-3 py-1 rounded-full hover:bg-red-50 hover:text-red-500 hover:border-red-200 transition">Ulangi</button>
                                    </div>
                                </div>
                                <p class="text-xs text-slate-400 mt-2 ml-1">Tanda tangan ini akan diterapkan pada semua tanggal yang dipilih.</p>
                            </div>

                            <div class="pt-4">
                                <button type="button" onclick="submitForm()" class="w-full bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white font-bold py-4 px-6 rounded-xl shadow-lg shadow-purple-500/30 transition transform active:scale-95 flex items-center justify-center gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    Kirim Pengajuan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- History Section -->
                <div class="lg:col-span-1">
                     <div class="bg-white rounded-[2rem] p-6 shadow-xl shadow-slate-200/60 border border-slate-100 h-full">
                        <h3 class="text-lg font-bold text-slate-800 mb-6 flex items-center gap-2">
                            <svg class="w-5 h-5 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            Riwayat Terakhir
                        </h3>
                        
                        <div class="space-y-4">
                             @forelse($requests as $req)
                                <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100 hover:border-purple-200 transition">
                                    <div class="flex justify-between items-start mb-2">
                                        <span class="text-xs font-bold text-slate-500 uppercase">{{ $req->date }}</span>
                                        @if($req->manual_request_status == 'pending')
                                            <span class="px-2 py-0.5 bg-yellow-100 text-yellow-700 rounded-full text-[10px] font-bold">WAITING</span>
                                        @elseif($req->manual_request_status == 'approved')
                                            <span class="px-2 py-0.5 bg-green-100 text-green-700 rounded-full text-[10px] font-bold">APPROVED</span>
                                        @elseif($req->manual_request_status == 'rejected')
                                            <span class="px-2 py-0.5 bg-red-100 text-red-700 rounded-full text-[10px] font-bold">REJECTED</span>
                                        @endif
                                    </div>
                                    <h4 class="font-bold text-slate-800 mb-1">{{ $req->user->name }}</h4>
                                    <div class="text-xs text-slate-600 space-y-1">
                                        @if($req->permission_type)
                                            <span class="inline-block px-2 py-0.5 bg-purple-100 text-purple-700 rounded text-[10px] font-bold uppercase">{{ $req->permission_type }}</span>
                                        @else
                                            <div class="flex justify-between">
                                                <span>In: <span class="font-mono">{{ $req->manual_check_in ?? '--:--' }}</span></span>
                                                <span>Out: <span class="font-mono">{{ $req->manual_check_out ?? '--:--' }}</span></span>
                                            </div>
                                        @endif
                                        <p class="italic text-slate-400 mt-2 truncate">"{{ $req->manual_reason }}"</p>
                                    </div>
                                </div>
                             @empty
                                <div class="text-center py-8 text-slate-400 text-sm">
                                    Belum ada data pengajuan.
                                </div>
                             @endforelse
                        </div>
                     </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script>
    <script>
        // Toggle Request Type
        function toggleRequestType() {
            const type = document.querySelector('input[name="request_type"]:checked').value;
            const timeInputs = document.getElementById('timeInputs');
            const permissionInputs = document.getElementById('permissionInputs');

            if (type === 'correction') {
                timeInputs.classList.remove('hidden');
                permissionInputs.classList.add('hidden');
            } else {
                timeInputs.classList.add('hidden');
                permissionInputs.classList.remove('hidden');
            }
        }

        // Auto-fill end date when start date changes
        document.getElementById('start_date').addEventListener('change', function() {
            const endDateInput = document.getElementById('end_date');
            if (!endDateInput.value) {
                endDateInput.value = this.value;
            }
            endDateInput.min = this.value;
        });

        // Current Coordinator ID for logic
        const currentUserId = "{{ auth()->id() }}";
        const userSelect = document.querySelector('select[name="user_id"]');
        const signatureSection = document.getElementById('signatureSection');

        function toggleSignatureSection() {
            if (userSelect.value == currentUserId) {
                signatureSection.style.display = 'block';
            } else {
                signatureSection.style.display = 'none';
            }
        }
        userSelect.addEventListener('change', toggleSignatureSection);

        // Signature Pad
        const canvas = document.getElementById('signatureCanvas');
        function resizeCanvas() {
            const ratio = Math.max(window.devicePixelRatio || 1, 1);
            canvas.width = canvas.parentElement.offsetWidth * ratio;
            canvas.height = canvas.parentElement.offsetHeight * ratio;
            canvas.getContext("2d").scale(ratio, ratio);
        }
        window.addEventListener("resize", resizeCanvas);
        setTimeout(resizeCanvas, 100);

        const signaturePad = new SignaturePad(canvas, {
            backgroundColor: 'rgba(255, 255, 255, 0)',
            penColor: 'rgb(30, 41, 59)'
        });

        document.getElementById('clearSignature').addEventListener('click', () => {
            signaturePad.clear();
        });

        window.submitForm = function() {
            // Only require signature if we are selecting self
            if (userSelect.value == currentUserId) {
                 if (signaturePad.isEmpty()) {
                    alert("Mohon tanda tangan terlebih dahulu pada kolom yang tersedia.");
                    return;
                }
                document.getElementById('signatureInput').value = signaturePad.toDataURL();
            } else {
                // Clear signature input if for other user (they will sign later)
                document.getElementById('signatureInput').value = ''; 
            }
            
            document.getElementById('manualForm').submit();
        };
        
        // Run once on load
        toggleSignatureSection();
    </script>
</x-app-layout>
