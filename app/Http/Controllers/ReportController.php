<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Member;
use App\Models\GymClass;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        // Total Members
        $totalMembers = Member::count();

        // Total Income & Expenses
        $totalIncome = Payment::where('status', 'completed')->sum('amount');
        $totalExpenses = 0; // Replace with Expense model if you have one

        // Monthly data for charts
        $months = collect(range(1, 12))->map(function($m) {
            return Carbon::create()->month($m)->format('M');
        });

        // Income per month
        $incomeData = collect(range(1, 12))->map(function($m) {
            return Payment::whereMonth('created_at', $m)
                          ->where('status', 'completed')
                          ->sum('amount');
        });

        // Expenses per month (if you have Expense model)
        $expensesData = collect(range(1, 12))->map(function($m) {
            return 0; // Replace with actual expense data
        });

        // New members per month
        $membersData = collect(range(1, 12))->map(function($m) {
            return Member::whereMonth('created_at', $m)->count();
        });

        // Recent payments
        $recentPayments = Payment::with('member')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('reports.index', compact(
            'totalMembers',
            'totalIncome',
            'totalExpenses',
            'months',
            'incomeData',
            'expensesData',
            'membersData',
            'recentPayments'
        ));
    }
}
