@extends('layouts.app')

@section('content')
<div class="p-6">

    <!-- Page Header -->
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Reports</h1>
        <p class="text-gray-600">Overview of gym performance and financials</p>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <div class="bg-white shadow rounded p-4 hover:shadow-lg transition">
            <h2 class="text-gray-500 text-sm font-semibold">Total Members</h2>
            <p class="text-2xl font-bold text-gray-800">{{ $totalMembers ?? 0 }}</p>
        </div>
        <div class="bg-white shadow rounded p-4 hover:shadow-lg transition">
            <h2 class="text-gray-500 text-sm font-semibold">Total Income</h2>
            <p class="text-2xl font-bold text-green-600">${{ $totalIncome ?? 0 }}</p>
        </div>
        <div class="bg-white shadow rounded p-4 hover:shadow-lg transition">
            <h2 class="text-gray-500 text-sm font-semibold">Total Expenses</h2>
            <p class="text-2xl font-bold text-red-600">${{ $totalExpenses ?? 0 }}</p>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <!-- Income & Expenses Chart -->
        <div class="bg-white shadow rounded p-6">
            <h2 class="text-gray-800 font-bold mb-4">Monthly Income & Expenses</h2>
            <canvas id="incomeExpensesChart" class="w-full h-64"></canvas>
        </div>

        <!-- New Members Chart -->
        <div class="bg-white shadow rounded p-6">
            <h2 class="text-gray-800 font-bold mb-4">New Members Per Month</h2>
            <canvas id="membersChart" class="w-full h-64"></canvas>
        </div>
    </div>

    <!-- Recent Payments Table -->
    <div class="bg-white shadow rounded p-6">
        <h2 class="text-gray-800 font-bold mb-4">Recent Payments</h2>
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
                                <span class="px-2 py-1 rounded text-white 
                                    {{ $payment->status == 'completed' ? 'bg-green-500' : 'bg-yellow-500' }}">
                                    {{ ucfirst($payment->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-4 text-center text-gray-500 italic">
                                No recent payments found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- Chart.js Scripts -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Income & Expenses Chart
    const ctx1 = document.getElementById('incomeExpensesChart').getContext('2d');
    new Chart(ctx1, {
        type: 'line',
        data: {
            labels: @json($months ?? []),
            datasets: [
                {
                    label: 'Income',
                    data: @json($incomeData ?? []),
                    borderColor: 'rgba(34,197,94,1)',
                    backgroundColor: 'rgba(34,197,94,0.2)',
                    fill: true
                },
                {
                    label: 'Expenses',
                    data: @json($expensesData ?? []),
                    borderColor: 'rgba(239,68,68,1)',
                    backgroundColor: 'rgba(239,68,68,0.2)',
                    fill: true
                }
            ]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'top' } },
            scales: { y: { beginAtZero: true } }
        }
    });

    // New Members Chart
    const ctx2 = document.getElementById('membersChart').getContext('2d');
    new Chart(ctx2, {
        type: 'bar',
        data: {
            labels: @json($months ?? []),
            datasets: [{
                label: 'New Members',
                data: @json($membersData ?? []),
                backgroundColor: 'rgba(59,130,246,0.7)',
                borderColor: 'rgba(59,130,246,1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true } }
        }
    });
</script>
@endsection
