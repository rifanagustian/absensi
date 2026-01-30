<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class CoordinatorController extends Controller
{
    public function index()
    {
        $coordinator = Auth::user();
        $divisionId = $coordinator->division_id;
        $date = Carbon::today();

        $stats = [
            'total_users' => 0,
            'present' => 0,
            'late' => 0,
            'permission' => 0,
            'absent' => 0,
        ];

        if ($divisionId) {
            $users = User::where('division_id', $divisionId)
                        ->whereIn('role', ['user', 'coordinator']) // Count both staff and coordinator
                        ->with(['attendances' => function($q) use ($date) {
                            $q->where('date', $date);
                        }])->get();

            $stats['total_users'] = $users->count();

            foreach($users as $user) {
                $attendance = $user->attendances->first();

                if (!$attendance) {
                    $stats['absent']++;
                } else {
                    if ($attendance->permission_type) {
                        $stats['permission']++;
                    } else {
                         $stats['present']++;
                         if ($attendance->status == 'late') {
                             $stats['late']++;
                         }
                    }
                }
            }
        }

        $announcements = \App\Models\Announcement::where('is_active', true)->orderBy('created_at', 'desc')->get();

        return view('coordinator.dashboard', compact('stats', 'announcements'));
    }

    public function attendance(Request $request)
    {
        $coordinator = Auth::user();
        $divisionId = $coordinator->division_id;

        if (!$divisionId) {
             return redirect()->route('coordinator.dashboard')->with('error', 'Anda belum memiliki divisi.');
        }

        $query = Attendance::whereHas('user', function($q) use ($divisionId) {
            $q->where('division_id', $divisionId);
        });

        if ($request->has('date')) {
            $query->where('date', $request->date);
        } else {
            $query->where('date', Carbon::today());
        }

        $attendances = $query->with('user')->get();

        return view('coordinator.attendance.index', compact('attendances'));
    }

    public function export(Request $request)
    {
        $coordinator = Auth::user();
        $divisionId = $coordinator->division_id;

        if (!$divisionId) {
             return redirect()->back()->with('error', 'Anda belum memiliki divisi.');
        }
        
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', Carbon::now()->endOfMonth()->toDateString());

        $attendances = Attendance::whereHas('user', function($q) use ($divisionId) {
                $q->where('division_id', $divisionId);
            })
            ->whereBetween('date', [$startDate, $endDate])
            ->with('user')
            ->orderBy('date', 'desc')
            ->get();

        $filename = "absensi_divisi_{$divisionId}_{$startDate}_{$endDate}.csv";

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = array('Tanggal', 'Nama Pegawai', 'Jam Masuk', 'Jam Pulang', 'Status');

        $callback = function() use($attendances, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($attendances as $attendance) {
                $row['Tanggal']  = $attendance->date;
                $row['Nama Pegawai'] = $attendance->user->name;
                $row['Jam Masuk']  = $attendance->check_in_time;
                $row['Jam Pulang']  = $attendance->check_out_time;
                $row['Status']  = $attendance->status;

                fputcsv($file, array($row['Tanggal'], $row['Nama Pegawai'], $row['Jam Masuk'], $row['Jam Pulang'], $row['Status']));
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportPdf(Request $request)
    {
        $coordinator = Auth::user();
        $divisionId = $coordinator->division_id;

        if (!$divisionId) {
             return redirect()->back()->with('error', 'Anda belum memiliki divisi.');
        }
        
        $startDate = Carbon::parse($request->input('start_date', Carbon::now()->startOfWeek()->toDateString()));
        $endDate = Carbon::parse($request->input('end_date', Carbon::now()->endOfWeek()->toDateString()));

        // Ensure we don't try to print too many days if user selects a huge range, limit to 7 days for the "Weekly" format in the image, or handle dynamic columns. 
        // The image shows a week. Let's iterate day by day.
        $dates = [];
        for($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {
            $dates[] = $date->copy();
        }

        $users = User::where('division_id', $divisionId)
                    ->whereIn('role', ['user', 'coordinator']) // Participants and Coordinator
                    ->orderBy('name')
                    ->get();
                    
        $attendances = Attendance::whereIn('user_id', $users->pluck('id'))
            ->whereBetween('date', [$startDate->toDateString(), $endDate->toDateString()])
            ->get()
            ->groupBy('user_id');

        return view('coordinator.attendance.print', compact('coordinator', 'users', 'attendances', 'dates', 'startDate', 'endDate'));
    }

    public function manualCreate()
    {
        $coordinator = Auth::user();
        if (!$coordinator->division_id) {
            return redirect()->back()->with('error', 'Anda belum punya divisi.');
        }

        // Feature lock based on Division Settings
        if (!$coordinator->division->allows_manual_attendance) {
             return redirect()->route('coordinator.dashboard')->with('error', 'Fitur ini belum diaktifkan untuk divisi Anda.');
        }

        $users = User::where('division_id', $coordinator->division_id)
                     ->whereIn('role', ['user', 'coordinator'])
                     ->orderBy('name')
                     ->get();

        $requests = Attendance::whereIn('user_id', $users->pluck('id'))
                        ->whereNotNull('manual_request_status')
                        ->orderBy('created_at', 'desc')
                        ->with('user')
                        ->get();

        return view('coordinator.manual_attendance.create', compact('users', 'requests'));
    }

    public function manualStore(Request $request)
    {
        $rules = [
            'user_id' => 'required|exists:users,id',
            'start_date' => 'required|date|before_or_equal:today',
            'end_date' => 'nullable|date|after_or_equal:start_date|before_or_equal:today',
            'manual_reason' => 'required|string',
            'request_type' => 'required|in:correction,permission',
        ];

        // Validation for Signature
        if ($request->user_id == Auth::id()) {
            $rules['signature'] = 'required|string';
        } else {
            $rules['signature'] = 'nullable|string';
        }

        // Conditional Validation based on Type
        if ($request->request_type === 'permission') {
            $rules['permission_type'] = 'required|in:sakit,izin,cuti';
        }

        $request->validate($rules);

        $endDate = $request->end_date ?? $request->start_date;
        $period = \Carbon\CarbonPeriod::create($request->start_date, $endDate);
        
        $manualCheckIn = null;
        $manualCheckOut = null;
        
        // Time logic only for correction
        if ($request->request_type === 'correction') {
            if ($request->check_in_hour !== null && $request->check_in_minute !== null && $request->check_in_hour !== '' && $request->check_in_minute !== '') {
                $manualCheckIn = sprintf('%02d:%02d:00', $request->check_in_hour, $request->check_in_minute);
            }

            if ($request->check_out_hour !== null && $request->check_out_minute !== null && $request->check_out_hour !== '' && $request->check_out_minute !== '') {
                $manualCheckOut = sprintf('%02d:%02d:00', $request->check_out_hour, $request->check_out_minute);
            }

            if (!$manualCheckIn && !$manualCheckOut) {
                return back()->with('error', 'Untuk koreksi absensi, minimal isi Jam Masuk ATAU Jam Pulang.');
            }
        }

        $count = 0;
        $isIT = Auth::user()->division && Auth::user()->division->name === 'Tenaga IT';

        foreach ($period as $date) {
            $dateStr = $date->toDateString();
            
            $attendance = Attendance::firstOrNew([
                'user_id' => $request->user_id,
                'date' => $dateStr,
            ]);

            $attendance->manual_request_status = 'pending';
            $attendance->manual_reason = $request->manual_reason;

            if ($request->request_type === 'correction') {
                $attendance->manual_check_in = $manualCheckIn;
                $attendance->manual_check_out = $manualCheckOut;
                
                // Reset permission fields if switching to correction
                $attendance->permission_type = null;
                $attendance->permission_status = null;
                
                // Logic khusus IT: Jumat pulang 15:30
                if ($isIT && $date->isFriday() && $manualCheckOut) {
                    $attendance->manual_check_out = '15:30:00';
                }

                // Handle Signature for Correction
                 if ($manualCheckIn) {
                    if ($request->signature) {
                        $attendance->check_in_signature = $request->signature;
                    } else {
                         // If submitting for other, clear signature requirements so they can sign later
                         $attendance->check_in_signature = null;
                    }
                }
                if ($manualCheckOut) {
                    if ($request->signature) {
                        $attendance->check_out_signature = $request->signature;
                    } else {
                        $attendance->check_out_signature = null;
                    }
                }

            } elseif ($request->request_type === 'permission') {
                $attendance->permission_type = $request->permission_type;
                $attendance->permission_status = 'pending'; // Also set permission status to pending logic
                
                // Clear manual times if switching to permission
                $attendance->manual_check_in = null;
                $attendance->manual_check_out = null;
                
                // Permission generally doesn't require check-in/out signatures in this context, 
                // but we might want to save a signature as 'permission_proof' if we had a field, or just ignoring it for now as it's not a check-in/out.
                // Assuming permission doesn't use the check_in_signature field to avoid confusion.
            }
            
            $attendance->save();
            $count++;
        }

        $msgType = $request->request_type === 'permission' ? 'izin' : 'koreksi absensi';
        return redirect()->back()->with('success', "Berhasil mengajukan $msgType untuk $count hari." . ($request->user_id != Auth::id() && $request->request_type == 'correction' ? " Menunggu tanda tangan User & Approval Admin." : " Menunggu approval Admin."));
    }
    public function permissions()
    {
        $coordinator = Auth::user();
        $divisionId = $coordinator->division_id;

        if (!$divisionId) {
             return redirect()->route('coordinator.dashboard')->with('error', 'Anda belum memiliki divisi.');
        }

        $permissions = Attendance::whereHas('user', function($q) use ($divisionId) {
                $q->where('division_id', $divisionId);
            })
            ->whereNotNull('permission_type')
            ->where('permission_status', 'pending')
            ->with('user')
            ->orderBy('date', 'desc')
            ->get();

        return view('coordinator.permissions.index', compact('permissions'));
    }

    public function updatePermission(Request $request, Attendance $attendance)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected',
        ]);

        $attendance->permission_status = $request->status;
        $attendance->save(); // If rejected, status might revert to 'absent,' but keeping 'rejected' + permission_type tells the story better.

        // If approved, we assume status remains 'sakit' or 'izin'.
        // If rejected, we might want to update the main status to 'absent' if needed, but keeping 'sakit'/'izin' with 'rejected' status is fine for audit.
        
        $msg = $request->status == 'approved' ? 'Izin disetujui.' : 'Izin ditolak.';
        return redirect()->back()->with('success', $msg);
    }
}
