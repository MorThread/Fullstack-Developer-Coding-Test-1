<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Profile Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-4">
                        <h3 class="text-lg font-semibold">User:</h3>
                        <p>{{ $profile->user->name }}</p>
                    </div>
                    <div class="mb-4">
                        <h3 class="text-lg font-semibold">Phone Number:</h3>
                        <p>{{ $profile->phone_number }}</p>
                    </div>
                    <div class="mb-4">
                        <h3 class="text-lg font-semibold">Address:</h3>
                        <p>{{ $profile->address }}</p>
                    </div>
                    <div class="mb-4">
                        <h3 class="text-lg font-semibold">Bio:</h3>
                        <p>{{ $profile->bio }}</p>
                    </div>
                    <a href="{{ route('profiles.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                        Back to Profiles
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>