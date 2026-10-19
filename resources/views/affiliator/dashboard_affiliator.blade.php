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
                @if($affiliator->url_tiktok && $affiliator->url_tiktok != '#')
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
                @if($affiliator->url_ig && $affiliator->url_ig != '#')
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
                @if($affiliator->url_shopee && $affiliator->url_shopee != '#')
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
    
            <div class="flex flex-col xl:flex-row xl:items-center xl:justify-between gap-4 mb-6 pb-6 border-b border-gray-100">
                <div>
                    <h3 class="font-bold text-gray-900 text-lg">Program Campaign Saya</h3>
                    <p class="text-xs text-gray-400 mt-0.5">Status persetujuan dan partisipasi Anda berdasarkan tenggat waktu akhir program.</p>
                </div>
                
                <div class="flex flex-col sm:flex-row flex-wrap items-stretch sm:items-center gap-3 w-full xl:w-auto">
                    
                    <div class="relative flex-1 sm:w-56 min-w-[180px]">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                            <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </span>
                        <input type="text" id="campaign_search" oninput="executeCampaignFilter()" 
                            placeholder="Cari judul campaign..." 
                            class="w-full text-xs font-medium text-gray-700 bg-white border border-gray-200 rounded-xl pl-9 pr-3 py-2 focus:outline-none focus:ring-2 focus:ring-emerald-500/10 focus:border-emerald-500 transition shadow-sm">
                    </div>

                    <select id="campaign_merek_filter" onchange="executeCampaignFilter()" 
                        class="text-xs font-semibold text-gray-700 bg-white border border-gray-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-emerald-500/10 focus:border-emerald-500 transition shadow-sm min-w-[140px]">
                        <option value="">🏷️ Semua Merek</option>
                        @foreach($brands as $brand)
                            <option value="{{ strtolower($brand->nama_merek) }}">{{ $brand->nama_merek }}</option>
                        @endforeach
                    </select>

                    <select id="campaign_status_filter" onchange="executeCampaignFilter()" 
                        class="text-xs font-semibold text-gray-700 bg-white border border-gray-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-emerald-500/10 focus:border-emerald-500 transition shadow-sm min-w-[130px]">
                        <option value="">✨ Semua Status</option>
                        <option value="approved">✅ Disetujui</option>
                        <option value="pending">⏳ Pending Review</option>
                        <option value="expired">🚫 Campaign Berakhir</option>
                    </select>

                    <div class="flex items-center gap-1.5 bg-gray-50 border border-gray-200 rounded-xl p-1 shadow-sm">
                        <span class="text-[10px] font-bold text-gray-400 uppercase pl-2 select-none">Tenggat Selesai:</span>
                        <input type="date" id="date_start_filter" onchange="executeCampaignFilter()"
                            class="text-xs font-medium text-gray-700 bg-white border border-gray-100 rounded-lg px-2 py-1 focus:outline-none focus:ring-2 focus:ring-emerald-500/10 transition">
                        <span class="text-xs text-gray-400 font-bold select-none">s/d</span>
                        <input type="date" id="date_end_filter" onchange="executeCampaignFilter()"
                            class="text-xs font-medium text-gray-700 bg-white border border-gray-100 rounded-lg px-2 py-1 focus:outline-none focus:ring-2 focus:ring-emerald-500/10 transition">
                        
                        <button onclick="clearDateFilter()" class="text-gray-400 hover:text-red-500 px-1.5 transition" title="Clear Date">
                            ✕
                        </button>
                    </div>

                    <a href="{{ route('affiliator.campaign') }}" class="inline-flex items-center justify-center text-xs font-bold text-emerald-700 hover:text-emerald-800 bg-emerald-50 px-3 py-2 rounded-xl transition shrink-0">
                        Ikuti Campaign ➔
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4" id="campaignGridContainer">
                @forelse($myCampaigns as $myCampaign)
                    @php
                        $computedStatus = 'pending';
                        if($myCampaign->is_approved) {
                            $computedStatus = ($myCampaign->status_berjalan == 'Berjalan') ? 'approved' : 'expired';
                        }
                    @endphp
                    
                    <a href="{{ $myCampaign->is_approved && $myCampaign->status_berjalan == 'Berjalan' ? route('affiliator.campaign.detail', $myCampaign->id) : '#' }}" 
                    class="campaign-card p-5 rounded-2xl border transition hover:shadow-md group flex flex-col justify-between gap-4 origin-top transition-all duration-300
                    {{ $myCampaign->is_approved ? 'border-blue-100 bg-blue-50/10 hover:border-indigo-300 hover:bg-indigo-50/5' : 'border-amber-100 bg-amber-50/10 cursor-not-allowed' }}"
                    data-campaign-title="{{ strtolower($myCampaign->nama_campaign) }}"
                    data-merek="{{ strtolower($myCampaign->nama_merek) }}" 
                    data-status="{{ $computedStatus }}"
                    data-date-end="{{ date('Y-m-d', strtotime($myCampaign->tanggal_selesai)) }}">
                    
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-2.5">
                                <div class="flex items-center gap-2">
                                    <span class="text-[10px] text-gray-400 font-mono font-semibold tracking-wider">REF: #CP-{{ $myCampaign->id }}</span>
                                    <span class="px-2 py-0.5 bg-gray-100 text-gray-600 rounded text-[9px] font-bold uppercase tracking-wide">{{ $myCampaign->nama_merek }}</span>
                                </div>
                                
                                @if($myCampaign->is_approved)
                                    @if($myCampaign->status_berjalan == "Berjalan")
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
                                @if($myCampaign->status_berjalan == "Berjalan")
                                    <span class="font-bold text-indigo-600 flex items-center gap-0.5 group-hover:translate-x-1 transition-transform">Masuk Dashboard ➔</span>
                                @else
                                    <span class="text-rose-600 font-semibold">Selesai</span>
                                @endif
                            @else
                                <span class="text-amber-600 font-semibold">Menunggu Tim</span>
                            @endif
                        </div>
                    </a>
                @empty
                    <div id="bladeEmptyState" class="col-span-1 md:col-span-2 lg:col-span-3 text-center py-10 bg-gray-50/50 border border-dashed border-gray-200 rounded-2xl">
                        <p class="text-xs text-gray-400 font-medium">Anda belum mendaftar di program campaign manapun saat ini.</p>
                    </div>
                @endforelse

                <div id="jsCampaignEmptyState" class="hidden col-span-1 md:col-span-2 lg:col-span-3 text-center py-12 bg-gray-50/50 border border-dashed border-gray-200 rounded-2xl">
                    <svg class="w-8 h-8 text-gray-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <p class="text-xs text-gray-400 font-medium italic">Tidak ada program campaign yang cocok dengan kriteria pencarian atau batas rentang waktu.</p>
                </div>
            </div>
        </div>
    </main>
</div>

<script>
function executeCampaignFilter() {
    const searchVal = document.getElementById('campaign_search').value.toLowerCase().trim();
    const statusFilter = document.getElementById('campaign_status_filter').value;
    const merekFilter = document.getElementById('campaign_merek_filter').value; // <-- Ambil value filter merek
    const startDateVal = document.getElementById('date_start_filter').value;
    const endDateVal = document.getElementById('date_end_filter').value;
    
    const cards = document.getElementsByClassName('campaign-card');
    let visibleCount = 0;

    // Definisikan waktu timestamp pembanding batas tanggal
    const startTimestamp = startDateVal ? new Date(startDateVal).setHours(0,0,0,0) : null;
    const endTimestamp = endDateVal ? new Date(endDateVal).setHours(23,59,59,999) : null;

    for (let card of cards) {
        const title = card.getAttribute('data-campaign-title');
        const status = card.getAttribute('data-status');
        const merek = card.getAttribute('data-merek'); // <-- Ambil attribute merek card
        const dateEndStr = card.getAttribute('data-date-end'); // Format: Y-m-d dari PHP
        
        const cardDateTimestamp = new Date(dateEndStr).getTime();

        // 🔍 Logika Pencocokan Filter Dinamis (Multi-kondisi)
        const matchesSearch = title.includes(searchVal);
        const matchesStatus = statusFilter === "" || status === statusFilter;
        const matchesMerek = merekFilter === "" || merek === merekFilter; // <-- Kondisi filter merek
        
        let matchesDate = true;
        if (startTimestamp && cardDateTimestamp < startTimestamp) matchesDate = false;
        if (endTimestamp && cardDateTimestamp > endTimestamp) matchesDate = false;

        // Tampilkan/Sembunyikan card jika lolos kriteria penyaringan
        if (matchesSearch && matchesStatus && matchesMerek && matchesDate) {
            card.style.display = 'flex';
            visibleCount++;
        } else {
            card.style.display = 'none';
        }
    }

    // Mengatur Empty State UI Feedback
    const jsEmptyState = document.getElementById('jsCampaignEmptyState');
    const bladeEmptyState = document.getElementById('bladeEmptyState');

    if (visibleCount === 0) {
        jsEmptyState.classList.remove('hidden');
        if(bladeEmptyState) bladeEmptyState.classList.add('hidden');
    } else {
        jsEmptyState.classList.add('hidden');
    }
}

function clearDateFilter() {
    document.getElementById('date_start_filter').value = '';
    document.getElementById('date_end_filter').value = '';
    executeCampaignFilter();
}
</script>
@endsection