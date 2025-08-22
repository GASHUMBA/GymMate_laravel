<header style="background:#1f2937; color:white; padding:15px 20px; display:flex; justify-content:space-between; align-items:center;">
    <div class="logo" style="font-size:20px; font-weight:bold;">
        <a href="{{ url('/') }}" style="color:black; text-decoration:none;">GymMate</a>
    </div>
@vite(['resources/css/app.css', 'resources/js/app.js'])

    <nav style="display:flex; gap:20px;">
        <a href="{{ route('dashboard') }}" style="color:white; text-decoration:none;">Dashboard</a>
        <a href="{{ route('members.index') }}" style="color:white; text-decoration:none;">Members</a>
        <a href="{{ route('profile.edit') }}" style="color:white; text-decoration:none;">Profile</a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" style="background:none; border:none; color:white; cursor:pointer;">Logout</button>
        </form>
    </nav>
</header>
