<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Member;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    // List all payments
    public function index()
    {
        $payments = Payment::with('member')->orderBy('created_at', 'desc')->paginate(10);
        return view('payments.index', compact('payments'));
    }

    // Show form to create payment
    public function create()
    {
        $members = Member::all();
        return view('payments.create', compact('members'));
    }

    // Store new payment
    public function store(Request $request)
    {
        $request->validate([
            'member_id' => 'required|exists:members,id',
            'amount' => 'required|numeric|min:0',
            'method' => 'required|in:cash,card,mobile',
            'status' => 'required|in:completed,pending',
        ]);

        Payment::create($request->all());

        return redirect()->route('payments.index')->with('success', 'Payment added successfully.');
    }

    // Show form to edit payment
    public function edit(Payment $payment)
    {
        $members = Member::all();
        return view('payments.edit', compact('payment', 'members'));
    }

    // Update payment
    public function update(Request $request, Payment $payment)
    {
        $request->validate([
            'member_id' => 'required|exists:members,id',
            'amount' => 'required|numeric|min:0',
            'method' => 'required|in:cash,card,mobile',
            'status' => 'required|in:completed,pending',
        ]);

        $payment->update($request->all());

        return redirect()->route('payments.index')->with('success', 'Payment updated successfully.');
    }

    // Delete payment
    public function destroy(Payment $payment)
    {
        $payment->delete();
        return redirect()->route('payments.index')->with('success', 'Payment deleted successfully.');
    }
}
