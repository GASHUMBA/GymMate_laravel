@extends('layouts.app')

@section('content')
<main class="main-content flex-1 p-6 bg-gray-50">

    <div class="p-6">
        @include('layouts.navigation')

        {{-- Page Title --}}

        {{-- Page Header --}}
        <div class="mb-6 flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Attendances</h1>
                <p class="text-gray-600">Record of member check-ins</p>
            </div>
            <a href="{{ route('attendances.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-500 transition">
                + Add Attendance
            </a>
        </div>

        {{-- Attendances Table --}}
        <div class="bg-white shadow-lg rounded-2xl p-6 border border-gray-100 overflow-x-auto">
            <table class="min-w-full table-auto">
                <thead class="bg-gray-100 text-gray-700 font-semibold">
                    <tr>
                        <th class="p-3 text-left">Member</th>
                        <th class="p-3 text-left">Date</th>
                        <th class="p-3 text-left">Check-in Time</th>
                        <th class="p-3 text-left">Check-out Time</th>
                        <th class="p-3 text-left">Status</th>
                        <th class="p-3 text-left">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($attendances as $attendance)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="p-3">{{ $attendance->member->first_name }} {{ $attendance->member->last_name }}</td>
                        <td class="p-3">{{ $attendance->date->format('d M Y') }}</td>
                        <td class="p-3">{{ $attendance->check_in ?? '-' }}</td>
                        <td class="p-3">{{ $attendance->check_out ?? '-' }}</td>
                        <td class="p-3">
                            <span class="px-2 py-1 rounded text-white {{ $attendance->status == 'present' ? 'bg-green-500' : 'bg-red-500' }}">
                                {{ ucfirst($attendance->status) }}
                            </span>
                        </td>
                        <td class="p-3 space-x-2">
                            <a href="{{ route('attendances.edit', $attendance->id) }}" class="px-2 py-1 bg-yellow-500 text-white rounded hover:bg-yellow-400 transition">Edit</a>
                            <form action="{{ route('attendances.destroy', $attendance->id) }}" method="POST" class="inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-2 py-1 bg-red-500 text-white rounded hover:bg-red-400 transition">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="p-4 text-center text-gray-500 italic">
                            No attendances recorded.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            {{-- Pagination --}}
            <div class="mt-4">
                {{ $attendances->links('pagination::tailwind') }}
            </div>
        </div>
    </div>

</main>
@endsection
