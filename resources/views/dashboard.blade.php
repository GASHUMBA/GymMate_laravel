@extends('layouts.app')
@include('layouts.sidebar')
@section('content')
<div class="flex min-h-screen bg-gray-100">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    {{-- Custom Styles --}}
    
    <style>
        main {
            margin-left: 55px; /* Width of the sidebar */
        }
        table th, table td {
            border-bottom: 1px solid #e5e7eb; /* Tailwind's gray-200 */
        }
        table th {
            background-color: #f9fafb; /* Tailwind's gray-50 */
        }
        table tr:hover {
            background-color: #f3f4f6; /* Tailwind's gray-100 */
        }
        div::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        div::-webkit-scrollbar-thumb {
            background-color: rgba(107, 114, 128, 0.5); /* Tailwind's gray-500 with opacity */
            border-radius: 4px;
        }
        div::-webkit-scrollbar-thumb:hover {
            background-color: rgba(107, 114, 128, 0.7); /* Darker on hover */
        }
        div::-webkit-scrollbar-track {
            background-color: #f9fafb; /* Tailwind's gray-50 */
        }
        div::-webkit-scrollbar-track:hover {
            background-color: #f3f4f6; /* Tailwind's gray-100 */
        }
footer {
    text-align: center;
    font-size: 14px;
    color: #9ca3af; /* Tailwind's gray-400 */
    padding: 20px 0;
    background: linear-gradient(135deg, #111827, #1f2937);
    margin-top: 40px;
}
footer a {
    color: #d1d5db; /* Tailwind's gray-300 */
    text-decoration: none;
    margin: 0 10px;
}
footer a:hover {
    color: #22c55e; /* Tailwind's green-500 */
}               
    
    </style>

    {{-- Main content --}}
    <main class="flex-1 p-6 bg-gray-50" style :margin-left 250px;>
        
        {{-- Header --}}
        <header class="mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Dashboard</h1>
            <p class="text-gray-600">Welcome back, {{ auth()->user()->name }}!</p>
        </header>

        {{-- Dashboard Cards --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
            <div class="bg-white shadow-lg rounded-2xl p-6 border border-gray-100 hover:shadow-xl transition">
                <h2 class="text-sm font-medium text-gray-500">Members</h2>
                <p class="text-3xl font-extrabold text-gray-800 mt-2">{{ $membersCount ?? 0 }}</p>
            </div>
            <div class="bg-white shadow-lg rounded-2xl p-6 border border-gray-100 hover:shadow-xl transition">
                <h2 class="text-sm font-medium text-gray-500">Income</h2>
                <p class="text-3xl font-extrabold text-green-600 mt-2">${{ $totalIncome ?? 0 }}</p>
            </div>
            <div class="bg-white shadow-lg rounded-2xl p-6 border border-gray-100 hover:shadow-xl transition">
                <h2 class="text-sm font-medium text-gray-500">Expenses</h2>
                <p class="text-3xl font-extrabold text-red-600 mt-2">${{ $totalExpenses ?? 0 }}</p>
            </div>
            <div class="bg-white shadow-lg rounded-2xl p-6 border border-gray-100 hover:shadow-xl transition">
                <h2 class="text-sm font-medium text-gray-500">Classes</h2>
                <p class="text-3xl font-extrabold text-gray-800 mt-2">{{ $classesCount ?? 0 }}</p>
            </div>
        </div>

        {{-- Charts --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
            <div class="bg-white shadow-lg rounded-2xl p-6 border border-gray-100">
                <h2 class="text-lg font-bold text-gray-800 mb-4">Monthly Income & Expenses</h2>
                <canvas id="incomeExpensesChart" class="w-full h-64"></canvas>
            </div>
            <div class="bg-white shadow-lg rounded-2xl p-6 border border-gray-100">
                <h2 class="text-lg font-bold text-gray-800 mb-4">New Members</h2>
                <canvas id="membersChart" class="w-full h-64"></canvas>
            </div>
        </div>

        {{-- Recent Members Table --}}
        <div class="bg-white shadow-lg rounded-2xl p-6 border border-gray-100 mb-6">
            <h2 class="text-lg font-bold text-gray-800 mb-4">Recent Members</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full table-auto border-collapse">
                    <thead class="bg-gray-100 text-gray-700 font-semibold">
                        <tr>
                            <th class="p-3 text-left">Name</th>
                            <th class="p-3 text-left">Email</th>
                            <th class="p-3 text-left">Joined</th>
                            <th class="p-3 text-left">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentMembers ?? [] as $member)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="p-3">{{ $member->first_name }} {{ $member->last_name }}</td>
                            <td class="p-3">{{ $member->email }}</td>
                            <td class="p-3">{{ $member->created_at->format('d M Y') }}</td>
                            <td class="p-3">
                                <span class="px-2 py-1 rounded text-white {{ $member->status == 'active' ? 'bg-green-500' : 'bg-red-500' }}">
                                    {{ ucfirst($member->status) }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="p-16 text-center text-gray-500 italic">No recent members found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Recent Payments Table --}}
        <div class="bg-white shadow-lg rounded-2xl p-6 border border-gray-100 mb-6">
            <h2 class="text-lg font-bold text-gray-800 mb-4">Recent Payments</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full table-auto border-collapse">
                    <thead class="bg-gray-100 text-gray-700 font-semibold">
                        <tr>
                            <th class="p-3 text-left">Member</th>
                            <th class="p-3 text-left">Amount</th>
                            <th class="p-3 text-left">Date</th>
                            <th class="p-3 text-left">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentPayments ?? [] as $payment)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="p-3">{{ $payment->member->first_name }} {{ $payment->member->last_name }}</td>
                            <td class="p-3">${{ number_format($payment->amount, 2) }}</td>
                            <td class="p-3">{{ $payment->created_at->format('d M Y') }}</td>
                            <td class="p-3">
                                <span class="px-2 py-1 rounded text-white {{ $payment->status == 'completed' ? 'bg-green-500' : 'bg-yellow-500' }}">
                                    {{ ucfirst($payment->status) }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="p-4 text-center text-gray-500 italic">No recent payments found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
       

{{-- Chart.js Scripts --}}
<script>
    const ctx1 = document.getElementById('incomeExpensesChart').getContext('2d');
    new Chart(ctx1, {
        type: 'line',
        data: {
            labels: @json($months ?? []),
            datasets: [
                { label: 'Income', data: @json($incomeData ?? []), borderColor: 'rgba(34,197,94,1)', backgroundColor: 'rgba(34,197,94,0.2)', fill: true },
                { label: 'Expenses', data: @json($expensesData ?? []), borderColor: 'rgba(239,68,68,1)', backgroundColor: 'rgba(239,68,68,0.2)', fill: true }
            ]
        },
        options: { responsive: true, plugins: { legend: { position: 'top' } }, scales: { y: { beginAtZero: true } } }
    });

    const ctx2 = document.getElementById('membersChart').getContext('2d');
    new Chart(ctx2, {
        type: 'bar',
        data: { labels: @json($months ?? []), datasets: [{ label: 'New Members', data: @json($membersData ?? []), backgroundColor: 'rgba(59,130,246,0.7)', borderColor: 'rgba(59,130,246,1)', borderWidth: 1 }] },
        options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
    });
</script>
@endsection
 </div>

    </main>
</div>
