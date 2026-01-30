<x-app-layout>
    <div class="min-h-screen bg-slate-50 relative pb-12 overflow-x-hidden font-sans">
        
        <!-- Animated Background Blobs -->
        <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-purple-100/40 rounded-full blur-[120px] -translate-y-1/2 translate-x-1/2"></div>

        <!-- Header -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-10 pb-8 relative z-10">
            <div class="bg-white/70 backdrop-blur-xl border border-white/50 rounded-3xl p-8 shadow-xl shadow-slate-200/50 flex flex-col md:flex-row items-center justify-between gap-6">
                <div>
                     <nav class="flex mb-2" aria-label="Breadcrumb">
                        <ol class="inline-flex items-center space-x-1 md:space-x-3">
                            <li class="inline-flex items-center">
                            <a href="{{ route('user.dashboard') }}" class="inline-flex items-center text-sm font-medium text-slate-500 hover:text-purple-600 transition">
                                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20"><path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path></svg>
                                Dashboard
                            </a>
                            </li>
                            <li>
                            <div class="flex items-center">
                                <svg class="w-6 h-6 text-slate-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg>
                                <span class="ml-1 text-sm font-medium text-purple-600 md:ml-2">Status Lupa Absen</span>
                            </div>
                            </li>
                        </ol>
                    </nav>
                    <h1 class="text-3xl font-extrabold text-slate-800 tracking-tight">Riwayat Pengajuan Manual</h1>
                    <p class="text-slate-500 mt-1">Status pengajuan koreksi absensi Anda.</p>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="bg-white rounded-[2rem] p-8 shadow-xl shadow-slate-200/60 border border-slate-100 overflow-hidden">
                @if($requests->isEmpty())
                    <div class="text-center py-12">
                        <div class="w-24 h-24 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4 text-slate-300">
                             <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        </div>
                        <h3 class="text-lg font-bold text-slate-700">Tidak Ada Data</h3>
                        <p class="text-slate-500">Anda belum memiliki riwayat pengajuan lupa absen.</p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm text-slate-600">
                            <thead class="bg-slate-50 text-slate-700 uppercase font-bold text-xs">
                                <tr>
                                    <th class="px-6 py-4 rounded-l-xl">Tanggal</th>
                                    <th class="px-6 py-4">Jam Masuk (Req)</th>
                                    <th class="px-6 py-4">Jam Pulang (Req)</th>
                                    <th class="px-6 py-4 w-1/3">Alasan</th>
                                    <th class="px-6 py-4">Status Admin</th>
                                    <th class="px-6 py-4 rounded-r-xl text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($requests as $req)
                                    <tr class="hover:bg-slate-50/50 transition">
                                        <td class="px-6 py-4 font-bold text-slate-800 whitespace-nowrap">
                                            {{ \Carbon\Carbon::parse($req->date)->isoFormat('dddd, D MMM Y') }}
                                        </td>
                                        <td class="px-6 py-4 font-mono">{{ $req->manual_check_in ?? '-' }}</td>
                                        <td class="px-6 py-4 font-mono">{{ $req->manual_check_out ?? '-' }}</td>
                                        <td class="px-6 py-4 text-xs italic">{{Str::limit($req->manual_reason, 50)}}</td>
                                        <td class="px-6 py-4">
                                            @if($req->manual_request_status == 'pending')
                                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-yellow-100 text-yellow-700 border border-yellow-200">
                                                    <span class="w-2 h-2 rounded-full bg-yellow-500 animate-pulse"></span> MENUNGGU
                                                </span>
                                            @elseif($req->manual_request_status == 'approved')
                                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-green-100 text-green-700 border border-green-200">
                                                    <span class="w-2 h-2 rounded-full bg-green-500"></span> DISETUJUI
                                                </span>
                                            @elseif($req->manual_request_status == 'rejected')
                                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-red-100 text-red-700 border border-red-200">
                                                    <span class="w-2 h-2 rounded-full bg-red-500"></span> DITOLAK
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            @php
                                                // Check if signature needed: (pending OR approved) AND (check_in set but no sig OR check_out set but no sig)
                                                // User must sign even if admin approved it already.
                                                $needsSig = in_array($req->manual_request_status, ['pending', 'approved']) && (
                                                    ($req->manual_check_in && !$req->check_in_signature) || 
                                                    ($req->manual_check_out && !$req->check_out_signature)
                                                );
                                            @endphp
                                            
                                            @if($needsSig)
                                                <button onclick="openSignModal('{{ $req->id }}', '{{ \Carbon\Carbon::parse($req->date)->isoFormat('dddd, D MMM Y') }}')" 
                                                        class="bg-purple-600 hover:bg-purple-700 text-white text-xs font-bold py-2 px-4 rounded-lg shadow-md shadow-purple-500/20 transition transform active:scale-95 animate-pulse">
                                                    Tanda Tangan
                                                </button>
                                            @elseif(($req->check_in_signature || $req->check_out_signature))
                                                 <span class="text-xs text-green-600 font-bold bg-green-50 px-2 py-1 rounded inline-flex items-center gap-1">
                                                     <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                                     Sudah TTD
                                                 </span>
                                            @else
                                                 <span class="text-slate-300">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        <!-- Signature Modal -->
        <div id="signModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 bg-slate-900 bg-opacity-75 transition-opacity" aria-hidden="true" onclick="closeSignModal()"></div>

                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                <div class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                    <form action="{{ route('user.manual.sign') }}" method="POST" id="signForm">
                        @csrf
                        <input type="hidden" name="attendance_id" id="modalAttendanceId">
                        
                        <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                            <div class="sm:flex sm:items-start">
                                <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-purple-100 sm:mx-0 sm:h-10 sm:w-10">
                                    <svg class="h-6 w-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                </div>
                                <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                                    <h3 class="text-lg leading-6 font-medium text-slate-900" id="modal-title">
                                        Tanda Tangan Konfirmasi
                                    </h3>
                                    <div class="mt-2 text-sm text-slate-500 mb-4">
                                        Silakan tanda tangan di bawah ini untuk mengonfirmasi pengajuan lupa absen tanggal <span id="modalDate" class="font-bold text-slate-800"></span>.
                                    </div>
                                    
                                    <div class="border-2 border-dashed border-slate-300 rounded-xl overflow-hidden bg-slate-50 relative h-48">
                                        <canvas id="userSignatureCanvas" class="w-full h-full touch-none cursor-crosshair"></canvas>
                                    </div>
                                    <div class="flex justify-end mt-2">
                                        <button type="button" id="clearUserSignature" class="text-xs text-red-500 hover:underline">Hapus / Ulangi</button>
                                    </div>
                                    <input type="hidden" name="signature" id="userSignatureInput">
                                </div>
                            </div>
                        </div>
                        <div class="bg-slate-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                            <button type="submit" onclick="submitSign()" class="w-full inline-flex justify-center rounded-xl border border-transparent shadow-sm px-4 py-2 bg-purple-600 text-base font-medium text-white hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 sm:ml-3 sm:w-auto sm:text-sm">
                                Simpan Tanda Tangan
                            </button>
                            <button type="button" onclick="closeSignModal()" class="mt-3 w-full inline-flex justify-center rounded-xl border border-slate-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-slate-700 hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-slate-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                                Batal
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script>
    <script>
        const modal = document.getElementById('signModal');
        const modalAttendanceId = document.getElementById('modalAttendanceId');
        const modalDate = document.getElementById('modalDate');
        let signaturePad;

        function openSignModal(id, date) {
            modalAttendanceId.value = id;
            modalDate.innerText = date;
            modal.classList.remove('hidden');
            
            // Init canvas
            const canvas = document.getElementById('userSignatureCanvas');
            // Resize logic
            const ratio = Math.max(window.devicePixelRatio || 1, 1);
            canvas.width = canvas.parentElement.offsetWidth * ratio;
            canvas.height = canvas.parentElement.offsetHeight * ratio;
            canvas.getContext("2d").scale(ratio, ratio);

            signaturePad = new SignaturePad(canvas, {
                backgroundColor: 'rgba(255, 255, 255, 0)',
                penColor: 'rgb(30, 41, 59)'
            });
        }

        function closeSignModal() {
            modal.classList.add('hidden');
        }

        document.getElementById('clearUserSignature').addEventListener('click', () => {
            if(signaturePad) signaturePad.clear();
        });

        window.submitSign = function() {
            if (signaturePad.isEmpty()) {
                alert("Mohon tanda tangan terlebih dahulu.");
                event.preventDefault();
                return;
            }
            document.getElementById('userSignatureInput').value = signaturePad.toDataURL();
        };
    </script>
</x-app-layout>
