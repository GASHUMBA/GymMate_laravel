@extends('layouts.app')
@vite(['resources/css/app.css', 'resources/js/app.js'])

@section('content')
    <h2 style="font-size:22px; font-weight:bold; margin-bottom:20px;">Edit Member</h2>

    <form action="{{ route('members.update', $member) }}" method="POST" style="max-width:600px;">
        @csrf
        @method('PUT')

        <label>First Name</label>
        <input type="text" name="first_name" value="{{ old('first_name', $member->first_name) }}"
               style="width:100%; padding:8px; margin-bottom:10px; border:1px solid #ccc; border-radius:5px;" required>

        <label>Last Name</label>
        <input type="text" name="last_name" value="{{ old('last_name', $member->last_name) }}"
               style="width:100%; padding:8px; margin-bottom:10px; border:1px solid #ccc; border-radius:5px;" required>

        <label>Email</label>
        <input type="email" name="email" value="{{ old('email', $member->email) }}"
               style="width:100%; padding:8px; margin-bottom:10px; border:1px solid #ccc; border-radius:5px;" required>

        <label>Phone</label>
        <input type="text" name="phone" value="{{ old('phone', $member->phone) }}"
               style="width:100%; padding:8px; margin-bottom:10px; border:1px solid #ccc; border-radius:5px;">

        <label>Membership Type</label>
        <select name="membership_type"
                style="width:100%; padding:8px; margin-bottom:10px; border:1px solid #ccc; border-radius:5px;">
            <option value="monthly" {{ $member->membership_type == 'monthly' ? 'selected' : '' }}>Monthly</option>
            <option value="yearly" {{ $member->membership_type == 'yearly' ? 'selected' : '' }}>Yearly</option>
        </select>

        <label>Expiry Date</label>
        <input type="date" name="expiry_date" value="{{ old('expiry_date', $member->expiry_date) }}"
               style="width:100%; padding:8px; margin-bottom:10px; border:1px solid #ccc; border-radius:5px;">

        <label>Amount Paid</label>
        <input type="number" step="0.01" name="amount_paid" value="{{ old('amount_paid', $member->amount_paid) }}"
               style="width:100%; padding:8px; margin-bottom:10px; border:1px solid #ccc; border-radius:5px;">

        <button type="submit" style="padding:10px 15px; background:#22c55e; color:white; border:none; border-radius:5px; cursor:pointer;">
            Update
        </button>
    </form>
@endsection
