<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Attendance Report') }}
        </h2>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8">
        @if($attendance->isEmpty())
            <p class="text-center text-gray-500">No attendance records found.</p>
        @else
            <table class="min-w-full border border-gray-300 rounded-lg overflow-hidden">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="border px-4 py-2">Employee ID</th>
                        <th class="border px-4 py-2">Name</th>
                        <th class="border px-4 py-2">Date</th>
                        <th class="border px-4 py-2">Time</th>
                        <th class="border px-4 py-2">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($attendance as $record)
                    <tr class="text-center">
                        <td class="border px-4 py-2">{{ $record->user->employee_id }}</td>
                        <td class="border px-4 py-2">{{ $record->user->name }}</td>
                        <td class="border px-4 py-2">{{ $record->date }}</td>
                        <td class="border px-4 py-2">{{ $record->time }}</td>
                        <td class="border px-4 py-2">{{ $record->status }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</x-app-layout>