@extends('app')

@section('content')
<div class="min-h-screen bg-gray-50 flex flex-col">
    @include('navbar')

    <main class="flex-1 max-w-7xl w-full mx-auto p-4 sm:p-6 lg:p-8 space-y-6 overflow-y-auto">
        
        <div class="flex items-center gap-2 text-sm text-gray-500">
            <a href="{{ route('dashboard') }}" class="hover:text-indigo-600 font-medium">Dashboard</a>
            <span>/</span>
            <a href="{{ route('affiliator.campaign.detail', $campaign->id) }}" class="hover:text-indigo-600 font-medium">{{ $campaign->nama_campaign }}</a>
            <span>/</span>
            <a href="{{ route('affiliator.campaign.products', $campaign->id) }}" class="hover:text-indigo-600 font-medium">Produk</a>
            <span>/</span>
            <span class="text-gray-800 font-semibold">{{ $selectedProduct->nama_produk }}</span>
        </div>

        <div class="border-b border-gray-200 pb-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <div class="flex items-center gap-2">
                    <h2 class="text-2xl font-bold text-gray-900 tracking-tight">{{ $selectedProduct->nama_produk }}</h2>
                    <span class="px-2 py-0.5 bg-red-50 text-red-700 text-[10px] font-extrabold uppercase rounded-md tracking-wider border border-red-200">
                        🛡️ Admin Monitor
                    </span>
                </div>
                <p class="text-sm text-gray-500 mt-1">Merek: <strong class="text-gray-700">{{ $selectedProduct->nama_merek }}</strong> | Target: <strong class="text-indigo-600">{{ $selectedProduct->total_video_target }} Video per Affiliator</strong></p>
            </div>
            <span class="px-3 py-1.5 bg-emerald-50 text-emerald-700 text-xs font-bold rounded-lg border border-emerald-100 w-fit">
                💰 Komisi: Rp {{ number_format($selectedProduct->komisi, 0, ',', '.') }}
            </span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
            
            <div class="lg:col-span-1">
                <div class="bg-blue-50 p-6 rounded-2xl border border-blue-200 text-center space-y-2">
                    <div class="text-3xl">🛡️</div>
                    <h3 class="font-bold text-blue-950 text-sm">Mode Manajemen Internal</h3>
                    <p class="text-xs text-blue-700 leading-relaxed">
                        Anda login sebagai Admin/Tim Internal. Anda dapat memantau rasio progres submission dan memeriksa tautan video dari seluruh affiliator.
                    </p>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 lg:col-span-2 space-y-6">
                <div>
                    <h3 class="font-bold text-gray-800 text-sm border-b border-gray-50 pb-3 mb-4">👥 Daftar Progres Affiliator</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-gray-100 text-xs font-semibold text-gray-400 uppercase tracking-wider">
                                    <th class="pb-2">Nama Affiliator</th>
                                    <th class="pb-2 text-center">Progress Selesai</th>
                                    <th class="pb-2 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50 text-xs text-gray-600">
                                @forelse($affiliatorsList as $aff)
                                <tr class="{{ request('affhandle_id') == $aff->id_affhandle ? 'bg-indigo-50/50' : '' }}">
                                    <td class="py-3 font-semibold text-gray-700">{{ $aff->nama_affiliator }}</td>
                                    <td class="py-3 text-center font-mono">
                                        <span class="px-2 py-1 rounded-md text-[11px] font-bold {{ $aff->total_submitted >= $selectedProduct->total_video_target ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                            {{ $aff->total_submitted }} / {{ $selectedProduct->total_video_target }} Video
                                        </span>
                                    </td>
                                    <td class="py-3 text-right">
                                        <a href="{{ request()->fullUrlWithQuery(['affhandle_id' => $aff->id_affhandle]) }}" class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white text-[11px] font-medium rounded-lg transition">
                                            Lihat Tautan Video ➔
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="text-center py-6 text-gray-400">Belum ada affiliator terdaftar di project ini.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                @if($selectedAffiliator)
                <div class="pt-6 border-t border-gray-100 space-y-3">
                    <div class="flex justify-between items-center bg-gray-50 p-3 rounded-xl border border-gray-200">
                        <p class="text-xs text-gray-600">Menampilkan tautan milik: <strong class="text-indigo-600">{{ $selectedAffiliator->nama_affiliator }}</strong></p>
                        <a href="{{ request()->url() }}" class="text-[11px] text-red-500 hover:underline font-bold">✖️ Tutup Detail</a>
                    </div>

                    <table class="w-full text-left border-collapse">
                        <tbody class="divide-y divide-gray-50 text-xs text-gray-600">
                            @forelse($videosForThisProduct as $video)
                            <tr>
                                <td class="py-3 break-all font-mono text-gray-500">{{ $video->link_video }}</td>
                                <td class="py-3 text-right">
                                    <a href="{{ $video->link_video }}" target="_blank" class="px-2.5 py-1 bg-gray-100 hover:bg-[#003da5] hover:text-white rounded-lg transition">Buka Link ↗</a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="2" class="text-center py-4 text-gray-400">Affiliator ini belum men-submit link video apa pun pada produk ini.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @endif
            </div>

        </div>
    </main>
</div>
@endsection