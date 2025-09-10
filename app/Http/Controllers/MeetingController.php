<?php

namespace App\Http\Controllers;

use App\Models\Meeting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth; // Add this import for auth()->id()

class MeetingController extends Controller
{
    public function index()
    {
        $meetings = Meeting::with('employees')->get();
        return view('meetings.index', compact('meetings'));
    }

    public function create()
    {
        $employees = User::where('role', 'employee')->get();
        return view('meetings.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'date' => 'required|date',
            'place' => 'required|string|max:255',
            'topics' => 'required',
            'online_link' => 'nullable|url',
            'pdf_file' => 'nullable|file|mimes:pdf|max:2048', // 2MB max
            'employees' => 'required|array',
        ]);

        $meeting = auth()->user()->meetings()->create([
            'title' => $request->title,
            'date' => $request->date,
            'place' => $request->place,
            'topics' => $request->topics,
            'online_link' => $request->online_link,
            'created_by' => Auth::id(), // Use Auth facade for clarity
        ]);

        if ($request->hasFile('pdf_file')) {
            $path = $request->file('pdf_file')->store('meeting_pdfs', 'public');
            $meeting->update(['pdf_file' => $path]);
        }

        $meeting->employees()->sync($request->employees);

        return redirect()->route('meetings.index')->with('success', 'Meeting created successfully');
    }

    public function edit(Meeting $meeting)
    {
        $employees = User::where('role', 'employee')->get();
        return view('meetings.edit', compact('meeting', 'employees'));
    }

    public function update(Request $request, Meeting $meeting)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'date' => 'required|date',
            'place' => 'required|string|max:255',
            'topics' => 'required',
            'online_link' => 'nullable|url',
            'pdf_file' => 'nullable|file|mimes:pdf|max:2048',
            'employees' => 'required|array',
        ]);

        $meeting->update([
            'title' => $request->title,
            'date' => $request->date,
            'place' => $request->place,
            'topics' => $request->topics,
            'online_link' => $request->online_link,
        ]);

        if ($request->hasFile('pdf_file')) {
            if ($meeting->pdf_file) {
                Storage::delete($meeting->pdf_file);
            }
            $path = $request->file('pdf_file')->store('meeting_pdfs', 'public');
            $meeting->update(['pdf_file' => $path]);
        }

        $meeting->employees()->sync($request->employees);

        return redirect()->route('meetings.index')->with('success', 'Meeting updated successfully');
    }

    public function destroy(Meeting $meeting)
    {
        if ($meeting->pdf_file) {
            Storage::delete($meeting->pdf_file);
        }
        $meeting->delete();
        return redirect()->route('meetings.index')->with('success', 'Meeting deleted successfully');
    }

    public function myMeetings()
    {
        $meetings = auth()->user()->meetings;
        return view('meetings.my-meetings', compact('meetings'));
    }
}