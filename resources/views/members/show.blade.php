@extends('layouts.app')
@vite(['resources/css/app.css', 'resources/js/app.js'])

@section('content')
    <h2 style="font-size:24px; font-weight:bold; margin-bottom:20px;">
        Member Profile: {{ $member->first_name }} {{ $member->last_name }}
    </h2>

    <!-- Profile Card -->
    <div style="background:#1f2937; color:white; padding:20px; border-radius:10px; max-width:700px;">
        <h3 style="font-size:20px; font-weight:bold; margin-bottom:15px; color:#22c55e;">Personal Information</h3>
        <p><strong>Name:</strong> {{ $member->first_name }} {{ $member->last_name }}</p>
        <p><strong>Email:</strong> {{ $member->email }}</p>
        <p><strong>Phone:</strong> {{ $member->phone ?? '-' }}</p>
        <p><strong>Date of Birth:</strong> {{ $member->dob ?? '-' }}</p>
        <p><strong>Gender:</strong> {{ $member->gender ?? '-' }}</p>
        <p><strong>Join Date:</strong> {{ $member->join_date }}</p>
    </div>

    <!-- Membership Info -->
    <div style="background:#111827; color:white; padding:20px; border-radius:10px; margin-top:20px; max-width:700px;">
        <h3 style="font-size:20px; font-weight:bold; margin-bottom:15px; color:#22c55e;">Membership Details</h3>
        <p><strong>Type:</strong> {{ ucfirst($member->membership_type) }}</p>
        <p><strong>Expiry Date:</strong> {{ $member->expiry_date ?? '-' }}</p>
        <p><strong>Amount Paid:</strong> ${{ number_format($member->amount_paid, 2) }}</p>
    </div>

    <!-- Actions -->
    <div style="margin-top:20px;">
        <a href="{{ route('members.edit', $member) }}"
           style="padding:10px 15px; background:#22c55e; color:white; border-radius:5px; text-decoration:none; margin-right:10px;">
           Edit
        </a>

        <form action="{{ route('members.destroy', $member) }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit"
                    onclick="return confirm('Are you sure you want to delete this member?')"
                    style="padding:10px 15px; background:#ef4444; color:white; border:none; border-radius:5px; cursor:pointer;">
                Delete
            </button>
        </form>
    </div>
@endsection
