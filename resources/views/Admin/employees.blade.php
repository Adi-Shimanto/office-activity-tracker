<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Employee Profiles') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            {{-- Error Message --}}
            @if(session('error'))
                <div class="mt-4 p-3 bg-red-100 text-red-800 rounded shadow">
                    {{ session('error') }}
                </div>
            @endif

            @forelse ($employees as $employee)
                <div class="mt-6 bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <img src="{{ $employee->profile_photo_path ? asset('storage/' . $employee->profile_photo_path) : asset('images/default-avatar.png') }}" alt="Profile Photo" class="w-16 h-16 rounded-full mr-4">
                                <div>
                                    <h3 class="text-lg font-semibold">{{ $employee->name }}</h3>
                                    <p><strong>Employee ID:</strong> {{ $employee->employee_id ?? 'Not provided' }}</p>
                                    <p><strong>Email:</strong> {{ $employee->email }}</p>
                                    <p><strong>Phone:</strong> {{ $employee->phone ?? 'Not provided' }}</p>
                                    <p><strong>Position:</strong> {{ $employee->position ?? 'Not provided' }}</p>
                                    <p><strong>Address:</strong> {{ $employee->house_address ?? 'Not provided' }}</p>
                                </div>
                            </div>
                            <div class="flex space-x-2">
                                <a href="{{ route('admin.employees.edit', $employee->id) }}" class="px-3 py-1 bg-blue-600 text-white font-semibold rounded hover:bg-blue-700">Edit</a>
                                <form action="{{ route('admin.employees.destroy', $employee->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1 bg-red-600 text-white font-semibold rounded hover:bg-red-700" onclick="return confirm('Are you sure you want to delete {{ $employee->name }}?')">Delete</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="mt-6 p-6 bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <p class="text-gray-900 dark:text-gray-100">No employees found.</p>
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>