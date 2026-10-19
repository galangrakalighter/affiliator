@extends('app')

@section('content')
<style>
    /* Base fade-in utilitas */
    .animate-fade-in {
        animation: fadeIn 0.35s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(6px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

<div class="min-h-screen bg-gray-50 flex flex-col">

    @include('navbar')

    <main class="flex-1 max-w-7xl w-full mx-auto p-4 sm:p-6 lg:p-8 space-y-8 overflow-y-auto">
        
        <div class="border-b border-gray-200 pb-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-900 tracking-tight">Dashboard Overview</h2>
                <p class="text-sm text-gray-500 mt-1">Real-time statistics of brand products and campaign performance rules.</p>
            </div>

            <div class="w-full sm:w-64 shrink-0">
                <label for="merek_filter" class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1.5">Saring Berdasarkan Merek</label>
                <select id="merek_filter" onchange="filterDashboardClientSide()" class="w-full px-3 py-2 text-xs rounded-xl bg-white border border-gray-200 focus:outline-none focus:border-blue-500 text-gray-700 shadow-sm transition cursor-pointer font-medium">
                    <option value="">Semua Merek Mitra</option>
                    @foreach($allMerek as $brandOpts)
                        <option value="{{ $brandOpts->id }}">{{ $brandOpts->nama_merek }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Total Merek</p>
                    <h3 class="text-3xl font-bold text-gray-800 mt-2">{{ $totalMerek }}</h3>
                </div>
                <div class="p-3 rounded-xl bg-blue-50 text-[#003da5]">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2v-4z"></path></svg>
                </div>
            </div>
            
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Total Produk</p>
                    <h3 class="text-3xl font-bold text-gray-800 mt-2">{{ $totalProduk }}</h3>
                </div>
                <div class="p-3 rounded-xl bg-indigo-50 text-indigo-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                </div>
            </div>
            
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Affiliator Terdaftar</p>
                    <h3 class="text-3xl font-bold text-gray-800 mt-2">{{ $totalAffiliator }}</h3>
                </div>
                <div class="p-3 rounded-xl bg-emerald-50 text-emerald-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
            </div>
            
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Video Diunggah</p>
                    <h3 class="text-3xl font-bold text-gray-800 mt-2">{{ $totalVideo }}</h3>
                </div>
                <div class="p-3 rounded-xl bg-amber-50 text-amber-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6 lg:col-span-2 overflow-hidden">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                    <div>
                        <h3 class="font-bold text-gray-900 text-lg">Recent Uploaded Videos</h3>
                        <p class="text-xs text-gray-400 mt-0.5">Pantau kiriman konten terbaru dari affiliator.</p>
                    </div>
                    <button class="w-fit text-xs font-semibold text-[#003da5] bg-blue-50 px-4 py-2 rounded-full hover:bg-blue-100 transition-colors self-start sm:self-center">View All</button>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mb-5 p-3 bg-gray-50 rounded-2xl border border-gray-100">
                    <div>
                        <label for="search_hook" class="block text-[9px] font-bold text-gray-400 uppercase tracking-wider mb-1">Cari Hook</label>
                        <input type="text" id="search_hook" oninput="filterTableByContentAndMetrics()" placeholder="Ketik kata kunci hook..." class="w-full px-3 py-1.5 text-xs rounded-lg bg-white border border-gray-200 focus:outline-none focus:border-blue-500 text-gray-700 shadow-sm transition">
                    </div>
                    <div>
                        <label for="search_cta" class="block text-[9px] font-bold text-gray-400 uppercase tracking-wider mb-1">Cari CTA</label>
                        <input type="text" id="search_cta" oninput="filterTableByContentAndMetrics()" placeholder="Ketik kata kunci cta..." class="w-full px-3 py-1.5 text-xs rounded-lg bg-white border border-gray-200 focus:outline-none focus:border-blue-500 text-gray-700 shadow-sm transition">
                    </div>
                    <div>
                        <label for="sort_views" class="block text-[9px] font-bold text-gray-400 uppercase tracking-wider mb-1">Urutkan Tayangan (Views)</label>
                        <select id="sort_views" onchange="sortTableByViews()" class="w-full px-2.5 py-1.5 text-xs rounded-lg bg-white border border-gray-200 focus:outline-none focus:border-blue-500 text-gray-700 shadow-sm transition cursor-pointer font-medium">
                            <option value="latest">Terbaru di-Upload</option>
                            <option value="views_desc">Views: Tertinggi Ke Terendah</option>
                            <option value="views_asc">Views: Terendah Ke Tertinggi</option>
                        </select>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left table-auto">
                        <thead>
                            <tr class="text-[10px] font-bold text-gray-400 uppercase tracking-widest border-b border-gray-100">
                                <th class="pb-3">Affiliator</th>
                                <th class="pb-3">Produk</th>
                                <th class="pb-3">Angle Konten (Hook / CTA)</th>
                                <th class="pb-3">Contact</th>
                                <th class="pb-3">Traffic Metrics</th>
                                <th class="pb-3 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50 text-sm text-gray-600" id="videoTableBody">
                            @forelse($dataVideo as $index => $video)
                            @php 
                                $traffic = json_decode($video->trafic, true); 
                                $views = $traffic['views'] ?? 0;
                                $likes = $traffic['likes'] ?? 0;
                            @endphp
                            
                            <tr class="video-row hover:bg-blue-50/30 transition-all duration-300 group origin-left" 
                                data-index="{{ $index }}" 
                                data-merek-id="{{ $video->id_merek }}" 
                                data-views="{{ $views }}" 
                                data-likes="{{ $likes }}"
                                data-hook="{{ strtolower($video->hook ?? '') }}"
                                data-cta="{{ strtolower($video->cta ?? '') }}">
                                
                                <td class="py-4 font-semibold text-gray-900 align-top whitespace-nowrap">
                                    {{ $video->affiliator_name ?? 'N/A' }}
                                </td>
                                
                                <td class="py-4 align-top max-w-[180px]">
                                    <div class="font-medium text-gray-800 truncate" title="{{ $video->nama_produk }}">{{ $video->nama_produk }}</div>
                                    <span class="inline-block text-[10px] font-bold text-blue-600 bg-blue-50 px-1.5 py-0.5 rounded mt-1">{{ $video->nama_merek }}</span>
                                </td>

                                <td class="py-4 align-top max-w-[220px]">
                                    <div class="space-y-1.5">
                                        @if(!empty($video->hook))
                                            <div class="text-xs text-gray-600 bg-gray-50 p-1.5 rounded border border-gray-100/70" title="Hook Konten Lengkap: {{ $video->hook }}">
                                                <span class="text-[10px] font-bold text-amber-600 uppercase tracking-wider block mb-0.5">🪝 Hook</span>
                                                <span class="italic">"{{ Str::limit($video->hook, 45) }}"</span>
                                            </div>
                                        @else
                                            <div class="text-[11px] text-gray-300 italic">- No Hook -</div>
                                        @endif

                                        @if(!empty($video->cta))
                                            <div class="text-xs text-gray-600 bg-gray-50 p-1.5 rounded border border-gray-100/70" title="CTA Lengkap: {{ $video->cta }}">
                                                <span class="text-[10px] font-bold text-indigo-600 uppercase tracking-wider block mb-0.5">📢 CTA</span>
                                                <span class="italic">"{{ Str::limit($video->cta, 45) }}"</span>
                                            </div>
                                        @else
                                            <div class="text-[11px] text-gray-300 italic">- No CTA -</div>
                                        @endif
                                    </div>
                                </td>
                                
                                <td class="py-4 align-top whitespace-nowrap">
                                    @if(!empty($video->contact))
                                        @php
                                            $cleanPhone = preg_replace('/[^0-9]/', '', $video->contact);
                                            if (str_starts_with($cleanPhone, '0')) {
                                                $cleanPhone = '62' . substr($cleanPhone, 1);
                                            }
                                        @endphp
                                        <a href="https://wa.me/{{ $cleanPhone }}" target="_blank" class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-emerald-50 text-emerald-700 hover:bg-emerald-100 rounded-lg text-xs font-medium transition group">
                                            <span>Hubungi</span>
                                            <svg class="w-3.5 h-3.5 text-emerald-500 group-hover:scale-110 transition-transform" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.513 2.266 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.713-1.455L0 24zm6.59-4.846c1.642.974 3.479 1.489 5.353 1.491 5.434 0 9.853-4.386 9.856-9.774.001-2.61-1.011-5.064-2.85-6.906C17.118 2.122 14.654.912 12.01.912c-5.436 0-9.854 4.387-9.858 9.777-.001 1.884.5 3.718 1.45 5.334L2.594 21.43l5.526-1.432z"/>
                                            </svg>
                                        </a>
                                    @else
                                        <span class="text-xs text-gray-300 italic">No contact</span>
                                    @endif
                                </td>
                                
                                <td class="py-4 align-top">
                                    @if($traffic)
                                        <div class="grid grid-cols-2 gap-x-3 gap-y-1 text-[10px] min-w-[130px]">
                                            <div class="flex items-center gap-1 text-gray-600">
                                                <span class="text-pink-500 font-bold">Like:</span> {{ number_format($likes) }}
                                            </div>
                                            <div class="flex items-center gap-1 text-gray-600">
                                                <span class="text-blue-500 font-bold">Com:</span> {{ number_format($traffic['comments'] ?? 0) }}
                                            </div>
                                            <div class="flex items-center gap-1 text-gray-600">
                                                <span class="text-green-500 font-bold">Shr:</span> {{ number_format($traffic['shares'] ?? 0) }}
                                            </div>
                                            <div class="flex items-center gap-1 text-gray-600">
                                                <span class="text-amber-500 font-bold">View:</span> {{ number_format($views) }}
                                            </div>
                                        </div>
                                        <div class="mt-1.5">
                                            <span class="text-[9px] font-bold text-indigo-700 bg-indigo-50 px-1.5 py-0.5 rounded-full tracking-wide">
                                                ER: {{ $traffic['engagement_rate'] ?? '0%' }}
                                            </span>
                                        </div>
                                    @else
                                        <span class="text-[10px] text-gray-300 italic">No data</span>
                                    @endif
                                </td>
                                
                                <td class="py-4 text-right align-top whitespace-nowrap">
                                    <a href="{{ $video->link_video }}" target="_blank" class="inline-block px-2.5 py-1.5 bg-gray-900 text-white text-[10px] font-bold rounded-lg hover:bg-black transition-all">
                                        WATCH
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr id="jsVideoLaravelEmptyRow"><td colspan="6" class="py-8 text-center text-xs text-gray-400">Belum ada data video.</td></tr>
                            @endforelse
                            
                            <tr id="jsVideoEmptyRow" class="hidden">
                                <td colspan="6" class="py-8 text-center text-xs text-gray-400">Belum ada data video yang cocok dengan filter.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6 flex flex-col">
                <div class="mb-6">
                    <h3 class="font-bold text-gray-900 text-lg">Top Brand Content</h3>
                    <p class="text-xs text-gray-400 mt-1">Produktivitas per merek.</p>
                </div>

                <div class="space-y-5">
                    @foreach($topBrands as $brand)
                    @php $percentage = $maxVideos > 0 ? round(($brand->total_videos / $maxVideos) * 100) : 0; @endphp
                    <div class="group cursor-pointer brand-progress-item" data-merek-id="{{ $brand->merek_id ?? '' }}" onclick="selectBrandFromProgress('{{ $brand->merek_id ?? '' }}')">
                        <div class="flex justify-between text-xs mb-2">
                            <span class="font-bold text-gray-700 group-hover:text-[#003da5] transition-colors">{{ $brand->nama_merek }}</span>
                            <span class="text-gray-400 font-medium">{{ $brand->total_videos }} Vids</span>
                        </div>
                        <div class="w-full bg-gray-100 h-1.5 rounded-full overflow-hidden">
                            <div class="bg-[#003da5] h-full rounded-full transition-all duration-700 group-hover:scale-x-105 origin-left" style="width: {{ $percentage }}%"></div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </main>
</div>

<script>
function filterTableByContentAndMetrics() {
    const selectedMerekId = document.getElementById('merek_filter').value;
    const hookQuery = document.getElementById('search_hook').value.toLowerCase().trim();
    const ctaQuery = document.getElementById('search_cta').value.toLowerCase().trim();
    
    const videoRows = document.getElementsByClassName('video-row');
    const emptyRow = document.getElementById('jsVideoEmptyRow');
    const laravelEmptyRow = document.getElementById('jsVideoLaravelEmptyRow');
    let visibleVideoCount = 0;

    for (let i = 0; i < videoRows.length; i++) {
        const row = videoRows[i];
        const rowMerekId = row.getAttribute('data-merek-id');
        const rowHook = row.getAttribute('data-hook') || '';
        const rowCta = row.getAttribute('data-cta') || '';

        const matchMerek = (selectedMerekId === "" || rowMerekId === selectedMerekId);
        const matchHook = (hookQuery === "" || rowHook.includes(hookQuery));
        const matchCta = (ctaQuery === "" || rowCta.includes(ctaQuery));

        if (matchMerek && matchHook && matchCta) {
            if (row.classList.contains('hidden')) {
                row.classList.remove('hidden');
                row.classList.add('animate-fade-in');
                setTimeout(() => row.classList.remove('animate-fade-in'), 350);
            }
            visibleVideoCount++;
        } else {
            row.classList.add('hidden');
        }
    }

    // Toggle Tampilan Empty State
    if (visibleVideoCount === 0 && videoRows.length > 0) {
        if (emptyRow) {
            emptyRow.classList.remove('hidden');
            emptyRow.classList.add('animate-fade-in');
        }
    } else {
        if (emptyRow) emptyRow.classList.add('hidden');
    }
    if (laravelEmptyRow) {
        if (visibleVideoCount > 0) laravelEmptyRow.classList.add('hidden');
    }
}

function sortTableByViews() {
    const sortType = document.getElementById('sort_views').value;
    const tableBody = document.getElementById('videoTableBody');
    const videoRows = Array.from(tableBody.getElementsByClassName('video-row'));
    const emptyRow = document.getElementById('jsVideoEmptyRow');

    // Berikan efek redup & mengecil sejenak (Out-phase) menggunakan utility kelas Tailwind
    videoRows.forEach(row => {
        row.classList.add('opacity-30', 'scale-[0.99]');
    });

    setTimeout(() => {
        videoRows.sort((rowA, rowB) => {
            if (sortType === 'latest') {
                return parseInt(rowB.getAttribute('data-index')) - parseInt(rowA.getAttribute('data-index'));
            }
            
            const viewsA = parseInt(rowA.getAttribute('data-views')) || 0;
            const viewsB = parseInt(rowB.getAttribute('data-views')) || 0;

            if (sortType === 'views_desc') return viewsB - viewsA;
            if (sortType === 'views_asc') return viewsA - viewsB;
        });

        // Pasang kembali baris baru ke DOM dengan animasi masuk
        videoRows.forEach(row => {
            tableBody.appendChild(row);
            row.classList.remove('opacity-30', 'scale-[0.99]');
            row.classList.add('animate-fade-in');
            setTimeout(() => row.classList.remove('animate-fade-in'), 350);
        });
        
        if (emptyRow) tableBody.appendChild(emptyRow);
    }, 150);
}

function selectBrandFromProgress(merekId) {
    const filterSelect = document.getElementById('merek_filter');
    if (!filterSelect) return;

    filterSelect.value = merekId;
    const videoRows = Array.from(document.getElementsByClassName('video-row'));
    
    // --- TAHAP 1: ANIMASI KELUAR (EXIT OUT-FADE KIRI) ---
    videoRows.forEach(row => {
        if (!row.classList.contains('hidden')) {
            row.classList.add('-translate-x-8', 'opacity-0', 'scale-95');
        }
    });

    // Tunggu animasi keluar rampung, baru jalankan penataan DOM ulang
    setTimeout(() => {
        filterDashboardClientSide();
        
        // --- TAHAP 2: ANIMASI MASUK BERURUTAN (STAGGERED ENTRY) ---
        let visibleIndex = 0;
        videoRows.forEach(row => {
            if (!row.classList.contains('hidden')) {
                // Gunakan inline styles sementara untuk konfigurasi transisi staggered dynamic
                row.style.transition = 'none';
                row.classList.add('translate-x-8', 'opacity-0', 'scale-95');
                row.classList.remove('-translate-x-8');
                
                void row.offsetHeight; // Force reflow browser
                
                const delay = visibleIndex * 60; // 60ms staggered interval
                row.style.transition = `all 400ms cubic-bezier(0.34, 1.56, 0.64, 1)`;
                row.style.transitionDelay = `${delay}ms`;
                
                row.classList.remove('translate-x-8', 'opacity-0', 'scale-95');
                
                // Bersihkan kembali inline style transisi setelah durasi selesai agar hover CSS normal bekerja
                setTimeout(() => {
                    row.style.transition = '';
                    row.style.transitionDelay = '';
                }, delay + 400);

                visibleIndex++;
            }
        });
    }, 200);
}

function filterDashboardClientSide() {
    filterTableByContentAndMetrics();

    // Saring visual progress bar di samping kanan
    const selectedMerekId = document.getElementById('merek_filter').value;
    const progressItems = document.getElementsByClassName('brand-progress-item');
    for (let k = 0; k < progressItems.length; k++) {
        const item = progressItems[k];
        const itemMerekId = item.getAttribute('data-merek-id');
        
        if (selectedMerekId === "" || itemMerekId === selectedMerekId) {
            item.classList.remove('hidden');
        } else {
            item.classList.add('hidden');
        }
    }
}
</script>
@endsection