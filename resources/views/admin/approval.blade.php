@extends('app')

@section('content')
<div class="min-h-screen bg-gray-50 flex flex-col">
    @include('navbar')

    <main class="flex-1 max-w-7xl w-full mx-auto p-4 sm:p-6 lg:p-8 space-y-6">
        
        @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl text-sm font-semibold shadow-2xs">
            🎉 {{ session('success') }}
        </div>
        @endif

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-gray-200 pb-5">
            <div>
                <h2 class="text-2xl font-bold text-gray-950 tracking-tight">Persetujuan Pendaftaran</h2>
                <p class="text-sm text-gray-500 mt-1">Tinjau dan setujui permohonan affiliator untuk bergabung ke dalam program campaign marketing aktif.</p>
            </div>
            <div class="shrink-0">
                <span class="px-3 py-1.5 bg-amber-50 border border-amber-200 text-amber-700 rounded-xl text-xs font-bold font-mono">
                    ⚠️ Total Tertunda: {{ count($pendingApprovals) }}
                </span>
            </div>
        </div>

        <div class="bg-white rounded-3xl border border-gray-100 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-gray-100 bg-gray-50/70 text-gray-400 font-bold text-[11px] uppercase tracking-wider">
                            <th class="py-4 px-6">Affiliator & Sosial Media</th>
                            <th class="py-4 px-6">Campaign Pilihan</th>
                            <th class="py-4 px-6">Tanggal Pengajuan</th>
                            <th class="py-4 px-6">GMV Tiktok</th>
                            <th class="py-4 px-6">GMV Shopee</th>
                            <th class="py-4 px-6 text-right pr-6">Aksi Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50 text-sm">
                        @forelse($pendingApprovals as $row)
                        <tr class="hover:bg-gray-50/50 transition">
                            
                            <td class="py-4 px-6">
                                <span class="font-bold text-gray-800 block">{{ $row->affiliator_name }}</span>
                                <span class="text-xs text-gray-400 block mt-0.5">{{ $row->affiliator_email }}</span>
                                
                                <div class="flex flex-wrap gap-1.5 mt-2.5">
                                    @foreach($row->platform_required as $platformName => $criteria)
                                        
                                        {{-- JIKA CAMPAIGN BUTUH TIKTOK --}}
                                        @if(strcasecmp($platformName, 'TikTok') === 0 && !empty($row->url_tiktok))
                                            <a href="{{ $row->url_tiktok }}" target="_blank" rel="noopener noreferrer" 
                                               class="inline-flex items-center gap-1 px-2.5 py-1 bg-black text-white hover:bg-zinc-800 rounded-lg text-[10px] font-bold tracking-wide transition shadow-3xs" 
                                               title="Buka Profil TikTok {{ $row->nama_tiktok }}">
                                                🎵 TikTok: @ {{ $row->nama_tiktok ?? 'Link' }}
                                                <svg class="w-2.5 h-2.5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                                            </a>
                                        @endif

                                        {{-- JIKA CAMPAIGN BUTUH INSTAGRAM --}}
                                        @if(strcasecmp($platformName, 'Instagram') === 0 && !empty($row->url_ig))
                                            <a href="{{ $row->url_ig }}" target="_blank" rel="noopener noreferrer" 
                                               class="inline-flex items-center gap-1 px-2.5 py-1 bg-gradient-to-r from-purple-600 to-pink-500 text-white hover:opacity-90 rounded-lg text-[10px] font-bold tracking-wide transition shadow-3xs" 
                                               title="Buka Profil Instagram {{ $row->nama_ig }}">
                                                📸 Instagram: @ {{ $row->nama_ig ?? 'Link' }}
                                                <svg class="w-2.5 h-2.5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                                            </a>
                                        @endif

                                        {{-- JIKA CAMPAIGN BUTUH SHOPEE --}}
                                        @if(strcasecmp($platformName, 'Shopee') === 0 && !empty($row->url_shopee))
                                            <a href="{{ $row->url_shopee }}" target="_blank" rel="noopener noreferrer" 
                                               class="inline-flex items-center gap-1 px-2.5 py-1 bg-orange-500 text-white hover:bg-orange-600 rounded-lg text-[10px] font-bold tracking-wide transition shadow-3xs" 
                                               title="Buka Lapak/Kanal Shopee {{ $row->nama_shopee }}">
                                                🛍️ Shopee: {{ $row->nama_shopee ?? 'Link' }}
                                                <svg class="w-2.5 h-2.5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                                            </a>
                                        @endif

                                    @endforeach
                                </div>
                            </td>
                            
                            <td class="py-4 px-6">
                                <span class="font-semibold text-gray-700 block">{{ $row->nama_campaign }}</span>
                                <span class="text-[11px] text-amber-600 font-medium block mt-0.5">
                                    ⏱️ Selesai: {{ date('d M Y', strtotime($row->tanggal_selesai)) }}
                                </span>
                            </td>
                            
                            <td class="py-4 px-6 text-gray-500 font-medium text-xs">
                                {{ date('d/m/Y H:i', strtotime($row->created_at)) }} WIB
                            </td>
                            <td class="py-4 px-6 text-gray-500 font-medium text-xs">
                                Rp {{ number_format($row->gmv_tt ?? 0) }}
                            </td>
                            <td class="py-4 px-6 text-gray-500 font-medium text-xs">
                                Rp {{ number_format($row->gmv_shopee ?? 0) }}
                            </td>
                            
                            <td class="py-4 px-6 text-right pr-6">
                                <form action="{{ route('campaign.approve_affiliator', $row->handle_id) }}" method="POST" onsubmit="return confirm('Setujui affiliator ini untuk mengikuti campaign?')">
                                    @csrf
                                    <button type="submit" class="inline-flex items-center gap-1 px-4 py-2 bg-[#003da5] hover:bg-[#002060] text-white text-xs font-bold rounded-xl transition shadow-2xs cursor-pointer">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                                        Setujui Pendaftaran
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-16 text-gray-400">
                                <div class="text-3xl mb-2">🎉</div>
                                <h3 class="text-base font-bold text-gray-700">Semua Berkas Bersih!</h3>
                                <p class="text-xs text-gray-400 mt-0.5 max-w-xs mx-auto">Tidak ada permohonan baru dari affiliator yang sedang menunggu persetujuan saat ini.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </main>
</div>
@endsection