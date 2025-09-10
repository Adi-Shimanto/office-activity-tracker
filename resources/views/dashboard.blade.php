<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <!-- Main Content (Left 3/4) -->
                <div class="col-span-3">
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900 dark:text-gray-100">
                            {{ __("You're logged in!") }}
                            <br>
                            <span class="text-sm text-gray-500 dark:text-gray-400">
                                Role: <strong>{{ auth()->user()->role ?? 'N/A' }}</strong>
                            </span>
                        </div>
                    </div>

                    <!-- Success Message -->
                    @if(session('success'))
                        <div class="mt-4 p-3 bg-green-100 text-green-800 rounded shadow">
                            {{ session('success') }}
                        </div>
                    @endif

                    <!-- Error Message -->
                    @if(session('error'))
                        <div class="mt-4 p-3 bg-red-100 text-red-800 rounded shadow">
                            {{ session('error') }}
                        </div>
                    @endif

                    <!-- Employee Links -->
                    @if(auth()->check() && auth()->user()->role === 'employee')
                        <div class="mt-6">
                            <form method="POST" action="{{ route('attendance.mark') }}">
                                @csrf
                                <button type="submit" 
                                    class="px-5 py-2 bg-blue-600 text-black font-semibold rounded hover:bg-blue-700">
                                    Mark Attendance
                                </button>
                            </form>
                        </div>
                        <div class="mt-4">
                            <a href="{{ route('tasks.my-tasks') }}" 
                               class="px-5 py-2 bg-purple-600 text-black font-semibold rounded hover:bg-purple-700">
                                View My Tasks
                            </a>
                        </div>
                        <div class="mt-4">
                            <a href="{{ route('meetings.my') }}" 
                               class="px-5 py-2 bg-indigo-600 text-black font-semibold rounded hover:bg-indigo-700">
                                My Meetings
                            </a>
                        </div>
                    @endif

                    <!-- Admin Links -->
                    @if(auth()->check() && auth()->user()->role === 'admin')
                        <div class="mt-6">
                            <a href="{{ route('attendance.report') }}" 
                               class="px-5 py-2 bg-green-600 text-black font-semibold rounded hover:bg-green-700">
                                View Attendance Report
                            </a>
                        </div>
                        <div class="mt-4">
                            <a href="{{ route('tasks.index') }}" 
                               class="px-5 py-2 bg-purple-600 text-black font-semibold rounded hover:bg-purple-700">
                                Manage Tasks
                            </a>
                        </div>
                        <div class="mt-4">
                            <a href="{{ route('admin.employees') }}" 
                               class="px-5 py-2 bg-purple-600 text-black font-semibold rounded hover:bg-purple-700">
                                View Employee Profiles
                            </a>
                        </div>
                        <div class="mt-4">
                            <a href="{{ route('meetings.index') }}" 
                               class="px-5 py-2 bg-indigo-600 text-black font-semibold rounded hover:bg-indigo-700">
                                Meetings and Outcome
                            </a>
                        </div>
                    @endif
                </div>

                <!-- Activity Status (Right 1/4) -->
                @if(auth()->check() && auth()->user()->role === 'employee')
                    <div class="col-span-1">
                        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                            <div class="p-6 text-gray-900 dark:text-gray-100">
                                <h3 class="text-xl font-semibold mb-4">Daily Activity Status</h3>
                                <ul class="space-y-4">
                                    <li><strong>Attendance:</strong> {{ $attendanceStatus }}</li>
                                    <li><strong>Task:</strong> {{ $taskStatus }}</li>
                                    <li><strong>Meeting-Date:</strong> {{ $meetingDate }}</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>