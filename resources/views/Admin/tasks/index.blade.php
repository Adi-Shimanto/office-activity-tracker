<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Task Management') }}
        </h2>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8">
        @if(session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded shadow">
                {{ session('success') }}
            </div>
        @endif

        <div class="mb-4">
            <a href="{{ route('tasks.create') }}"
               class="px-4 py-2 bg-blue-600 text-black font-semibold rounded hover:bg-blue-700">
                Assign New Task
            </a>
        </div>

        @if($tasks->isEmpty())
            <p class="text-center text-gray-500">No tasks found.</p>
        @else
            <table class="min-w-full border border-gray-300 rounded-lg overflow-hidden">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="border px-4 py-2">Title</th>
                        <th class="border px-4 py-2">Employee</th>
                        <th class="border px-4 py-2">Due Date</th>
                        <th class="border px-4 py-2">Status</th>
                        <th class="border px-4 py-2">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tasks as $task)
                        <tr class="text-center">
                            <td class="border px-4 py-2">{{ $task->title }}</td>
                            <td class="border px-4 py-2">{{ $task->user->name }}</td>
                            <td class="border px-4 py-2">{{ $task->due_date }}</td>
                            <td class="border px-4 py-2">{{ $task->status }}</td>
                            <td class="border px-4 py-2">
                                <a href="{{ route('tasks.edit', $task->id) }}"
                                   class="px-2 py-1 bg-yellow-500 text-black rounded hover:bg-yellow-600">
                                    Edit
                                </a>
                                <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="px-2 py-1 bg-red-500 text-black rounded hover:bg-red-600"
                                            onclick="return confirm('Are you sure you want to delete this task?')">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</x-app-layout>