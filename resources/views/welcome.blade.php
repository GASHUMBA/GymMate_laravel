<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to GymMate a GYm management Software</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gray-100 flex items-center justify-center"
      style="background-image: url('{{ asset('images/gym_bg.png') }}'); background-size: cover; background-position: center;">
@vite(['resources/css/app.css', 'resources/js/app.js'])

    <div class="bg-white bg-opacity-90 shadow-xl rounded-2xl w-full max-w-md p-8">

        <!-- Logo -->
        <div class="text-center mb-6">
            <img src="{{ asset('images/logo.png') }}" alt="GymMate Logo" class="mx-auto h-20 w-20">
            <h1 class="text-2xl font-bold text-gray-800 mt-2">GymMate</h1>
        </div>

        <!-- Tabs for Login / Register -->
        <div class="flex justify-center mb-6 space-x-4">
            <button id="loginTab" class="text-blue-600 font-semibold border-b-2 border-blue-600 pb-1">Login</button>
            <button id="registerTab" class="text-gray-500 hover:text-blue-600 font-semibold pb-1">Register</button>
        </div>

        <!-- Login Form -->
        <div id="loginForm">
            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-gray-700">Email</label>
                    <input type="email" name="email" required class="w-full px-4 py-2 rounded border focus:outline-none focus:ring focus:border-blue-400">
                </div>
                <div>
                    <label class="block text-gray-700">Password</label>
                    <input type="password" name="password" required class="w-full px-4 py-2 rounded border focus:outline-none focus:ring focus:border-blue-400">
                </div>
                <div class="flex justify-between items-center">
                    <a href="{{ route('password.request') }}" class="text-sm text-blue-600 hover:underline">Forgot Password?</a>
                </div>
                <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-500 transition">Login</button>
            </form>
        </div>

        <!-- Register Form -->
        <div id="registerForm" class="hidden">
            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-gray-700">Full Name</label>
                    <input type="text" name="name" required class="w-full px-4 py-2 rounded border focus:outline-none focus:ring focus:border-blue-400">
                </div>
                <div>
                    <label class="block text-gray-700">Email</label>
                    <input type="email" name="email" required class="w-full px-4 py-2 rounded border focus:outline-none focus:ring focus:border-blue-400">
                </div>
                <div>
                    <label class="block text-gray-700">Password</label>
                    <input type="password" name="password" required class="w-full px-4 py-2 rounded border focus:outline-none focus:ring focus:border-blue-400">
                </div>
                <div>
                    <label class="block text-gray-700">Confirm Password</label>
                    <input type="password" name="password_confirmation" required class="w-full px-4 py-2 rounded border focus:outline-none focus:ring focus:border-blue-400">
                </div>
                <button type="submit" class="w-full bg-green-600 text-white py-2 rounded hover:bg-green-500 transition">Register</button>
            </form>
        </div>

    </div>

    <script>
        const loginTab = document.getElementById('loginTab');
        const registerTab = document.getElementById('registerTab');
        const loginForm = document.getElementById('loginForm');
        const registerForm = document.getElementById('registerForm');

        loginTab.addEventListener('click', () => {
            loginForm.classList.remove('hidden');
            registerForm.classList.add('hidden');
            loginTab.classList.add('text-blue-600', 'border-b-2', 'border-blue-600');
            loginTab.classList.remove('text-gray-500');
            registerTab.classList.remove('text-blue-600', 'border-b-2', 'border-blue-600');
            registerTab.classList.add('text-gray-500');
        });

        registerTab.addEventListener('click', () => {
            registerForm.classList.remove('hidden');
            loginForm.classList.add('hidden');
            registerTab.classList.add('text-blue-600', 'border-b-2', 'border-blue-600');
            registerTab.classList.remove('text-gray-500');
            loginTab.classList.remove('text-blue-600', 'border-b-2', 'border-blue-600');
            loginTab.classList.add('text-gray-500');
        });
    </script>

</body>
</html>
