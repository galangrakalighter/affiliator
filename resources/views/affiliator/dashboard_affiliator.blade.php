@extends('app')

@section('content')
<div class="min-h-screen bg-gray-50 flex flex-col">

    @include('navbar')

    <main class="flex-1 max-w-7xl w-full mx-auto p-4 sm:p-6 lg:p-8 space-y-8 overflow-y-auto">
        
        <div class="bg-gradient-to-r from-emerald-700 to-teal-600 rounded-3xl p-6 sm:p-8 text-white shadow-sm flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h2 class="text-2xl sm:text-3xl font-bold tracking-tight">Halo, {{ Auth::user()->name }}!</h2>
                <p class="text-emerald-100 text-sm mt-1">Selamat datang di panel kemitraan Anda. Berikut adalah data metrik channel yang terdaftar.</p>
            </div>
            <span class="px-4 py-2 bg-white/10 backdrop-blur-md rounded-2xl text-xs font-semibold uppercase tracking-wider">
                Status: Active Profile
            </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col justify-between space-y-4">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold bg-gray-900 text-white px-2.5 py-1 rounded-md">TikTok Profile</span>
                    <span class="text-xs font-medium text-gray-400">@ {{ $affiliator->nama_tiktok ?? '-' }}</span>
                </div>
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Followers / GMV</p>
                    <h3 class="text-2xl font-bold text-gray-800 mt-1">{{ number_format($affiliator->foll_tiktok ?? 0) }} <span class="text-xs font-normal text-gray-400">Foll</span></h3>
                    <p class="text-sm font-medium text-emerald-600 mt-1">Est. GMV: Rp {{ number_format($affiliator->gmv_tt ?? 0) }}</p>
                </div>
                @if($affiliator->url_tiktok)
                <a href="{{ $affiliator->url_tiktok }}" target="_blank" class="w-full text-center py-2 bg-gray-50 hover:bg-gray-100 text-gray-700 font-medium rounded-xl text-xs transition">Kunjungi Tautan</a>
                @endif
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col justify-between space-y-4">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold bg-gradient-to-tr from-yellow-500 to-purple-600 text-white px-2.5 py-1 rounded-md">Instagram</span>
                    <span class="text-xs font-medium text-gray-400">@ {{ $affiliator->nama_ig ?? '-' }}</span>
                </div>
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Total Followers</p>
                    <h3 class="text-2xl font-bold text-gray-800 mt-1">{{ number_format($affiliator->foll_ig ?? 0) }} <span class="text-xs font-normal text-gray-400">Foll</span></h3>
                    <p class="text-xs text-gray-400 mt-2">Data profil Instagram eksternal.</p>
                </div>
                @if($affiliator->url_ig)
                <a href="{{ $affiliator->url_ig }}" target="_blank" class="w-full text-center py-2 bg-gray-50 hover:bg-gray-100 text-gray-700 font-medium rounded-xl text-xs transition">Kunjungi Tautan</a>
                @endif
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col justify-between space-y-4">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold bg-orange-600 text-white px-2.5 py-1 rounded-md">Shopee Affiliate</span>
                    <span class="text-xs font-medium text-gray-400">@ {{ $affiliator->nama_shopee ?? '-' }}</span>
                </div>
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Followers / GMV</p>
                    <h3 class="text-2xl font-bold text-gray-800 mt-1">{{ number_format($affiliator->foll_shopee ?? 0) }} <span class="text-xs font-normal text-gray-400">Foll</span></h3>
                    <p class="text-sm font-medium text-orange-600 mt-1">Est. GMV: Rp {{ number_format($affiliator->gmv_shopee ?? 0) }}</p>
                </div>
                @if($affiliator->url_shopee)
                <a href="{{ $affiliator->url_shopee }}" target="_blank" class="w-full text-center py-2 bg-gray-50 hover:bg-gray-100 text-gray-700 font-medium rounded-xl text-xs transition">Kunjungi Tautan</a>
                @endif
            </div>

        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h3 class="font-bold text-gray-800 text-lg mb-4">Informasi Kelengkapan Data Pribadi</h3>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 text-sm">
                <div class="p-4 bg-gray-50 rounded-xl">
                    <span class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Provinsi Domisili</span>
                    <p class="font-bold text-gray-700">{{ $affiliator->provinsi ?? '-' }}</p>
                </div>
                <div class="p-4 bg-gray-50 rounded-xl">
                    <span class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Gender</span>
                    <p class="font-bold text-gray-700">{{ $affiliator->gender ?? '-' }}</p>
                </div>
                <div class="p-4 bg-gray-50 rounded-xl">
                    <span class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">No. Kontak WhatsApp</span>
                    <p class="font-bold text-emerald-700">{{ $affiliator->contact ?? '-' }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-6">
                <div>
                    <h3 class="font-bold text-gray-900 text-lg">Program Campaign Saya</h3>
                    <p class="text-xs text-gray-400 mt-0.5">Status persetujuan dan partisipasi Anda pada program distribusi produk mitra.</p>
                </div>
                <a href="{{ route('affiliator.campaign') }}" class="inline-flex items-center text-xs font-bold text-emerald-700 hover:text-emerald-800 bg-emerald-50 px-3 py-2 rounded-xl transition shrink-0 w-fit">
                    Cari & Ikuti Campaign ➔
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @forelse($myCampaigns as $myCampaign)
                    <a href="{{ $myCampaign->is_approved ? route('affiliator.campaign.detail', $myCampaign->id) : '#' }}" 
                    class="p-5 rounded-2xl border {{ $myCampaign->is_approved ? 'border-blue-100 bg-blue-50/10 hover:border-indigo-300 hover:bg-indigo-50/5' : 'border-amber-100 bg-amber-50/10 cursor-not-allowed' }} flex flex-col justify-between gap-4 transition hover:shadow-md group">
                        
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-2.5">
                                <span class="text-[10px] text-gray-400 font-mono font-semibold tracking-wider">REF: #CP-{{ $myCampaign->id }}</span>
                                
                                @if($myCampaign->is_approved)
                                    @if($myCampaign->status == "Berjalan")
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 bg-blue-50 text-[#003da5] rounded-md text-[10px] font-extrabold uppercase tracking-wider">
                                        <span class="w-1 h-1 rounded-full bg-[#003da5]"></span>
                                        Disetujui
                                    </span>
                                    @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-rose-50 text-rose-600 rounded-xl text-[10px] font-bold uppercase tracking-wider border border-rose-100 select-none">
                                        <svg class="w-3 h-3 text-rose-500" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path>
                                        </svg>
                                        Campaign Berakhir
                                    </span>
                                    @endif
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 bg-amber-100 text-amber-800 rounded-md text-[10px] font-extrabold uppercase tracking-wider animate-pulse">
                                        <span class="w-1 h-1 rounded-full bg-amber-500"></span>
                                        Pending Review
                                    </span>
                                @endif
                            </div>
                            <h4 class="font-extrabold text-gray-900 text-sm line-clamp-1 {{ $myCampaign->is_approved ? 'group-hover:text-indigo-600' : '' }} transition">{{ $myCampaign->nama_campaign }}</h4>
                            <p class="text-[11px] text-gray-400 mt-1 flex items-center gap-1 font-medium">
                                ⏳ Selesai: {{ date('d M Y', strtotime($myCampaign->tanggal_selesai)) }}
                            </p>
                        </div>
                        
                        <div class="pt-3 border-t border-gray-100 flex items-center justify-between text-[11px]">
                            <span class="text-gray-400 font-medium">Daftar: {{ date('d/m/Y', strtotime($myCampaign->joined_at)) }}</span>
                            @if($myCampaign->is_approved)
                                <span class="font-bold text-indigo-600 flex items-center gap-0.5 group-hover:translate-x-1 transition-transform">Masuk Dashboard ➔</span>
                            @else
                                <span class="text-amber-600 font-semibold">Menunggu Tim</span>
                            @endif
                        </div>
                    </a>
                @empty
                    <div class="col-span-1 md:col-span-2 lg:col-span-3 text-center py-10 bg-gray-50/50 border border-dashed border-gray-200 rounded-2xl">
                        <p class="text-xs text-gray-400 font-medium">Anda belum mendaftar di program campaign manapun saat ini.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </main>
</div>
@endsection