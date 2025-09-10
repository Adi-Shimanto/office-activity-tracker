<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validated();

        if ($request->hasFile('profile_photo')) {
            if ($user->profile_photo_path) {
                Storage::delete($user->profile_photo_path);
            }
            $data['profile_photo_path'] = $request->file('profile_photo')->store('profile_photos', 'public');
        }

        $user->fill($data);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }

    /**
     * Display all employee profiles for admin.
     */
    public function adminViewEmployees(): View
    {
        $employees = User::where('role', 'employee')->get();
        return view('admin.employees', compact('employees'));
    }

    /**
     * Show the form for editing the specified employee.
     */
    public function editEmployee($id): View
    {
        $employee = User::findOrFail($id);
        if (Auth::user()->role !== 'admin' || $employee->role !== 'employee') {
            abort(403, 'Unauthorized access or invalid employee');
        }
        return view('profile.edit', ['user' => $employee]);
    }

    /**
     * Update the specified employee.
     */
    public function updateEmployee(ProfileUpdateRequest $request, $id): RedirectResponse
    {
        $employee = User::findOrFail($id);
        if (Auth::user()->role !== 'admin' || $employee->role !== 'employee') {
            return Redirect::route('admin.employees')->with('error', 'Unauthorized access or invalid employee');
        }

        $data = $request->validated();

        if ($request->hasFile('profile_photo')) {
            if ($employee->profile_photo_path) {
                Storage::delete($employee->profile_photo_path);
            }
            $data['profile_photo_path'] = $request->file('profile_photo')->store('profile_photos', 'public');
        }

        $employee->fill($data);

        if ($employee->isDirty('email')) {
            $employee->email_verified_at = null;
        }

        $employee->save();

        return Redirect::route('admin.employees')->with('status', 'employee-updated');
    }

    /**
     * Delete the specified employee.
     */
    public function destroyEmployee(Request $request, $id): RedirectResponse
    {
        $employee = User::findOrFail($id);
        if (Auth::user()->role !== 'admin' || $employee->role !== 'employee') {
            return Redirect::route('admin.employees')->with('error', 'Unauthorized access or invalid employee');
        }

        if ($employee->profile_photo_path) {
            Storage::delete($employee->profile_photo_path);
        }

        $employee->delete();

        return Redirect::route('admin.employees')->with('success', 'Employee deleted successfully');
    }

    /**
     * AJAX search for employee suggestions.
     */
    public function searchEmployeeSuggestions(Request $request)
    {
        $query = $request->input('q');
        $employees = User::where('role', 'employee')
            ->where(function ($q) use ($query) {
                $q->where('name', 'like', "%$query%")
                  ->orWhere('employee_id', 'like', "%$query%")
                  ->orWhere('position', 'like', "%$query%");
            })
            ->limit(10)
            ->get(['id', 'name', 'employee_id', 'position']);

        return response()->json($employees);
    }

    /**
     * Search employee and redirect to profile page.
     */
    public function searchEmployee(Request $request)
    {
        $query = $request->input('query');
        Log::info('Search query received: ' . $query); // Debug log

        if (!$query) {
            Log::info('No query provided, redirecting to home');
            return redirect()->route('home')->with('message', 'Please enter a search term.');
        }

        $employee = null;

        // First, try to find by exact ID if the query is numeric
        if (is_numeric($query)) {
            $employee = User::where('role', 'employee')->find($query);
            Log::info('Searched by ID: ' . $query . ', Result: ' . ($employee ? 'Found' : 'Not Found'));
        }

        // If no ID match, fall back to like search
        if (!$employee) {
            $employee = User::where('role', 'employee')
                ->where(function ($q) use ($query) {
                    $q->where('name', 'like', "%$query%")
                      ->orWhere('employee_id', 'like', "%$query%")
                      ->orWhere('position', 'like', "%$query%");
                })
                ->first();
            Log::info('Searched by like: ' . $query . ', Result: ' . ($employee ? 'Found' : 'Not Found'));
        }

        if ($employee) {
            Log::info('Redirecting to profile for ID: ' . $employee->id);
            return redirect()->route('employee.profile', $employee->id);
        }

        Log::info('No employee found, redirecting to home');
        return redirect()->route('home')->with('message', 'No employee found.');
    }

    /**
     * Show individual employee profile.
     */
    public function showEmployeeProfile($id)
    {
        $employee = User::where('role', 'employee')->findOrFail($id);
        return view('employee-profile', compact('employee'));
    }
}