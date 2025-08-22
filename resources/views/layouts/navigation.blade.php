<nav class="bg-white shadow-md w-full px-6 py-4 flex justify-between items-center">
    {{-- Logo / Brand --}}
    <div class="flex items-center space-x-2">
        <a href="{{ route('dashboard') }}" class="text-2xl font-bold text-gray-800 hover:text-gray-600">
            GymMate
        </a>
    </div>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
    {{-- Navigation Links --}}
    <div class="hidden md:flex items-center space-x-6">
        <a href="{{ route('dashboard') }}" class="text-gray-700 hover:text-gray-900 font-medium">Dashboard</a>
        <a href="{{ route('members.index') }}" class="text-gray-700 hover:text-gray-900 font-medium">Members</a>
        <a href="{{ route('attendances.index') }}" class="text-gray-700 hover:text-gray-900 font-medium">Attendances</a>
        <a href="{{ route('payments.index') }}" class="text-gray-700 hover:text-gray-900 font-medium">Payments</a>
    </div>

    {{-- User Info Dropdown --}}
    <div class="relative">
        <button class="flex items-center space-x-2 focus:outline-none">
            <span class="text-gray-800 font-medium">{{ auth()->user()->name }}</span>
            <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
            </svg>
        </button>

        {{-- Dropdown Menu --}}
        <div class="absolute right-0 mt-2 w-48 bg-white shadow-lg rounded-md hidden group-hover:block">
            <a href="{{ route('profile.show') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Profile</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100">
                    Logout
                </button>
            </form>
        </div>
    </div>
</nav>
