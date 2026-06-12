<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>P&G Theme Login - Laravel Blade</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="antialiased font-['Figtree'] bg-gray-50">

    <div class="relative min-h-screen bg-gradient-to-tr from-[#002060] to-[#003da5] flex items-center justify-center overflow-hidden">
        
        <nav class="absolute top-0 left-0 w-full z-50 bg-transparent px-8 py-6 flex justify-end items-center gap-4">
            <a href="#" class="text-sm font-semibold tracking-wide text-[#003da5] bg-white hover:bg-[#002060] hover:text-white border border-white hover:border-[#002060] px-6 py-2.5 rounded-full shadow-lg transition duration-300 ease-in-out transform hover:scale-105">
                Login
            </a>
            <button onclick="toggleModal('registerModal')" class="text-sm font-semibold tracking-wide text-white hover:text-[#003da5] bg-transparent hover:bg-white border border-white px-6 py-2.5 rounded-full shadow-lg transition duration-300 ease-in-out transform hover:scale-105">
                Register
            </button>
        </nav>

        <div id="registerModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-black/60 backdrop-blur-sm transition-opacity duration-300">
            <div class="bg-white rounded-3xl shadow-2xl max-w-md w-full p-8 relative transform scale-95 transition-transform duration-300">
                
                <button onclick="toggleModal('registerModal')" class="absolute top-5 right-5 text-gray-400 hover:text-gray-600 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>

                <div class="text-center mb-6">
                    <h2 class="text-2xl font-bold text-[#003da5]">Create Account</h2>
                    <p class="text-gray-500 text-sm mt-1">Join us to start managing your affiliate videos.</p>
                </div>

                <form action="{{ route('register') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1">Full Name</label>
                        <input type="text" name="name" required class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:border-[#003da5] focus:ring-1 focus:ring-[#003da5] transition text-sm text-gray-700" placeholder="John Doe">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1">Email Address</label>
                        <input type="email" name="email" required class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:border-[#003da5] focus:ring-1 focus:ring-[#003da5] transition text-sm text-gray-700" placeholder="name@example.com">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1">Password</label>
                        <input type="password" name="password" required class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:border-[#003da5] focus:ring-1 focus:ring-[#003da5] transition text-sm text-gray-700" placeholder="••••••••">
                    </div>

                    <button type="submit" class="w-full mt-2 bg-[#003da5] hover:bg-[#002060] text-white font-semibold py-3 rounded-full shadow-md transition duration-300 transform hover:scale-[1.02]">
                        Sign Up
                    </button>
                </form>
            </div>
        </div>

        <div id="loginModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-black/60 backdrop-blur-sm transition-opacity duration-300">
            <div class="bg-white rounded-3xl shadow-2xl max-w-md w-full p-8 relative transform scale-95 transition-transform duration-300">
                
                <button onclick="toggleModal('loginModal')" class="absolute top-5 right-5 text-gray-400 hover:text-gray-600 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>

                <div class="text-center mb-6">
                    <h2 class="text-2xl font-bold text-[#003da5]">Welcome Back</h2>
                    <p class="text-gray-500 text-sm mt-1">Log in to manage your affiliate platform.</p>
                </div>

                <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1">Email Address</label>
                        <input type="email" name="email" required class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:border-[#003da5] focus:ring-1 focus:ring-[#003da5] transition text-sm text-gray-700" placeholder="name@example.com">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1">Password</label>
                        <input type="password" name="password" required class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:border-[#003da5] focus:ring-1 focus:ring-[#003da5] transition text-sm text-gray-700" placeholder="••••••••">
                    </div>

                    <button type="submit" class="w-full mt-2 bg-[#003da5] hover:bg-[#002060] text-white font-semibold py-3 rounded-full shadow-md transition duration-300 transform hover:scale-[1.02]">
                        Sign In
                    </button>
                </form>
            </div>
        </div>