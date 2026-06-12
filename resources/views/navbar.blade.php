<header class="bg-[#002060] text-white shadow-md sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20">
            
            <div class="flex items-center gap-8">
                <div class="flex items-center gap-3 shrink-0">
                    <div class="w-9 h-9 bg-white rounded-full flex items-center justify-center text-[#002060] font-bold text-lg shadow-sm">A</div>
                    <span class="font-bold tracking-wide text-xl hidden sm:block">Affiliate Hub</span>
                </div>
                
                <nav class="flex items-center gap-1 sm:gap-2">
                    <a href="{{ route('dashboard') }}" 
                    class="flex items-center gap-2 px-4 py-2 rounded-xl font-medium text-sm transition {{ request()->routeIs('dashboard') ? 'bg-white/10 text-white' : 'text-blue-100 hover:bg-white/5 hover:text-white' }}">
                        Dashboard
                    </a>

                    @if(Auth::user()->id == 1)
                        <a href="{{ route('dashboard.merek') }}" 
                        class="flex items-center gap-2 px-4 py-2 rounded-xl font-medium text-sm transition {{ request()->routeIs('dashboard.merek*') ? 'bg-white/10 text-white' : 'text-blue-100 hover:bg-white/5 hover:text-white' }}">
                            Merek & Produk
                        </a>

                        <a href="{{ route('admin.affiliator') }}" 
                        class="flex items-center gap-2 px-4 py-2 rounded-xl font-medium text-sm transition {{ request()->routeIs('admin.affiliator*') ? 'bg-white/10 text-white' : 'text-blue-100 hover:bg-white/5 hover:text-white' }}">
                            Affiliators
                        </a>

                        <a href="{{ route('campaign.index') }}" 
                        class="flex items-center gap-2 px-4 py-2 rounded-xl font-medium text-sm transition {{ request()->routeIs('campaign.index') ? 'bg-white/10 text-white' : 'text-blue-100 hover:bg-white/5 hover:text-white' }}">
                            Campaigns
                        </a>
                        <a href="{{ route('campaign.approve') }}" 
                        class="flex items-center gap-2 px-4 py-2 rounded-xl font-medium text-sm transition {{ request()->routeIs('campaign.approve') ? 'bg-white/10 text-white' : 'text-blue-100 hover:bg-white/5 hover:text-white' }}">
                            Message Approvals
                        </a>
                    @else
                        <a href="{{ route('affiliator.campaign') }}" 
                        class="flex items-center gap-2 px-4 py-2 rounded-xl font-medium text-sm transition {{ request()->routeIs('affiliator.campaign*') ? 'bg-white/10 text-white' : 'text-blue-100 hover:bg-white/5 hover:text-white' }}">
                            Campaigns
                        </a>
                    @endif
                </nav>
            </div>

            <div class="flex items-center gap-4">
                <div class="text-right hidden md:block">
                    <p class="text-sm font-semibold text-white">{{ Auth::user()->id == 1 ? 'Corporate Admin' : Auth::user()->name }}</p>
                    <p class="text-[10px] text-green-400 bg-white/10 px-2 py-0.5 rounded-full inline-block font-medium mt-0.5 tracking-wider uppercase">{{ Auth::user()->id == 1 ? 'Admin Server' : 'Affiliator' }}</p>
                </div>

                <div class="h-8 w-px bg-white/20 hidden md:block"></div>

                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="flex items-center gap-2 px-4 py-2 text-sm font-medium text-red-300 hover:text-white bg-red-500/10 hover:bg-red-600 rounded-xl transition duration-200 cursor-pointer group">
                        <svg class="w-4 h-4 stroke-red-300 group-hover:stroke-white transition duration-200" fill="none" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                        </svg>
                        <span class="hidden sm:inline">Log Out</span>
                    </button>
                </form>
            </div>

        </div>
    </div>
</header>

@if(session('success'))
    <div class="bg-emerald-500 text-white p-4 rounded-2xl shadow-md text-sm text-center font-medium animate-fade-in">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="bg-amber-500 text-white p-4 rounded-2xl shadow-md text-sm text-center font-medium animate-fade-in">{{ session('error') }}</div>
@endif