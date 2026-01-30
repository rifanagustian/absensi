<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class UserManualAttendanceController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Fetch pending or approved/rejected manual requests for the user
        $requests = Attendance::where('user_id', $user->id)
                        ->where(function($q) {
                            $q->whereNotNull('manual_request_status');
                        })
                        ->orderBy('date', 'desc')
                        ->get();

        return view('user.manual_attendance.index', compact('requests'));
    }

    public function storeSignature(Request $request)
    {
        $request->validate([
            'attendance_id' => 'required|exists:attendances,id',
            'signature' => 'required|string',
        ]);

        $attendance = Attendance::where('id', $request->attendance_id)
                                ->where('user_id', Auth::id())
                                ->firstOrFail();

        // Apply signature where requested
        if ($attendance->manual_check_in && !$attendance->check_in_signature) {
            $attendance->check_in_signature = $request->signature;
        }
        
        if ($attendance->manual_check_out && !$attendance->check_out_signature) {
             // Usually same signature for both if wrapped in one request context.
            $attendance->check_out_signature = $request->signature;
        }

        $attendance->save();

        return redirect()->back()->with('success', 'Tanda tangan berhasil disimpan.');
    }
}
