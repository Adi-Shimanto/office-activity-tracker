<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Attendance;

class AttendanceController extends Controller
{
    public function markAttendance(Request $request)
    {
        $user = Auth::user();

        if ($user->role !== 'employee') {
            return redirect()->back()->with('error', 'Only employees can mark attendance.');
        }

        $alreadyMarked = Attendance::where('user_id', $user->id)
            ->whereDate('date', now()->toDateString())
            ->exists();

        if ($alreadyMarked) {
            return redirect()->back()->with('error', 'Attendance already marked today.');
        }

        Attendance::create([
            'user_id' => $user->id,
            'date' => now()->toDateString(),
            'time' => now()->toTimeString(),
            'status' => 'Present',
        ]);

        return redirect()->back()->with('success', 'Attendance marked successfully.');
    }

    public function viewReport()
    {
        $user = Auth::user();

        if ($user->role !== 'admin') {
            abort(403, 'Unauthorized access.');
        }

        $attendance = Attendance::with('user')
            ->orderBy('date', 'desc')
            ->get();

        return view('Admin.attendance_report', compact('attendance'));
    }
}