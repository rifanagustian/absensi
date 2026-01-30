<?php

namespace App\Http\Controllers;

use App\Models\Division;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;

use App\Models\SystemSetting;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        $divisions = Division::all();
        $selectedDivision = $request->division_id;
        $date = $request->has('date') ? Carbon::parse($request->date) : Carbon::today();

        $search = $request->input('search');
        $maintenance = SystemSetting::where('key', 'maintenance_mode')->first();
        $isMaintenanceMode = $maintenance && $maintenance->value === '1';

        // 1. Get Users (filtered)
        $userQuery = User::where('role', '!=', 'admin');
        
        if ($selectedDivision) {
            $userQuery->where('division_id', $selectedDivision);
        }

        if ($search) {
            $userQuery->where('name', 'like', "%{$search}%");
        }

        $users = $userQuery->with(['division', 'attendances' => function($q) use ($date) {
            $q->where('date', $date);
        }])->get();

        // 2. Calculate Stats
        $stats = [
            'total_users' => $users->count(),
            'present' => 0,
            'late' => 0,
            'permission' => 0,
            'absent' => 0,
        ];

        foreach($users as $user) {
            $attendance = $user->attendances->first();

            if (!$attendance) {
                $stats['absent']++;
            } else {
                if ($attendance->permission_type) {
                    $stats['permission']++;
                } else {
                    $stats['present']++; // Count as present
                    if ($attendance->status == 'late') {
                        $stats['late']++; // Also count as late (subset of present usually, or could be separate)
                    }
                }
            }
        }

        return view('admin.dashboard', compact('divisions', 'selectedDivision', 'stats', 'users', 'date', 'search', 'isMaintenanceMode'));
    }

    public function toggleMaintenance(Request $request)
    {
        $setting = SystemSetting::firstOrNew(['key' => 'maintenance_mode']);
        $setting->value = $setting->value === '1' ? '0' : '1';
        $setting->save();

        $status = $setting->value === '1' ? 'AKTIF' : 'NON-AKTIF';
        return redirect()->back()->with('success', "Mode Maintenance berhasil diubah menjadi: $status");
    }

    public function manualIndex()
    {
        // Get all pending manual requests
        $requests = \App\Models\Attendance::where('manual_request_status', 'pending')
                    ->with(['user', 'user.division'])
                    ->orderBy('date', 'desc')
                    ->get();
                    
        return view('admin.manual_attendance.index', compact('requests'));
    }

    public function manualUpdate(Request $request, \App\Models\Attendance $attendance)
    {
         $request->validate([
            'status' => 'required|in:approved,rejected',
        ]);

        $attendance->manual_request_status = $request->status;
        
        if ($request->status == 'approved') {
            
            // Case 1: Correction Request (Has manual times)
            if ($attendance->manual_check_in || $attendance->manual_check_out) {
                if ($attendance->manual_check_in) {
                    $attendance->check_in_time = $attendance->manual_check_in; 
                }
                if ($attendance->manual_check_out) {
                    $attendance->check_out_time = $attendance->manual_check_out;
                }
                $attendance->status = 'present';
            }
            // Case 2: Permission Request (Has permission type)
            elseif ($attendance->permission_type) {
                // Set status to the permission type (sakit/izin/cuti)
                $attendance->status = $attendance->permission_type;
                $attendance->permission_status = 'approved';
                
                // Ensure times are null if they were somehow set previously, or keep them?
                // Usually for permission we don't need check_in_time unless it's a half-day, but current logic assumes full day per row.
                $attendance->check_in_time = null;
                $attendance->check_out_time = null;
            }
        } elseif ($request->status == 'rejected') {
            // If rejected, handle permission rejection if applicable
             if ($attendance->permission_type) {
                $attendance->permission_status = 'rejected';
            }
        }

        $attendance->save();

        return redirect()->back()->with('success', 'Pengajuan berhasil diproses.');
    }
}
