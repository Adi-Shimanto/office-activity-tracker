<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Meetings and Outcome
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <a href="{{ route('meetings.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded mb-4 inline-block">Create New Meeting</a>
                    @if(session('success'))
                        <div class="mb-4 p-2 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
                    @endif
                    @forelse ($meetings as $meeting)
                        <div class="mb-4 p-4 border-b">
                            <h3 class="text-lg font-semibold">{{ $meeting->title }}</h3>
                            <p><strong>Date:</strong> {{ $meeting->date }}</p>
                            <p><strong>Place:</strong> {{ $meeting->place }}</p>
                            <p><strong>Topics:</strong> {{ $meeting->topics }}</p>
                            <p><strong>Online Link:</strong> <a href="{{ $meeting->online_link }}" target="_blank">{{ $meeting->online_link }}</a></p>
                            @if($meeting->pdf_file)
                                <p><strong>PDF:</strong> <a href="{{ asset('storage/' . $meeting->pdf_file) }}" target="_blank">Download</a></p>
                            @endif
                            <p><strong>Created By:</strong> {{ $meeting->user->name }}</p>
                            <p><strong>Assigned Employees:</strong> {{ implode(', ', $meeting->employees->pluck('name')->all()) }}</p>
                            <a href="{{ route('meetings.edit', $meeting->id) }}" class="text-blue-600">Edit</a>
                            <form action="{{ route('meetings.destroy', $meeting->id) }}" method="POST" class="inline ml-4">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600" onclick="return confirm('Are you sure?')">Delete</button>
                            </form>
                        </div>
                    @empty
                        <p>No meetings found.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>