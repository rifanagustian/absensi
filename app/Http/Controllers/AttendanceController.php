<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $attendance = Attendance::where('user_id', Auth::id())
                                ->where('date', $today)
                                ->first();

        return view('attendance.index', compact('attendance'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:check_in,check_out,permission',
            'signature' => 'required_if:type,check_in,check_out',
            'permission_type' => 'required_if:type,permission|in:sakit,izin',
            'permission_description' => 'required_if:type,permission',
            'permission_proof' => 'required_if:type,permission|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $user = Auth::user();
        $today = Carbon::today();
        $now = Carbon::now();

        $attendance = Attendance::firstOrNew([
            'user_id' => $user->id,
            'date' => $today,
        ]);

        if ($request->type === 'permission') {
            // Allow submission if no attendance OR if previous permission was rejected
            if ($attendance->exists && $attendance->permission_status !== 'rejected') {
                return back()->with('error', 'Anda sudah melakukan absensi atau mengajukan izin hari ini.');
            }
            
            $path = $attendance->permission_proof; // Keep old proof by default
            if ($request->hasFile('permission_proof')) {
                $path = $request->file('permission_proof')->store('permissions', 'public');
            }

            $attendance->status = $request->permission_type; 
            $attendance->permission_type = $request->permission_type;
            $attendance->permission_description = $request->permission_description;
            $attendance->permission_proof = $path;
            $attendance->permission_status = 'pending'; // Reset status to pending on resubmit
            
            $attendance->save();
            return redirect()->route('dashboard')->with('success', 'Pengajuan izin berhasil dikirim.');
        }

        if ($request->type === 'check_in') {
            if ($attendance->check_in_time) {
                return back()->with('error', 'Anda sudah melakukan Check-in hari ini.');
            }
            // If try to check in but already has permission
            if ($attendance->permission_type) {
                 return back()->with('error', 'Anda sudah mengajukan izin hari ini.');
            }

            $attendance->check_in_time = $now->format('H:i:s');
            $attendance->check_in_signature = $request->signature;
            
            // Determine Shift Start Time based on User Settings
            $shiftStart = '08:00:00'; // Default system start
            if ($user->is_shift_active && $user->shift_start) {
                $shiftStart = $user->shift_start;
            } else if ($user->division && $user->division->start_time) {
                 // Future-proofing: if division has specific start time
                 // $shiftStart = $user->division->start_time; 
            }

            // Calculate Lateness (Late if checked in > 15 mins after shift start)
            $limitTime = Carbon::createFromFormat('H:i:s', $shiftStart)->addMinutes(15);
            $checkInTime = Carbon::createFromFormat('H:i:s', $attendance->check_in_time);

            if ($checkInTime->gt($limitTime)) {
                $attendance->status = 'late';
            } else {
                $attendance->status = 'present';
            }
        } else {
            if (!$attendance->exists) {
                 return back()->with('error', 'Anda belum melakukan Check-in.');
            }
             if ($attendance->check_out_time) {
                return back()->with('error', 'Anda sudah melakukan Check-out hari ini.');
            }
            $attendance->check_out_time = $now->format('H:i:s');
            $attendance->check_out_signature = $request->signature;
        }

        $attendance->save();

        return redirect()->route('dashboard')->with('success', 'Berhasil mencatat kehadiran!');
    }
}
