@extends('app')

@section('content')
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
            
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 lg:col-span-2 flex flex-col justify-between">
                <div>
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="font-bold text-gray-800 text-lg">Recent Uploaded Videos</h3>
                        <button class="text-xs font-semibold text-[#003da5] hover:underline">View All</button>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-gray-100 text-xs font-semibold text-gray-400 uppercase tracking-wider">
                                    <th class="pb-3">Affiliator Handlers</th>
                                    <th class="pb-3">Merek / Produk</th>
                                    <th class="pb-3 pr-4">Contact</th>
                                    <th class="pb-3 text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50 text-sm text-gray-600" id="videoTableBody">
                                @forelse($dataVideo as $video)
                                <tr class="video-row hover:bg-gray-50/50 transition" data-merek-id="{{ $video->id_merek ?? '' }}">
                                    <td class="py-4 whitespace-nowrap">
                                        <div class="font-semibold text-gray-800">{{ $video->affiliator_name ?? 'N/A' }}</div>
                                    </td>
                                    <td class="py-4">
                                        <span class="px-2 py-0.5 text-xs font-medium bg-blue-50 text-blue-700 rounded-md">
                                            {{ $video->nama_merek }}
                                        </span>
                                        <div class="text-xs text-gray-500 mt-1">{{ $video->nama_produk }}</div>
                                    </td>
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
                                    <td class="py-4 text-right whitespace-nowrap">
                                        <a href="{{ $video->link_video }}" target="_blank" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-[#003da5] text-white text-xs font-medium rounded-full hover:bg-[#002060] transition">
                                            Watch Video
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center py-8 text-xs text-gray-400 italic">
                                        Belum ada data video.
                                    </td>
                                </tr>
                                @endforelse

                                <tr id="jsVideoEmptyRow" class="hidden">
                                    <td colspan="4" class="text-center py-8 text-xs text-gray-400 italic">
                                        Tidak ditemukan rekaman video submission untuk merek ini.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col justify-between">
                <div>
                    <div class="mb-6">
                        <h3 class="font-bold text-gray-800 text-lg">Top Brand Content (Global)</h3>
                        <p class="text-xs text-gray-400 mt-0.5">Peringkat produktivitas video submission lintas brand mitra.</p>
                    </div>

                    <div class="space-y-4" id="brandProgressContainer">
                        @forelse($topBrands as $brand)
                            @php
                                $percentage = $maxVideos > 0 ? round(($brand->total_videos / $maxVideos) * 100) : 0;
                            @endphp
                            <div class="brand-progress-item" data-merek-id="{{ $brand->id }}">
                                <div class="flex justify-between text-sm mb-1.5">
                                    <span class="font-medium text-gray-700">{{ $brand->nama_merek }}</span>
                                    <span class="font-semibold text-gray-500">{{ number_format($brand->total_videos) }} Videos</span>
                                </div>
                                <div class="w-full bg-gray-100 h-2 rounded-full">
                                    <div class="bg-[#003da5] h-2 rounded-full transition-all duration-500" style="width: {{ $percentage }}%"></div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-8 text-xs text-gray-400 border border-dashed border-gray-200 rounded-xl">
                                Belum ada rekaman data video yang masuk ke sistem server.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

        </div>
    </main>
</div>
<script>
function filterDashboardClientSide() {
    const selectedMerekId = document.getElementById('merek_filter').value;
    
    // ============================================
    // 1. FILTERING RECENT VIDEOS TABLE
    // ============================================
    const videoRows = document.getElementsByClassName('video-row');
    const emptyRow = document.getElementById('jsVideoEmptyRow');
    let visibleVideoCount = 0;

    for (let i = 0; i < videoRows.length; i++) {
        const row = videoRows[i];
        const rowMerekId = row.getAttribute('data-merek-id');

        if (selectedMerekId === "" || rowMerekId === selectedMerekId) {
            row.classList.remove('hidden');
            visibleVideoCount++;
        } else {
            row.classList.add('hidden');
        }
    }

    // Tampilkan pesan kosong jika tidak ada baris video yang cocok
    if (visibleVideoCount === 0 && videoRows.length > 0) {
        if (emptyRow) emptyRow.classList.remove('hidden');
    } else {
        if (emptyRow) emptyRow.classList.add('hidden');
    }

    // ============================================
    // 2. FILTERING TOP BRAND PROGRESS BARS
    // ============================================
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