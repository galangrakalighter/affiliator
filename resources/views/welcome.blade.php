@extends('app')
@section('content')
<div class="relative min-h-screen bg-gradient-to-tr from-[#002060] to-[#003da5] flex flex-col items-center justify-center">
    
    <nav class="absolute top-0 left-0 w-full z-50 bg-transparent px-4 py-6 flex justify-center sm:justify-end sm:px-8 gap-3 sm:gap-4">
        @guest
            <button onclick="toggleModal('registerModal')" class="text-xs sm:text-sm font-semibold text-white border border-white px-5 sm:px-6 py-2 rounded-full hover:bg-white hover:text-[#003da5] transition cursor-pointer">
                Register
            </button>
            <button onclick="toggleModal('loginModal')" class="text-xs sm:text-sm font-semibold text-[#003da5] bg-white px-5 sm:px-6 py-2 rounded-full hover:bg-[#002060] hover:text-white transition cursor-pointer">
                Login
            </button>
        @endguest

        @auth
            <a href="{{ route('dashboard') }}" class="text-xs sm:text-sm font-bold text-amber-400 hover:text-amber-300 transition flex items-center">
                Dashboard ({{ Auth::user()->name }})
            </a>

            <form action="{{ route('logout') }}" method="POST" class="inline flex items-center">
                @csrf
                <button type="submit" class="text-xs sm:text-sm font-semibold text-white border border-red-500 bg-red-600/20 px-5 sm:px-6 py-2 rounded-full hover:bg-red-600 transition cursor-pointer">
                    Logout
                </button>
            </form>
        @endauth
    </nav>

    @if(session('error'))
        <div id="errorAlert" class="absolute top-24 left-1/2 transform -translate-x-1/2 w-full max-w-md px-4 z-50 transition-all duration-300">
            <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-xl shadow-lg flex items-center justify-between gap-3">
                
                <div class="flex items-center gap-3">
                    <div class="p-1 bg-rose-600 text-white rounded-lg shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                    <div class="text-xs sm:text-sm font-bold tracking-wide">
                        {{ session('error') }}
                    </div>
                </div>

                <button onclick="closeAlert()" class="text-rose-400 hover:text-rose-900 rounded-lg p-1 hover:bg-rose-100 transition cursor-pointer shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>

            </div>
        </div>

        <script>
            function closeAlert() {
                const alertElement = document.getElementById('errorAlert');
                if (alertElement) {
                    // Memberikan efek memudar sebelum elemen dihapus (opsional)
                    alertElement.style.opacity = '0';
                    setTimeout(() => {
                        alertElement.remove();
                    }, 300); // Sinkron dengan durasi transisi duration-300
                }
            }
        </script>
    @endif

    <div class="text-center text-white px-6 mt-16 sm:mt-0 max-w-3xl mx-auto space-y-4">
        <h1 class="text-3xl sm:text-5xl md:text-6xl font-black tracking-tight leading-tight">
            Affiliate Hub Management
        </h1>
        <p class="text-base sm:text-lg text-blue-100 max-w-xl mx-auto leading-relaxed">
            Sistem integrasi data creator, manajemen produk, dan monitoring penayangan video affiliate secara real-time.
        </p>
    </div>

    @include('modals')
</div>
@endsection