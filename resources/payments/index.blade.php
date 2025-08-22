@extends('layouts.app')

@section('content')
<div class="p-6">

    <!-- Page Header -->
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Payments</h1>
        <a href="{{ route('payments.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-500 transition">Add Payment</a>
    </div>

    <!-- Search / Filter -->
    <div class="mb-4 flex justify-between items-center">
        <form action="{{ route('payments.index') }}" method="GET" class="flex items-center space-x-2">
            <input type="text" name="search" placeholder="Search by member or amount..." value="{{ request('search') }}"
                class="border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring focus:border-blue-400">
            <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded hover:bg-gray-700 transition">Search</button>
        </form>
    </div>

    <!-- Payments Table -->
    <div class="overflow-x-auto bg-white shadow rounded">
        <table class="min-w-full table-auto">
            <thead class="bg-gray-100 text-gray-700 font-semibold">
                <tr>
                    <th class="p-3 text-left">Member Name</th>
                    <th class="p-3 text-left">Amount</th>
                    <th class="p-3 text-left">Payment Method</th>
                    <th class="p-3 text-left">Date</th>
                    <th class="p-3 text-left">Status</th>
                    <th class="p-3 text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payments as $payment)
                <tr class="border-b hover:bg-gray-50">
                    <td class="p-3">{{ $payment->member->first_name }} {{ $payment->member->last_name }}</td>
                    <td class="p-3">${{ number_format($payment->amount, 2) }}</td>
                    <td class="p-3">{{ ucfirst($payment->method) }}</td>
                    <td class="p-3">{{ $payment->created_at->format('d M Y') }}</td>
                    <td class="p-3">
                        <span class="px-2 py-1 rounded text-white {{ $payment->status == 'completed' ? 'bg-green-500' : 'bg-yellow-500' }}">
                            {{ ucfirst($payment->status) }}
                        </span>
                    </td>
                    <td class="p-3 flex justify-center space-x-2">
                        <a href="{{ route('payments.edit', $payment->id) }}" class="text-blue-600 hover:underline">Edit</a>
                        <form action="{{ route('payments.destroy', $payment->id) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="p-4 text-center text-gray-500">No payments found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $payments->links() }}
    </div>

</div>
@endsection
