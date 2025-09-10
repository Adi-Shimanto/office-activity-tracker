<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ isset($user->id) && $user->role === 'employee' ? __('Edit Employee Profile') : __('Profile') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    @if (session('status'))
                        <div class="mb-4 p-3 bg-green-100 text-green-800 rounded shadow">
                            {{ session('status') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="mb-4 p-3 bg-red-100 text-red-800 rounded shadow">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="post" action="{{ isset($user->id) && $user->role === 'employee' ? route('admin.employees.update', $user->id) : route('profile.update') }}" enctype="multipart/form-data">
                        @csrf
                        @method(isset($user->id) && $user->role === 'employee' ? 'put' : 'patch')

                        <div class="mb-4">
                            <label for="employee_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Employee ID</label>
                            <input id="employee_id" name="employee_id" type="text" class="mt-1 block w-full border-gray-300 dark:border-gray-700 rounded-md shadow-sm" value="{{ old('employee_id', $user->employee_id) }}" readonly>
                            @if ($errors->has('employee_id'))
                                <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $errors->first('employee_id') }}</p>
                            @endif
                        </div>

                        <div class="mb-4">
                            <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Name</label>
                            <input id="name" name="name" type="text" class="mt-1 block w-full border-gray-300 dark:border-gray-700 rounded-md shadow-sm" value="{{ old('name', $user->name) }}" required autofocus>
                            @if ($errors->has('name'))
                                <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $errors->first('name') }}</p>
                            @endif
                        </div>

                        <div class="mb-4">
                            <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Email</label>
                            <input id="email" name="email" type="email" class="mt-1 block w-full border-gray-300 dark:border-gray-700 rounded-md shadow-sm" value="{{ old('email', $user->email) }}" required>
                            @if ($errors->has('email'))
                                <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $errors->first('email') }}</p>
                            @endif
                        </div>

                        <div class="mb-4">
                            <label for="phone" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Phone</label>
                            <input id="phone" name="phone" type="text" class="mt-1 block w-full border-gray-300 dark:border-gray-700 rounded-md shadow-sm" value="{{ old('phone', $user->phone) }}" placeholder="Enter phone number">
                            @if ($errors->has('phone'))
                                <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $errors->first('phone') }}</p>
                            @endif
                        </div>

                        <div class="mb-4">
                            <label for="position" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Position</label>
                            <input id="position" name="position" type="text" class="mt-1 block w-full border-gray-300 dark:border-gray-700 rounded-md shadow-sm" value="{{ old('position', $user->position) }}" placeholder="Enter position">
                            @if ($errors->has('position'))
                                <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $errors->first('position') }}</p>
                            @endif
                        </div>

                        <div class="mb-4">
                            <label for="house_address" class="block text-sm font-medium text-gray-700 dark:text-gray-300">House Address</label>
                            <textarea id="house_address" name="house_address" class="mt-1 block w-full border-gray-300 dark:border-gray-700 rounded-md shadow-sm" placeholder="Enter house address">{{ old('house_address', $user->house_address) }}</textarea>
                            @if ($errors->has('house_address'))
                                <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $errors->first('house_address') }}</p>
                            @endif
                        </div>

                        <div class="mb-4">
                            <label for="profile_photo" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Profile Photo</label>
                            <input id="profile_photo" name="profile_photo" type="file" class="mt-1 block w-full border-gray-300 dark:border-gray-700 rounded-md shadow-sm">
                            @if ($errors->has('profile_photo'))
                                <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $errors->first('profile_photo') }}</p>
                            @endif
                            @if ($user->profile_photo_path)
                                <div class="mt-2">
                                    <img src="{{ asset('storage/' . $user->profile_photo_path) }}" alt="Current Profile Photo" class="w-20 h-20 rounded-full">
                                </div>
                            @endif
                        </div>

                        <div class="mt-6">
                            <button type="submit" class="px-5 py-2 bg-blue-600 text-black font-semibold rounded hover:bg-blue-700">
                                {{ isset($user->id) && $user->role === 'employee' ? 'Update Employee' : 'Save' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>