@extends('app') {{-- Sesuaikan dengan nama master layout admin Anda --}}

@section('content')
<div class="p-6 max-w-7xl mx-auto space-y-8 text-[#111827]">
    
    <div class="flex flex-col gap-1 border-b border-gray-200 pb-5">
        <a href="{{ route('campaign.index') }}" class="inline-flex items-center text-xs font-bold text-gray-500 hover:text-gray-700 transition mb-1">
            ← Kembali ke Dashboard
        </a>
        <h1 class="text-2xl font-black tracking-tight">
            Analisis Performa Konten Campaign
        </h1>
        <p class="text-xs text-gray-500 font-medium">
            Membedah kombinasi Hook dan CTA terbaik berdasarkan performa traffic video.
        </p>
    </div>

    @foreach($hasil_analisis_produk as $analisis)
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
            
            <div class="px-6 py-4 bg-gray-50 border-b border-gray-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div class="flex items-center gap-2.5">
                    <span class="p-2 bg-[#003da5]/10 text-[#003da5] rounded-xl font-bold text-sm">📦</span>
                    <h2 class="text-lg font-black text-slate-800 tracking-tight">
                        Produk: <span class="text-[#003da5]">{{ $analisis['nama_produk'] }}</span>
                    </h2>
                </div>
                
                <div>
                    @if($analisis['status'] === 'tersedia')
                        <span class="px-2.5 py-1 bg-emerald-50 text-emerald-700 text-xs font-bold rounded-lg border border-emerald-200 tracking-wide uppercase">
                            Data Teranalisis
                        </span>
                    @else
                        <span class="px-2.5 py-1 bg-amber-50 text-amber-700 text-xs font-bold rounded-lg border border-amber-200 tracking-wide uppercase">
                            Belum Ada Konten
                        </span>
                    @endif
                </div>
            </div>

            <div class="p-6">
                
                @if($analisis['status'] === 'kosong')
                    <div class="p-5 bg-amber-50/60 border border-amber-100 rounded-xl flex items-start gap-3.5">
                        <div class="p-1.5 bg-amber-600 text-white rounded-lg shrink-0 mt-0.5 shadow-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                        </div>
                        <div class="space-y-1">
                            <h4 class="text-sm font-black text-amber-900 uppercase tracking-wider">Informasi Campaign</h4>
                            <p class="text-sm text-amber-800 leading-relaxed font-medium">
                                {{ $analisis['pesan'] }}
                            </p>
                        </div>
                    </div>

                @else
                    <div class="space-y-6">
                        
                        <div class="p-4 bg-blue-50 border border-blue-100 rounded-xl flex items-start gap-3.5">
                            <div class="p-1.5 bg-blue-600 text-white rounded-lg shrink-0 mt-0.5 shadow-sm">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                                </svg>
                            </div>
                            <div class="space-y-0.5">
                                <h4 class="text-xs font-black text-blue-900 uppercase tracking-wider">Saran Strategis Konten</h4>
                                <p class="text-sm text-slate-700 leading-relaxed font-medium">
                                    {{ $analisis['saran_strategis'] }}
                                </p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-2">
                            
                            <div class="bg-white border border-emerald-100 rounded-xl p-5 shadow-sm relative overflow-hidden flex flex-col justify-between hover:border-emerald-200 transition">
                                <div class="absolute top-0 right-0 bg-emerald-500 text-white px-3.5 py-0.5 text-[9px] font-black uppercase rounded-bl-lg tracking-wider shadow-sm">
                                    WINNER FORMULA
                                </div>
                                
                                <div class="space-y-4">
                                    <span class="inline-block text-[10px] font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded uppercase tracking-wider">
                                        Performa Tertinggi
                                    </span>
                                    
                                    <div class="grid grid-cols-2 gap-2 text-xs">
                                        <div class="p-2 bg-amber-50/70 border border-amber-100 rounded-lg">
                                            <span class="block text-[9px] font-bold text-amber-700 uppercase tracking-wide mb-0.5">🪝 HOOK</span>
                                            <span class="font-black text-amber-900">{{ $analisis['rekomendasi_terbaik']['hook'] }}</span>
                                        </div>
                                        <div class="p-2 bg-blue-50/70 border border-blue-100 rounded-lg">
                                            <span class="block text-[9px] font-bold text-blue-700 uppercase tracking-wide mb-0.5">📢 CTA</span>
                                            <span class="font-black text-blue-900">{{ $analisis['rekomendasi_terbaik']['cta'] }}</span>
                                        </div>
                                    </div>

                                    <p class="text-xs text-gray-600 font-medium leading-relaxed">
                                        {!! str_replace('**', '', $analisis['rekomendasi_terbaik']['kesimpulan']) !!}
                                    </p>
                                </div>

                                <div class="pt-4 mt-5 border-t border-gray-100 flex items-center justify-between">
                                    <a href="{{ $analisis['video_terbanyak']->link_video }}" target="_blank" class="text-xs font-black text-emerald-600 hover:underline inline-flex items-center gap-1">
                                        Tonton Video Kreator ↗
                                    </a>
                                </div>
                            </div>

                            <div class="bg-white border border-rose-100 rounded-xl p-5 shadow-sm relative overflow-hidden flex flex-col justify-between hover:border-rose-200 transition">
                                <div class="absolute top-0 right-0 bg-rose-500 text-white px-3.5 py-0.5 text-[9px] font-black uppercase rounded-bl-lg tracking-wider shadow-sm">
                                    EVALUATION
                                </div>
                                
                                <div class="space-y-4">
                                    <span class="inline-block text-[10px] font-bold text-rose-600 bg-rose-50 px-2 py-0.5 rounded uppercase tracking-wider">
                                        Performa Terendah
                                    </span>
                                    
                                    <div class="grid grid-cols-2 gap-2 text-xs">
                                        <div class="p-2 bg-gray-50 border border-gray-200 rounded-lg">
                                            <span class="block text-[9px] font-bold text-gray-500 uppercase tracking-wide mb-0.5">🪝 HOOK</span>
                                            <span class="font-black text-gray-700">{{ $analisis['evaluasi_terburuk']['hook'] }}</span>
                                        </div>
                                        <div class="p-2 bg-gray-50 border border-gray-200 rounded-lg">
                                            <span class="block text-[9px] font-bold text-gray-500 uppercase tracking-wide mb-0.5">📢 CTA</span>
                                            <span class="font-black text-gray-700">{{ $analisis['evaluasi_terburuk']['cta'] }}</span>
                                        </div>
                                    </div>

                                    <p class="text-xs text-gray-600 font-medium leading-relaxed">
                                        {!! str_replace('**', '', $analisis['evaluasi_terburuk']['kesimpulan']) !!}
                                    </p>
                                </div>

                                <div class="pt-4 mt-5 border-t border-gray-100 flex items-center justify-between">
                                    <a href="{{ $analisis['video_tersedikit']->link_video }}" target="_blank" class="text-xs font-black text-rose-600 hover:underline inline-flex items-center gap-1">
                                        Tonton Video Evaluasi ↗
                                    </a>
                                </div>
                            </div>

                        </div>
                    </div>
                @endif

            </div>
        </div>
    @endforeach

</div>
@endsection