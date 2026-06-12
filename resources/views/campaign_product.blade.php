@extends('app')

@section('content')
<div class="min-h-screen bg-gray-50 flex flex-col">

    @include('navbar')

    <main class="flex-1 max-w-5xl w-full mx-auto p-4 sm:p-6 lg:p-8 space-y-6">
        
        <div class="flex items-center gap-2 text-sm text-gray-500">
            <a href="{{ route('dashboard') }}" class="hover:text-indigo-600 font-medium">Dashboard Utama</a>
            <span>/</span>
            <a href="{{ route('affiliator.campaign.detail', $campaign->id) }}" class="hover:text-indigo-600 font-medium">{{ $campaign->nama_campaign }}</a>
            <span>/</span>
            <span class="text-gray-800 font-semibold">Daftar Produk</span>
        </div>

        <div class="border-b border-gray-200 pb-4">
            <h2 class="text-2xl font-bold text-gray-900 tracking-tight">Produk Campaign</h2>
            <p class="text-sm text-gray-500 mt-1">
                {{ $isAdmin ? 'Daftar keseluruhan produk master pada campaign ini.' : 'Pilih salah satu produk di bawah ini untuk melihat detail submisi video Anda.' }}
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @forelse($campaign->produk_array as $item)
                @php
                    $prod = collect($products)->firstWhere('id', $item['id_produk']);
                @endphp
                
                @if($prod)
                    @if($isAdmin)
                        <a href="{{ route('affiliator.campaign.products.detail.admin', ['id' => $campaign->id, 'id_produk' => $prod->id]) }}" 
                           class="p-5 bg-white border border-gray-100 rounded-2xl shadow-xs hover:border-indigo-500 hover:shadow-md transition flex items-center justify-between group">
                            <div>
                                <span class="px-2 py-0.5 bg-blue-50 text-blue-700 text-[10px] font-bold rounded-md uppercase border border-blue-100">
                                    {{ $prod->nama_merek ?? 'Merek' }}
                                </span>
                                <h4 class="font-bold text-gray-800 text-base mt-2 group-hover:text-indigo-600 transition">{{ $prod->nama_produk }}</h4>
                                <p class="text-xs text-gray-400 mt-1">Klik untuk memonitoring submisi video affiliator</p>
                            </div>
                            
                            <div class="p-2 rounded-xl bg-gray-50 text-gray-400 group-hover:bg-indigo-50 group-hover:text-indigo-600 transition shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </div>
                        </a>
                    @else
                        <a href="{{ route('affiliator.campaign.products.detail', ['id' => $campaign->id, 'id_produk' => $prod->id]) }}" 
                           class="p-5 bg-white border border-gray-100 rounded-2xl shadow-xs hover:border-indigo-500 hover:shadow-md transition flex items-center justify-between group">
                            <div>
                                <span class="px-2 py-0.5 bg-blue-50 text-blue-700 text-[10px] font-bold rounded-md uppercase border border-blue-100">
                                    {{ $prod->nama_merek ?? 'Merek' }}
                                </span>
                                <h4 class="font-bold text-gray-800 text-base mt-2 group-hover:text-indigo-600 transition">{{ $prod->nama_produk }}</h4>
                                <p class="text-xs text-gray-400 mt-1">Klik untuk melihat detail video & submit link</p>
                            </div>
                            
                            <div class="p-2 rounded-xl bg-gray-50 text-gray-400 group-hover:bg-indigo-50 group-hover:text-indigo-600 transition shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </div>
                        </a>
                    @endif
                @endif
            @empty
                <div class="col-span-1 md:col-span-2 text-center py-12 bg-white rounded-2xl border border-gray-100 p-6">
                    <span class="text-3xl block">📦</span>
                    <h3 class="text-sm font-bold text-gray-700 mt-2">Tidak Ada Produk Terpilih</h3>
                    <p class="text-xs text-gray-400 mt-1">Belum ada daftar produk yang disetujui atau dipilih untuk program workspace Anda.</p>
                </div>
            @endforelse
        </div>

    </main>
</div>
@endsection