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

        <div class="border-b border-gray-200 pb-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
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
            <span class="px-3 py-1 bg-indigo-50 text-indigo-700 text-xs font-bold rounded-lg border border-indigo-100 w-fit">
                🎯 Campaign Active Workspace
            </span>
        </div>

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
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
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
                        <p class="text-[11px] text-gray-400 mt-1">Selesaikan target konten pada <span class="font-bold text-gray-600">{{ $totalMerek }} Merek</span> pilihan Anda.</p>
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
                
                <h3 class="font-bold text-gray-800 text-sm tracking-tight">
                    @if($isAdmin)
                        📈 Akumulasi Distribusi Video Konten per Merek (Global Seluruh Affiliator)
                    @else
                        📈 Distribusi Video Konten Saya per Merek
                    @endif
                </h3>

                <div class="space-y-3">
                    @foreach($topBrands as $brand)
                        @php 
                            $percentage = $maxVideos > 0 ? ($brand->total_videos / $maxVideos) * 100 : 0;
                        @endphp
                        <div>
                            <div class="flex justify-between text-xs font-medium text-gray-600 mb-1">
                                <span>{{ $brand->nama_merek }}</span>
                                <span class="font-bold text-indigo-600">{{ $brand->total_videos }} Konten</span>
                            </div>
                            <div class="w-full bg-gray-100 h-2 rounded-full overflow-hidden">
                                <div class="bg-indigo-600 h-2 rounded-full transition-all duration-500" style="width: {{ $percentage }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif

        <div class="grid grid-cols-1 gap-8">
            
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col justify-between">
                <div>
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="font-bold text-gray-800 text-lg">
                            {{ $isAdmin ? 'All Affiliators Submissions' : 'My Submitted Videos' }}
                        </h3>
                        <span class="text-xs font-semibold text-gray-400">Project Workspace</span>
                    </div>
                    
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-gray-100 text-xs font-semibold text-gray-400 uppercase tracking-wider">
                                    @if($isAdmin)
                                        <th class="pb-3 pr-4">Affiliator</th>
                                    @endif
                                    <th class="pb-3">Merek / Produk</th>
                                    @if($isAdmin)
                                        <th class="pb-3 pr-4">Contact</th>
                                    @endif
                                    <th class="pb-3 text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50 text-sm text-gray-600">
                                @forelse($dataVideo as $video)
                                <tr>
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

                                    @if($isAdmin)
                                        <td class="py-4 pr-4 whitespace-nowrap">
                                            @if(!empty($video->contact))
                                                @php
                                                    $cleanPhone = preg_replace('/[^0-9]/', '', $video->contact);
                                                    
                                                    if (str_starts_with($cleanPhone, '0')) {
                                                        $cleanPhone = '62' . substr($cleanPhone, 1);
                                                    }
                                                @endphp
                                                
                                                <a href="https://wa.me/{{ $cleanPhone }}" 
                                                target="_blank" 
                                                class="inline-flex items-center gap-1.5 px-3 py-1 bg-emerald-50 text-emerald-700 hover:bg-emerald-100 rounded-lg text-xs font-medium transition group"
                                                title="Chat WhatsApp {{ $video->nama_affiliator }}">
                                                    <span>Hubungi</span>
                                                    <svg class="w-3.5 h-3.5 text-emerald-500 group-hover:scale-110 transition-transform" fill="currentColor" viewBox="0 0 24 24">
                                                        <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.513 2.266 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.713-1.455L0 24zm6.59-4.846c1.642.974 3.479 1.489 5.353 1.491 5.434 0 9.853-4.386 9.856-9.774.001-2.61-1.011-5.064-2.85-6.906C17.118 2.122 14.654.912 12.01.912c-5.436 0-9.854 4.387-9.858 9.777-.001 1.884.5 3.718 1.45 5.334L2.594 21.43l5.526-1.432z"/>
                                                    </svg>
                                                </a>
                                            @else
                                                <span class="text-xs text-gray-400 italic">No Contact</span>
                                            @endif
                                        </td>
                                    @endif

                                    <td class="py-4 text-right whitespace-nowrap">
                                        <a href="{{ $video->link_video }}" target="_blank" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-[#003da5] text-white text-xs font-medium rounded-full hover:bg-[#002060] transition">
                                            Watch Video
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="{{ $isAdmin ? 4 : 2 }}" class="text-center py-8 text-xs text-gray-400">
                                        {{ $isAdmin ? 'Belum ada tautan video submission yang masuk dari affiliator manapun.' : 'Anda belum mengunggah tautan video submission untuk campaign ini.' }}
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </main>
</div>
@endsection