<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Task;
use App\Models\Meeting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        if (Auth::check() && Auth::user()->role === 'employee') {
            $userId = Auth::id();
            $today = now()->toDateString();

            // Attendance Status
            $attendance = Attendance::where('user_id', $userId)->where('date', $today)->first();
            $attendanceStatus = $attendance ? 'Given' : 'Not Given';

            // Task Status
            $tasks = Task::where('user_id', $userId)->where('due_date', $today)->get();
            $taskStatus = $tasks->isEmpty() ? 'None' : ($tasks->every(fn($task) => $task->status === 'Completed') ? 'Done' : 'Pending');

            // Meeting Date
            $meeting = Meeting::where('date', $today)->first(); // Only today's meeting
            $meetingDate = $meeting ? date('d/m/Y', strtotime($meeting->date)) : 'None';

            return view('dashboard', compact('attendanceStatus', 'taskStatus', 'meetingDate'));
        }

        return view('dashboard'); // Default view for non-employees
    }
}