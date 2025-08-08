<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit Task') }}
        </h2>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8">
        <form method="POST" action="{{ route('tasks.update', $task->id) }}">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="user_id" class="block text-gray-700 dark:text-gray-300">Assign to Employee</label>
                <select name="user_id" id="user_id"
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm @error('user_id') border-red-500 @enderror"
                        required>
                    <option value="">Select Employee</option>
                    @foreach($employees as $employee)
                        <option value="{{ $employee->id }}" {{ old('user_id', $task->user_id) == $employee->id ? 'selected' : '' }}>
                            {{ $employee->name }} ({{ $employee->employee_id }})
                        </option>
                    @endforeach
                </select>
                @error('user_id')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="title" class="block text-gray-700 dark:text-gray-300">Task Title</label>
                <input type="text" name="title" id="title"
                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm @error('title') border-red-500 @enderror"
                       value="{{ old('title', $task->title) }}" required>
                @error('title')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="description" class="block text-gray-700 dark:text-gray-300">Description</label>
                <textarea name="description" id="description"
                          class="mt-1 block w-full border-gray-300 rounded-md shadow-sm @error('description') border-red-500 @enderror">{{ old('description', $task->description) }}</textarea>
                @error('description')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="due_date" class="block text-gray-700 dark:text-gray-300">Due Date</label>
                <input type="date" name="due_date" id="due_date"
                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm @error('due_date') border-red-500 @enderror"
                       value="{{ old('due_date', $task->due_date) }}" required>
                @error('due_date')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mt-6">
                <button type="submit"
                        class="px-4 py-2 bg-blue-600 text-black font-semibold rounded hover:bg-blue-700">
                    Update Task
                </button>
            </div>
        </form>
    </div>
</x-app-layout>