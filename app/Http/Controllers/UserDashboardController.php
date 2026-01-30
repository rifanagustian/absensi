<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserDashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $divisionName = $user->division ? $user->division->name : null;
        $announcements = \App\Models\Announcement::where('is_active', true)->orderBy('created_at', 'desc')->get();

        if ($divisionName === 'Tenaga IT') {
            return view('user.dashboard_it', compact('announcements'));
        } elseif ($divisionName === 'Tenaga Kesehatan (Nakes)') {
            return view('user.dashboard_nakes', compact('announcements'));
        } elseif ($divisionName === 'Administrasi') {
             return view('user.dashboard_admin', compact('announcements'));
        }

        // Default layout for unknown or generic divisions
        return view('user.dashboard', compact('announcements'));
    }
}
