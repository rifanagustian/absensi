<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Hadir Peserta Magang</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 10mm;
        }
        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .header h1 {
            font-size: 14px;
            font-weight: bold;
            margin: 0;
            text-transform: uppercase;
        }
        .info {
            text-align: center;
            font-weight: bold;
            margin-top: 5px;
        }
        .week-info {
            font-weight: bold;
            margin-bottom: 5px;
            text-transform: uppercase;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }
        th, td {
            border: 1px solid black;
            padding: 2px;
            text-align: center;
            vertical-align: middle;
            font-size: 9px;
            overflow: hidden;
        }
        /* Width adjustments */
        th.no-col { width: 3%; }
        th.name-col { width: 12%; }
        /* Dynamic date col widths */
        
        .signature-box {
            height: 25px; /* Box for signature */
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .signature-img {
            max-height: 25px;
            max-width: 100%;
        }
        .footer {
            margin-top: 40px;
            text-align: right;
            padding-right: 50px;
        }
        .footer p {
            margin: 0;
            margin-bottom: 60px; /* Space for signature */
        }
        @media print {
            .no-print { display: none; }
            body { -webkit-print-color-adjust: exact; }
        }
        .libur-cell {
            background-color: #f3f4f6 !important;
            font-weight: bold;
            font-size: 10px;
            letter-spacing: 1px;
            text-align: center;
            vertical-align: middle;
            color: #374151;
        }
        .permission-cell {
            background-color: #fef3c7 !important; /* amber-100 */
            color: #d97706 !important; /* amber-600 */
            font-weight: bold;
            font-size: 10px;
            letter-spacing: 1px;
            text-align: center;
            vertical-align: middle;
        }
    </style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body onload="window.print()">

    <div class="no-print fixed top-0 left-0 w-full z-50 bg-white/90 backdrop-blur-md border-b border-slate-200 shadow-sm py-4 px-8 flex justify-between items-center print:hidden">
        <div class="text-slate-600 font-bold text-sm flex items-center gap-2">
            <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2.94-5.542A2 2 0 0110 5.07 1 1 0 0110 5h4a1 1 0 011 1v4.07a2 2 0 01-.105 1.554L10 16.5m-5 3.5h14"></path></svg>
            <span class="hidden md:inline">Pratinjau Cetak</span>
        </div>
        <div class="flex items-center gap-3">
            <button onclick="window.history.back()" class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-600 font-bold text-sm hover:bg-slate-50 transition flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Kembali
            </button>
            <button onclick="window.print()" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-bold text-sm shadow-lg shadow-indigo-500/30 transition transform hover:-translate-y-0.5 active:translate-y-0 flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                Download PDF
            </button>
        </div>
    </div>
    <!-- Spacer so content is not hidden behind fixed header -->
    <div class="h-24 no-print"></div>

    <div class="header">
        <h1>DAFTAR HADIR PESERTA MAGANG KEMNAKER BATCH 2</h1>
        <div class="info">
            PROFESI: {{ strtoupper($coordinator->division->name) }} ................................... / RUANGAN ...........................................<br>
            PERIODE {{ $startDate->format('d F Y') }} - {{ $endDate->format('d F Y') }}
        </div>
    </div>

    <div class="week-info">MINGGU...</div>

    <table>
        <thead>
            <tr>
                <th rowspan="3" class="no-col">NO</th>
                <th rowspan="3" class="name-col">NAMA</th>
                @foreach($dates as $date)
                    <th colspan="4">{{ $date->format('d-M-y') }}</th>
                @endforeach
            </tr>
            <tr>
                @foreach($dates as $date)
                    <th colspan="2">DATANG</th>
                    <th colspan="2">PULANG</th>
                @endforeach
            </tr>
            <tr>
                @foreach($dates as $date)
                    <th>JAM</th>
                    <th>TTD</th>
                    <th>JAM</th>
                    <th>TTD</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach($users as $index => $user)
                <tr>
                    <td>{{ $index + 1 }}.</td>
                    <td style="text-align: left; padding-left: 5px;">{{ $user->name }}</td>
                    
                    @foreach($dates as $date)
                        @php
                            $att = $attendances->has($user->id) 
                                    ? $attendances[$user->id]->firstWhere('date', $date->toDateString()) 
                                    : null;
                            
                            $isIT = $coordinator->division && $coordinator->division->name === 'Tenaga IT';
                            $isWeekend = $date->isSaturday() || $date->isSunday();
                        @endphp

                        @if($isIT && $isWeekend)
                            <td colspan="4" class="libur-cell">LIBUR</td>
                        @elseif($att && $att->permission_type)
                            <td colspan="4" class="permission-cell">{{ strtoupper($att->permission_type) }}</td>
                        @else
                            <!-- Check In -->
                            <td>
                                {{ $att ? \Carbon\Carbon::parse($att->check_in_time)->format('H:i') : '' }}
                            </td>
                            <td>
                                <div class="signature-box">
                                    @if($att && $att->check_in_signature)
                                        <img src="{{ $att->check_in_signature }}" class="signature-img" alt="TTD">
                                    @endif
                                </div>
                            </td>
                            
                            <!-- Check Out -->
                            <td>
                                @php
                                    $displayCheckOut = '';
                                    if ($att) {
                                        $isFriday = \Carbon\Carbon::parse($att->date)->isFriday();

                                        if ($isIT && $isFriday && ($att->check_out_time || $att->manual_check_out)) {
                                            $displayCheckOut = '16:30'; 
                                        } elseif ($att->check_out_time) {
                                            $displayCheckOut = \Carbon\Carbon::parse($att->check_out_time)->format('H:i');
                                        }
                                    }
                                @endphp
                                {{ $displayCheckOut }}
                            </td>
                            <td>
                                <div class="signature-box">
                                    @if($att && $att->check_out_signature)
                                        <img src="{{ $att->check_out_signature }}" class="signature-img" alt="TTD">
                                    @endif
                                </div>
                            </td>
                        @endif
                    @endforeach
                </tr>
            @endforeach
            
            <!-- Add empty rows if needed to fill the page like in the sample -->
            @for($i = $users->count() + 1; $i <= 10; $i++)
                <tr>
                    <td>{{ $i }}.</td>
                    <td></td>
                    @foreach($dates as $date)
                        <td></td><td></td><td></td><td></td>
                    @endforeach
                </tr>
            @endfor
        </tbody>
    </table>

    <div class="footer">
        <p>Mengetahui,<br>MENTOR</p>
        <div style="border-bottom: 1px dotted black; width: 200px; display: inline-block;"></div>
    </div>

</body>
</html>
