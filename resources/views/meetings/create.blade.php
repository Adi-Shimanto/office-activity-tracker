<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Create Meeting
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    @if($errors->any())
                        <div class="mb-4 p-2 bg-red-100 text-red-800 rounded">
                            <ul>
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form action="{{ route('meetings.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-4">
                            <label for="title" class="block">Title</label>
                            <input type="text" name="title" class="border p-2 w-full" required>
                        </div>
                        <div class="mb-4">
                            <label for="date" class="block">Date</label>
                            <input type="date" name="date" class="border p-2 w-full" required>
                        </div>
                        <div class="mb-4">
                            <label for="place" class="block">Place</label>
                            <input type="text" name="place" class="border p-2 w-full" required>
                        </div>
                        <div class="mb-4">
                            <label for="topics" class="block">Topics</label>
                            <textarea name="topics" class="border p-2 w-full" required></textarea>
                        </div>
                        <div class="mb-4">
                            <label for="online_link" class="block">Online Link</label>
                            <input type="url" name="online_link" class="border p-2 w-full">
                        </div>
                        <div class="mb-4">
                            <label for="pdf_file" class="block">PDF File</label>
                            <input type="file" name="pdf_file" class="border p-2 w-full">
                        </div>
                        <div class="mb-4">
                            <label for="employees" class="block">Assign to Employees</label>
                            <select name="employees[]" multiple class="border p-2 w-full" required>
                                @foreach($employees as $employee)
                                    <option value="{{ $employee->id }}">{{ $employee->name }} ({{ $employee->employee_id }})</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Create Meeting</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>