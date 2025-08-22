@extends('layouts.app')

@section('content')
@vite(['resources/css/app.css', 'resources/js/app.js'])

<div class="p-6">

    <!-- Page Header -->
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Gym Classes</h1>
        <a href="{{ route('classes.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-500 transition">Add New Class</a>
    </div>

    <!-- Search / Filter -->
    <div class="mb-4 flex justify-between items-center">
        <form action="{{ route('classes.index') }}" method="GET" class="flex items-center space-x-2">
            <input type="text" name="search" placeholder="Search classes..." value="{{ request('search') }}"
                class="border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring focus:border-blue-400">
            <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded hover:bg-gray-700 transition">Search</button>
        </form>
    </div>

    <!-- Classes Table -->
    <div class="overflow-x-auto bg-white shadow rounded">
        <table class="min-w-full table-auto">
            <thead class="bg-gray-100 text-gray-700 font-semibold">
                <tr>
                    <th class="p-3 text-left">Class Name</th>
                    <th class="p-3 text-left">Trainer</th>
                    <th class="p-3 text-left">Schedule</th>
                    <th class="p-3 text-left">Capacity</th>
                    <th class="p-3 text-left">Status</th>
                    <th class="p-3 text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($classes as $class)
                <tr class="border-b hover:bg-gray-50">
                    <td class="p-3">{{ $class->name }}</td>
                    <td class="p-3">{{ $class->trainer->name ?? 'N/A' }}</td>
                    <td class="p-3">{{ $class->schedule }}</td>
                    <td class="p-3">{{ $class->capacity }}</td>
                    <td class="p-3">
                        <span class="px-2 py-1 rounded text-white {{ $class->status == 'active' ? 'bg-green-500' : 'bg-red-500' }}">
                            {{ ucfirst($class->status) }}
                        </span>
                    </td>
                    <td class="p-3 flex justify-center space-x-2">
                        <a href="{{ route('classes.edit', $class->id) }}" class="text-blue-600 hover:underline">Edit</a>
                        <form action="{{ route('classes.destroy', $class->id) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="p-4 text-center text-gray-500">No classes found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $classes->links() }}
    </div>

</div>
@endsection
