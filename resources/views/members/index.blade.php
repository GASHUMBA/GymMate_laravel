@extends('layouts.app')

@section('content')
<div class="p-6">
  @vite(['resources/css/app.css', 'resources/js/app.js'])

        {{-- Header --}}
        @include('layouts.navigation')
    {{-- Page Header --}}
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Members</h1>
            <p class="text-gray-600">All registered gym members</p>
        </div>
        <a href="{{ route('members.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-500 transition">
            + Add Member
        </a>
    </div>

    {{-- Members Table --}}
    <div class="bg-white shadow-lg rounded-2xl p-6 border border-gray-100 overflow-x-auto">
        <table class="min-w-full table-auto border-collapse">
            <thead class="bg-gray-100 text-gray-700 font-semibold">
                <tr>
                    <th class="p-3 text-left">Name</th>
                    <th class="p-3 text-left">Email</th>
                    <th class="p-3 text-left">Phone</th>
                    <th class="p-3 text-left">Status</th>
                    <th class="p-3 text-left">Joined</th>
                    <th class="p-3 text-left">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($members as $member)
                <tr class="border-b hover:bg-gray-50">
                    <td class="p-3">{{ $member->first_name }} {{ $member->last_name }}</td>
                    <td class="p-3">{{ $member->email }}</td>
                    <td class="p-3">{{ $member->phone }}</td>
                    <td class="p-3">
                        <span class="px-2 py-1 rounded text-white {{ $member->status == 'active' ? 'bg-green-500' : 'bg-red-500' }}">
                            {{ ucfirst($member->status) }}
                        </span>
                    </td>
                    <td class="p-3">{{ $member->created_at->format('d M Y') }}</td>
                    <td class="p-3 space-x-2">
                        <a href="{{ route('members.edit', $member->id) }}" class="px-2 py-1 bg-yellow-500 text-white rounded hover:bg-yellow-400 transition">Edit</a>
                        <form action="{{ route('members.destroy', $member->id) }}" method="POST" class="inline-block">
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
                        No members found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        {{-- Pagination --}}
        <div class="mt-4">
            {{ $members->links() }}
        </div>
    </div>
</div>
@endsection
<script>
    const loginTab = document.getElementById('loginTab');
    const registerTab = document.getElementById('registerTab');
    const loginForm = document.getElementById('loginForm');
    const registerForm = document.getElementById('registerForm');

    loginTab.addEventListener('click', () => {
        loginTab.classList.add('text-blue-600', 'border-b-2', 'border-blue-600');
        loginTab.classList.remove('text-gray-500');
        registerTab.classList.remove('text-blue-600', 'border-b-2', 'border-blue-600');
        registerTab.classList.add('text-gray-500');
        loginForm.classList.remove('hidden');
        registerForm.classList.add('hidden');
    });

    registerTab.addEventListener('click', () => {
        registerTab.classList.add('text-blue-600', 'border-b-2', 'border-blue-600');
        registerTab.classList.remove('text-gray-500');
        loginTab.classList.remove('text-blue-600', 'border-b-2', 'border-blue-600');
        loginTab.classList.add('text-gray-500');
        registerForm.classList.remove('hidden');
        loginForm.classList.add('hidden');
    });
</script>
        data: {
            labels: @json($incomeExpensesChart['labels']),
            datasets: [{
                label: 'Income',
                data: @json($incomeExpensesChart['income']),
                borderColor: 'rgba(34, 197, 94, 1)',
                backgroundColor: 'rgba(34, 197, 94, 0.2)',
                fill: true,
            }, {
                label: 'Expenses',
                data: @json($incomeExpensesChart['expenses']),
                borderColor: 'rgba(239, 68, 68, 1)',
                backgroundColor: 'rgba(239, 68, 68, 0.2)',
                fill: true,
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'top',
                },
            },
        }
    });                                 

</script>
</script>                   
<!-- Search / Filter -->    
<div class="mb-4 flex justify-between items-center">
    <form action="{{ route('members.index') }}" method="GET" class="flex items      -center space-x-2">
        <input type="text" name="search" placeholder="Search members..." value="{{ request('search') }}"
            class="border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring focus:border-blue-400">
        <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded hover:bg-gray-700 transition">Search</button>
    </form>     
    // Income & Expenses Chart