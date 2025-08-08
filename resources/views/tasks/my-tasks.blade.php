<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('My Tasks') }}
        </h2>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8">
        @if(session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded shadow">
                {{ session('success') }}
            </div>
        @endif

        @if($tasks->isEmpty())
            <p class="text-center text-gray-500">No tasks assigned.</p>
        @else
            <table class="min-w-full border border-gray-300 rounded-lg overflow-hidden">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="border px-4 py-2">Title</th>
                        <th class="border px-4 py-2">Description</th>
                        <th class="border px-4 py-2">Due Date</th>
                        <th class="border px-4 py-2">Status</th>
                        <th class="border px-4 py-2">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tasks as $task)
                        <tr class="text-center">
                            <td class="border px-4 py-2">{{ $task->title }}</td>
                            <td class="border px-4 py-2">{{ $task->description ?? 'N/A' }}</td>
                            <td class="border px-4 py-2">{{ $task->due_date }}</td>
                            <td class="border px-4 py-2">{{ $task->status }}</td>
                            <td class="border px-4 py-2">
                                @if($task->status == 'Pending')
                                    <form action="{{ route('tasks.mark-completed', $task->id) }}" method="POST">
                                        @csrf
                                        <button type="submit"
                                                class="px-2 py-1 bg-green-500 text-black rounded hover:bg-green-600">
                                            Mark as Completed
                                        </button>
                                    </form>
                                @else
                                    <span class="text-gray-500">Completed</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</x-app-layout>