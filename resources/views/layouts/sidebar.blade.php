<!-- resources/views/layouts/sidebar.blade.php -->
@extends('layouts.app')
<aside style="width: 250px; height: 100vh; background: linear-gradient(180deg, #111827, #1f2937); color: #ffffff; position: fixed; top: 0; left: 0; padding: 20px; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; box-shadow: 2px 0 8px rgba(0,0,0,0.3);">
@vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Logo -->
    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 30px;">
        <img src="{{ asset('images/logo.png') }}" alt="GymMate Logo" style="height: 45px; width: 45px; border-radius: 50%; background: white; padding: 5px;">
        <span style="font-size: 22px; font-weight: bold; color: #22c55e; letter-spacing: 1px;">GymMate</span>
    </div>

    <!-- Navigation -->
    <nav>
        <ul style="list-style: none; padding: 0; margin: 0;">

            <li style="margin-bottom: 12px;">
                <a href="{{ url('/dashboard') }}" style="display: flex; align-items: center; gap: 10px; padding: 10px; color: #d1d5db; text-decoration: none; border-radius: 6px;" onmouseover="this.style.background='#22c55e';this.style.color='#ffffff'" onmouseout="this.style.background='transparent';this.style.color='#d1d5db'">
                    <i class="fas fa-home"></i> Dashboard
                </a>
            </li>

            <li style="margin-bottom: 12px;">
                <a href="{{ url('/members') }}" style="display: flex; align-items: center; gap: 10px; padding: 10px; color: #d1d5db; text-decoration: none; border-radius: 6px;" onmouseover="this.style.background='#22c55e';this.style.color='#ffffff'" onmouseout="this.style.background='transparent';this.style.color='#d1d5db'">
                    <i class="fas fa-users"></i> Members
                </a>
            </li>

            <li style="margin-bottom: 12px;">
                <a href="{{ route('members.index') }}" style="display: flex; align-items: center; gap: 10px; padding: 10px; color: #d1d5db; text-decoration: none; border-radius: 6px;" onmouseover="this.style.background='#22c55e';this.style.color='#ffffff'" onmouseout="this.style.background='transparent';this.style.color='#d1d5db'">
                    <i class="fas fa-dumbbell"></i> Trainers
                </a>
            </li>

            <li style="margin-bottom: 12px;">
                <a href="{{ url('/subscriptions') }}" style="display: flex; align-items: center; gap: 10px; padding: 10px; color: #d1d5db; text-decoration: none; border-radius: 6px;" onmouseover="this.style.background='#22c55e';this.style.color='#ffffff'" onmouseout="this.style.background='transparent';this.style.color='#d1d5db'">
                    <i class="fas fa-credit-card"></i> Subscriptions
                </a>
            </li>

            <li style="margin-bottom: 12px;">
                <a href="{{ route('attendances.index')}} " style="display: flex; align-items: center; gap: 10px; padding: 10px; color: #d1d5db; text-decoration: none; border-radius: 6px;" onmouseover="this.style.background='#22c55e';this.style.color='#ffffff'" onmouseout="this.style.background='transparent';this.style.color='#d1d5db'">
                    <i class="fas fa-clipboard-check"></i> Attendance
                </a>
            </li>

            <li style="margin-bottom: 12px;">
                <a href="{{ url('/reports') }}" style="display: flex; align-items: center; gap: 10px; padding: 10px; color: #d1d5db; text-decoration: none; border-radius: 6px;" onmouseover="this.style.background='#22c55e';this.style.color='#ffffff'" onmouseout="this.style.background='transparent';this.style.color='#d1d5db'">
                    <i class="fas fa-chart-line"></i> Reports
                </a>
            </li>

            <li style="margin-bottom: 12px;">
                <a href="{{ url('/settings') }}" style="display: flex; align-items: center; gap: 10px; padding: 10px; color: #d1d5db; text-decoration: none; border-radius: 6px;" onmouseover="this.style.background='#22c55e';this.style.color='#ffffff'" onmouseout="this.style.background='transparent';this.style.color='#d1d5db'">
                    <i class="fas fa-cog"></i> Settings
                </a>
            </li>

        </ul>
    </nav>
</aside>
