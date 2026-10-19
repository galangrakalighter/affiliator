@extends('app')

@section('content')
<div class="min-h-screen bg-gray-50 flex flex-col">

    @include('navbar')

    <main class="flex-1 max-w-7xl w-full mx-auto p-4 sm:p-6 lg:p-8 space-y-8 overflow-y-auto">
        
        <div class="flex items-center gap-2 text-sm text-gray-500">
            <a href="{{ route('dashboard') }}" class="hover:text-indigo-600 font-medium">Dashboard Utama</a>
            <span>/</span>
            <span class="text-gray-800 font-semibold">{{ $campaign->nama_campaign }}</span>
        </div>

        <div class="border-b border-gray-200 pb-5 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2">
                    <h2 class="text-2xl font-bold text-gray-900 tracking-tight">{{ $campaign->nama_campaign }}</h2>
                    @if($isAdmin)
                        <span class="px-2 py-0.5 bg-red-50 text-red-700 text-[10px] font-extrabold uppercase rounded-md tracking-wider border border-red-200 animate-pulse">
                            🛡️ Management Mode
                        </span>
                    @endif
                </div>
                <p class="text-sm text-gray-500 mt-1">
                    {{ $isAdmin ? 'Statistik komprehensif performa produk dan total unggahan seluruh affiliator.' : 'Statistik real-time performa produk dan unggahan video Anda pada project ini.' }}
                </p>
            </div>
        </div>

        {{-- ✨ State Filter Tersembunyi / Element Kontrol Utama (PENTING AGAR JS TIDAK ERROR) --}}
        <input type="hidden" id="merek_filter" value="">
        <input type="hidden" id="produk_filter" value="">

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Merek Terkait</p>
                    <h3 class="text-3xl font-bold text-gray-800 mt-2">{{ $totalMerek }}</h3>
                </div>
                <div class="p-3 rounded-xl bg-blue-50 text-[#003da5]">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2v-4z"></path>
                    </svg>
                </div>
            </div>
            
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">
                        {{ $isAdmin ? 'Total Video (Global)' : 'Video Saya' }}
                    </p>
                    <h3 class="text-3xl font-bold text-gray-800 mt-2">{{ $totalVideo }}</h3>
                </div>
                <div class="p-3 rounded-xl bg-amber-50 text-amber-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 022 2z"></path>
                    </svg>
                </div>
            </div>
            
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col justify-between gap-4">
                <div>
                    <p class="text-xs font-semibold text-indigo-600 uppercase tracking-wider flex items-center gap-1">
                        📋 Target Campaign
                    </p>
                    <h3 class="text-base font-bold text-gray-900 mt-1">
                        {{ $isAdmin ? 'Total Terdaftar:' : 'Pilihan Saya:' }} 
                        <span class="text-indigo-600 font-extrabold">{{ $totalProduk }} Produk</span>
                    </h3>
                    @if($isAdmin)
                        <p class="text-[11px] text-gray-400 mt-1">Dipantau oleh <span class="font-bold text-gray-600">{{ $totalAffiliator }} Affiliator</span> aktif.</p>
                    @else
                        <p class="text-[11px] text-gray-400 mt-1">Selesai target konten pada <span class="font-bold text-gray-600">{{ $totalMerek }} Merek</span> pilihan Anda.</p>
                    @endif
                </div>
                <a href="{{ route('affiliator.campaign.products', $campaign->id) }}" 
                class="w-full text-center py-2 bg-indigo-50 hover:bg-indigo-600 text-indigo-700 hover:text-white text-xs font-bold rounded-xl transition-all border border-indigo-100 block">
                    {{ $isAdmin ? 'Lihat Semua Produk ➔' : 'Lihat Detail Brief Produk ➔' }}
                </a>
            </div>
        </div>

        @if(count($topBrands) > 0)
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 space-y-4">
                <div class="flex justify-between items-center">
                    <h3 class="font-bold text-gray-800 text-sm tracking-tight">
                        {{ $isAdmin ? '📈 Akumulasi Distribusi Video Konten per Merek (Global Seluruh Affiliator)' : '📈 Distribusi Video Konten Saya per Merek' }}
                    </h3>
                    <span class="text-[10px] bg-slate-100 text-slate-500 px-2 py-0.5 rounded font-medium">💡 Klik nama merek untuk memfilter tabel</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @foreach($topBrands as $brand)
                        @php 
                            $percentage = $maxVideos > 0 ? ($brand->total_videos / $maxVideos) * 100 : 0;
                        @endphp
                        <div onclick="selectBrandFromProgress('{{ $brand->id_merek }}')" 
                             class="brand-progress-item group border border-transparent hover:border-indigo-100 p-3 hover:bg-indigo-50/30 rounded-xl cursor-pointer transition-all duration-300" 
                             data-merek-id="{{ $brand->id_merek }}">
                            <div class="flex justify-between text-xs font-medium text-gray-600 mb-1.5">
                                <span class="group-hover:text-indigo-600 group-hover:font-semibold transition-colors flex items-center gap-1">
                                    📁 {{ $brand->nama_merek }}
                                </span>
                                <span class="font-bold text-indigo-600 bg-indigo-50 px-2 py-0.5 rounded-md text-[11px] group-hover:bg-indigo-600 group-hover:text-white transition-colors">
                                    {{ $brand->total_videos }} Konten
                                </span>
                            </div>
                            <div class="w-full bg-gray-100 h-2 rounded-full overflow-hidden">
                                <div class="bg-indigo-600 h-2 rounded-full transition-all duration-500 group-hover:bg-indigo-500" style="width: {{ $percentage }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Box Ringkasan Hook -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 space-y-4">
                <div class="flex items-center gap-2 border-b border-gray-50 pb-3">
                    <span class="p-2 bg-pink-50 text-pink-600 rounded-xl text-lg">🪝</span>
                    <div>
                        <h3 class="font-bold text-gray-800 text-sm tracking-tight">Analisis Hook Konten</h3>
                        <p class="text-[11px] text-gray-400">Variasi formulasi pembuka video (Klik untuk memfilter)</p>
                    </div>
                </div>
                <div class="max-h-48 overflow-y-auto pr-1 space-y-2 text-xs custom-scrollbar">
                    @php
                        $hooks = $dataVideo->pluck('hook')->filter()->countBy();
                    @endphp
                    @forelse($hooks as $hookName => $count)
                        <div onclick="filterByHookOrCta('hook', '{{ addslashes($hookName) }}')" 
                            class="flex items-center justify-between p-2 bg-gray-50 hover:bg-pink-50/50 hover:border-pink-200 border border-transparent rounded-lg cursor-pointer transition-all group">
                            <span class="font-medium text-gray-700 truncate max-w-[80%] group-hover:text-pink-700">"{{ $hookName }}"</span>
                            <span class="px-2 py-0.5 bg-pink-50 text-pink-700 font-bold rounded-md text-[10px] group-hover:bg-pink-600 group-hover:text-white transition-colors">{{ $count }} Video</span>
                        </div>
                    @empty
                        <p class="text-gray-400 italic py-4 text-center">Belum ada data hook yang terekam.</p>
                    @endforelse
                </div>
            </div>

            <!-- Box Ringkasan CTA -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 space-y-4">
                <div class="flex items-center gap-2 border-b border-gray-50 pb-3">
                    <span class="p-2 bg-emerald-50 text-emerald-600 rounded-xl text-lg">📢</span>
                    <div>
                        <h3 class="font-bold text-gray-800 text-sm tracking-tight">Analisis Call To Action (CTA)</h3>
                        <p class="text-[11px] text-gray-400">Arus ajakan aksi penutup video (Klik untuk memfilter)</p>
                    </div>
                </div>
                <div class="max-h-48 overflow-y-auto pr-1 space-y-2 text-xs custom-scrollbar">
                    @php
                        $ctas = $dataVideo->pluck('cta')->filter()->countBy();
                    @endphp
                    @forelse($ctas as $ctaName => $count)
                        <div onclick="filterByHookOrCta('cta', '{{ addslashes($ctaName) }}')" 
                            class="flex items-center justify-between p-2 bg-gray-50 hover:bg-emerald-50/50 hover:border-emerald-200 border border-transparent rounded-lg cursor-pointer transition-all group">
                            <span class="font-medium text-gray-700 truncate max-w-[80%] group-hover:text-emerald-700">"{{ $ctaName }}"</span>
                            <span class="px-2 py-0.5 bg-emerald-50 text-emerald-700 font-bold rounded-md text-[10px] group-hover:bg-emerald-600 group-hover:text-white transition-colors">{{ $count }} Video</span>
                        </div>
                    @empty
                        <p class="text-gray-400 italic py-4 text-center">Belum ada data CTA yang terekam.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-8">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col justify-between overflow-hidden">
                <div>
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
                        <h3 id="tableTitle" class="font-bold text-gray-800 text-lg">
                            {{ $isAdmin ? 'All Affiliators Submissions' : 'My Submitted Videos' }}
                        </h3>
                        
                        @if($isAdmin)
                        <div class="relative w-full sm:w-60 md:w-64">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </span>
                            <input type="text" id="search_filter" oninput="triggerAnimationFilter()" 
                                placeholder="Cari affiliator atau produk..." 
                                class="w-full text-xs font-medium text-gray-700 bg-white border border-gray-200 rounded-lg pl-8 pr-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition shadow-sm">
                        </div>
                        @endif

                        {{-- Group Select Options & Reset Button --}}
                        <div class="flex flex-wrap items-center gap-2 w-full sm:w-auto @if($isAdmin) sm:ml-auto @endif">
                            
                            {{-- Select Option 1: Khusus Views --}}
                            <select id="sort_views_filter" onchange="handleSortChange('views')" 
                                class="text-xs bg-white border border-gray-200 rounded-lg py-2 px-2.5 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 font-medium text-gray-700 min-w-[130px] shadow-sm">
                                <option value="">👁️ Urutkan Views</option>
                                <option value="views_desc" class="text-amber-600 font-medium">Tertinggi</option>
                                <option value="views_asc" class="text-amber-700">Terendah</option>
                            </select>

                            {{-- Select Option 2: Khusus Likes --}}
                            <select id="sort_likes_filter" onchange="handleSortChange('likes')" 
                                class="text-xs bg-white border border-gray-200 rounded-lg py-2 px-2.5 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 font-medium text-gray-700 min-w-[130px] shadow-sm">
                                <option value="">❤️ Urutkan Likes</option>
                                <option value="likes_desc" class="text-pink-600 font-medium">Terbanyak</option>
                                <option value="likes_asc" class="text-pink-700">Sedikit</option>
                            </select>

                            {{-- Button Reset --}}
                            <button onclick="resetDashboardFilter()" id="btnResetFilter" 
                                class="hidden text-xs font-bold text-red-500 hover:text-red-700 bg-red-50 px-2.5 py-2 rounded-lg border border-red-100 transition-all whitespace-nowrap">
                                Reset ✕
                            </button>
                        </div>
                    </div>
                    
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-gray-100 text-xs font-semibold text-gray-400 uppercase tracking-wider">
                                    @if($isAdmin)
                                        <th class="pb-3 pr-4">Affiliator</th>
                                    @endif
                                    <th class="pb-3">Merek / Produk</th>
                                    <th class="pb-3">Hook & CTA</th>
                                    @if($isAdmin)
                                        <th class="pb-3 pr-4">Contact</th>
                                        <th class="pb-3 pr-4">Traffic</th>
                                    @endif
                                    <th class="pb-3">Note</th>
                                    <th class="pb-3 text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50 text-sm text-gray-600" id="videoTableBody">
                                @forelse($dataVideo as $index => $video)
                                @php
                                    $trafficData = json_decode($video->trafic, true);
                                    $pureViews = $trafficData['views'] ?? 0;
                                    $pureLikes = $trafficData['likes'] ?? 0;
                                @endphp
                                <tr class="video-row hover:bg-gray-50/50 transform origin-left" 
                                    data-index="{{ $index }}"
                                    data-merek-id="{{ $video->id_merek ?? '' }}"
                                    data-produk-id="{{ $video->id_produk ?? '' }}"
                                    data-hook="{{ strtolower($video->hook ?? '') }}" 
                                    data-cta="{{ strtolower($video->cta ?? '') }}"   
                                    data-views="{{ $pureViews }}"
                                    data-likes="{{ $pureLikes }}"
                                    data-search-text="{{ strtolower(($video->nama_affiliator ?? '') . ' ' . $video->nama_produk) }}">
                                    
                                    @if($isAdmin)
                                        <td class="py-4 pr-4 font-bold text-gray-800 whitespace-nowrap">
                                            {{ $video->nama_affiliator ?? 'N/A' }}
                                        </td>
                                    @endif
                                    
                                    <td class="py-4">
                                        <span class="px-2 py-0.5 text-xs font-medium bg-blue-50 text-blue-700 rounded-md">
                                            {{ $video->nama_merek }}
                                        </span>
                                        <div class="text-xs text-gray-500 mt-1">{{ $video->nama_produk }}</div>
                                    </td>

                                    <td class="py-4 max-w-xs">
                                        <div class="text-xs space-y-1">
                                            <p class="truncate text-gray-700"><span class="font-bold text-pink-500">🪝 Hook:</span> {{ $video->hook ?? '-' }}</p>
                                            <p class="truncate text-gray-700"><span class="font-bold text-emerald-600">📢 CTA:</span> {{ $video->cta ?? '-' }}</p>
                                        </div>
                                    </td>

                                    @if($isAdmin)
                                        <td class="py-4 pr-4 whitespace-nowrap">
                                            @if(!empty($video->contact))
                                                @php
                                                    $cleanPhone = preg_replace('/[^0-9]/', '', $video->contact);
                                                    if (str_starts_with($cleanPhone, '0')) {
                                                        $cleanPhone = '62' . substr($cleanPhone, 1);
                                                    }
                                                @endphp
                                                <a href="https://wa.me/{{ $cleanPhone }}" target="_blank" class="inline-flex items-center gap-1.5 px-3 py-1 bg-emerald-50 text-emerald-700 hover:bg-emerald-100 rounded-lg text-xs font-medium transition group">
                                                    <span>Hubungi</span>
                                                    <svg class="w-3.5 h-3.5 text-emerald-500 group-hover:scale-110 transition-transform" fill="currentColor" viewBox="0 0 24 24">
                                                        <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.513 2.266 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.713-1.455L0 24zm6.59-4.846c1.642.974 3.479 1.489 5.353 1.491 5.434 0 9.853-4.386 9.856-9.774.001-2.61-1.011-5.064-2.85-6.906C17.118 2.122 14.654.912 12.01.912c-5.436 0-9.854 4.387-9.858 9.777-.001 1.884.5 3.718 1.45 5.334L2.594 21.43l5.526-1.432z"/>
                                                    </svg>
                                                </a>
                                            @else
                                                <span class="text-xs text-gray-400 italic">No Contact</span>
                                            @endif
                                        </td>
                                        <td class="py-4 pr-4">
                                            @if($trafficData)
                                                <div class="grid grid-cols-2 gap-x-4 gap-y-1 text-[10px] font-medium text-gray-500">
                                                    <div class="flex items-center gap-1">
                                                        <span class="text-pink-500">Like</span> {{ number_format($trafficData['likes'] ?? 0) }}
                                                    </div>
                                                    <div class="flex items-center gap-1">
                                                        <span class="text-blue-500">Comment</span> {{ number_format($trafficData['comments'] ?? 0) }}
                                                    </div>
                                                    <div class="flex items-center gap-1">
                                                        <span class="text-green-500">Share</span> {{ number_format($trafficData['shares'] ?? 0) }}
                                                    </div>
                                                    <div class="flex items-center gap-1">
                                                        <span class="text-amber-500">Views</span> {{ number_format($trafficData['views'] ?? 0) }}
                                                    </div>
                                                </div>
                                                <div class="mt-2 pt-1 border-t border-gray-100">
                                                    <span class="text-[10px] font-bold text-indigo-600 bg-indigo-50 px-1.5 py-0.5 rounded">
                                                        ER: {{ $trafficData['engagement_rate'] ?? '0%' }}
                                                    </span>
                                                </div>
                                            @else
                                                <span class="text-xs text-gray-400">No data</span>
                                            @endif
                                        </td>
                                    @endif

                                    <td class="py-4 text-left whitespace-nowrap">
                                        {{ $video->note == null ? "Tidak Ada Catatan" : $video->note }}
                                    </td>
                                    <td class="py-4 text-right whitespace-nowrap">
                                        <a href="{{ $video->link_video }}" target="_blank" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-[#003da5] text-white text-xs font-medium rounded-full hover:bg-[#002060] transition">
                                            Watch Video
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="{{ $isAdmin ? 7 : 5 }}" class="text-center py-8 text-xs text-gray-400">
                                        {{ $isAdmin ? 'Belum ada tautan video submission yang masuk dari affiliator manapun.' : 'Anda belum mengunggah tautan video submission untuk campaign ini.' }}
                                    </td>
                                </tr>
                                @endempty
                                
                                <tr id="jsVideoEmptyRow" class="hidden">
                                    <td colspan="{{ $isAdmin ? 7 : 5 }}" class="text-center py-12 text-xs text-gray-400 italic">
                                        Tidak ditemukan rekaman video submission yang sesuai dengan kriteria filter.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<script>
let activeHookFilter = "";
let activeCtaFilter = "";

function filterByHookOrCta(type, value) {
    const lowerValue = value.toLowerCase().trim();
    
    if (type === 'hook') {
        activeHookFilter = lowerValue;
        activeCtaFilter = ""; 
    } else if (type === 'cta') {
        activeCtaFilter = lowerValue;
        activeHookFilter = ""; 
    }
    
    triggerAnimationFilter();
}

function selectBrandFromProgress(merekId) {
    const filterMerek = document.getElementById('merek_filter');
    if (filterMerek) {
        filterMerek.value = merekId;
        triggerAnimationFilter();
    }
}

function triggerAnimationFilter() {
    const videoRows = Array.from(document.querySelectorAll('.video-row'));
    
    videoRows.forEach(row => {
        if (!row.classList.contains('hidden')) {
            row.style.transition = 'all 180ms ease-in';
            row.style.transform = 'translateX(-20px) scale(0.97)';
            row.style.opacity = '0';
        }
    });

    setTimeout(() => {
        filterDashboardClientSide();
        sortDashboardClientSide(); // ✨ Jalankan fungsi sorting setelah filter
        
        let visibleIndex = 0;
        videoRows.forEach(row => {
            if (!row.classList.contains('hidden')) {
                row.style.transition = 'none';
                row.style.transform = 'translateX(20px) scale(0.97)';
                row.style.opacity = '0';
                
                void row.offsetHeight; 
                
                const delay = visibleIndex * 50; 
                row.style.transition = 'transform 350ms cubic-bezier(0.34, 1.56, 0.64, 1), opacity 350ms ease-out';
                row.style.transitionDelay = `${delay}ms`;
                
                row.style.transform = 'translateX(0) scale(1)';
                row.style.opacity = '1';
                visibleIndex++;
            }
        });
    }, 180);
}

function handleSortChange(type) {
    if(type === 'views') {
        document.getElementById('sort_likes_filter').value = ''; // Reset select Likes
    } else if(type === 'likes') {
        document.getElementById('sort_views_filter').value = ''; // Reset select Views
    }
    triggerAnimationFilter(); // Panggil fungsi filter utama Anda
}

function sortDashboardClientSide() {
    // Ambil value dari kedua select
    const sortViews = document.getElementById('sort_views_filter').value;
    const sortLikes = document.getElementById('sort_likes_filter').value;
    
    // Gunakan salah satu yang sedang terisi
    const sortValue = sortViews || sortLikes; 
    
    const tableBody = document.getElementById('videoTableBody');
    const rows = Array.from(tableBody.querySelectorAll('.video-row'));

    if (!sortValue) {
        rows.sort((a, b) => parseInt(a.getAttribute('data-index')) - parseInt(b.getAttribute('data-index')));
    } else {
        rows.sort((a, b) => {
            let valA = 0; let valB = 0;
            
            if (sortValue.startsWith('views')) {
                valA = parseInt(a.getAttribute('data-views')) || 0;
                valB = parseInt(b.getAttribute('data-views')) || 0;
            } else if (sortValue.startsWith('likes')) {
                valA = parseInt(a.getAttribute('data-likes')) || 0;
                valB = parseInt(b.getAttribute('data-likes')) || 0;
            }
            return sortValue.endsWith('desc') ? valB - valA : valA - valB;
        });
    }
    rows.forEach(row => tableBody.appendChild(row));
}

function filterDashboardClientSide() {
    const filterMerek = document.getElementById('merek_filter').value;
    const filterProduk = document.getElementById('produk_filter').value;
    
    const searchInput = document.getElementById('search_filter');
    const querySearch = searchInput ? searchInput.value.toLowerCase().trim() : "";
    
    const videoRows = document.getElementsByClassName('video-row');
    const emptyRow = document.getElementById('jsVideoEmptyRow');
    const btnReset = document.getElementById('btnResetFilter');
    let visibleVideoCount = 0;

    for (let i = 0; i < videoRows.length; i++) {
        const row = videoRows[i];
        
        const rowMerekId = row.getAttribute('data-merek-id');
        const rowProdukId = row.getAttribute('data-produk-id');
        const rowHook = row.getAttribute('data-hook') || '';
        const rowCta = row.getAttribute('data-cta') || '';
        const rowSearchText = row.getAttribute('data-search-text') || '';

        row.style.transition = '';
        row.style.transitionDelay = '';

        const matchMerek = (filterMerek === "" || rowMerekId === filterMerek);
        const matchProduk = (filterProduk === "" || rowProdukId === filterProduk);
        const matchSearch = (querySearch === "" || rowSearchText.includes(querySearch));
        const matchHook = (activeHookFilter === "" || rowHook === activeHookFilter);
        const matchCta = (activeCtaFilter === "" || rowCta === activeCtaFilter);

        if (matchMerek && matchProduk && matchSearch && matchHook && matchCta) {
            row.classList.remove('hidden');
            visibleVideoCount++;
        } else {
            row.classList.add('hidden');
        }
    }

    if (visibleVideoCount === 0 && videoRows.length > 0) {
        if (emptyRow) emptyRow.classList.remove('hidden');
    } else {
        if (emptyRow) emptyRow.classList.add('hidden');
    }

    if (filterMerek !== "" || filterProduk !== "" || querySearch !== "" || activeHookFilter !== "" || activeCtaFilter !== "") {
        if (btnReset) btnReset.classList.remove('hidden');
    } else {
        if (btnReset) btnReset.classList.add('hidden');
    }
}

function resetDashboardFilter() {
    document.getElementById('merek_filter').value = "";
    document.getElementById('produk_filter').value = "";
    
    const searchInput = document.getElementById('search_filter');
    if (searchInput) searchInput.value = "";
    
    activeHookFilter = "";
    activeCtaFilter = "";

    document.getElementById('sort_views_filter').value = "";
    document.getElementById('sort_likes_filter').value = "";
    
    triggerAnimationFilter();
}
</script>
@endsection