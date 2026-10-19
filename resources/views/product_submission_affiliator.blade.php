@extends('app')

@section('content')
<div class="min-h-screen bg-gray-50 flex flex-col">

    @include('navbar')

    <main class="flex-1 max-w-4xl w-full mx-auto p-4 sm:p-6 lg:p-8 space-y-6">
        
        <div class="flex items-center gap-2 text-sm text-gray-500">
            <a href="{{ route('dashboard') }}" class="hover:text-indigo-600 font-medium">Dashboard</a>
            <span>/</span>
            <a href="{{ route('affiliator.campaign.detail', $campaign->id) }}" class="hover:text-indigo-600 font-medium">{{ $campaign->nama_campaign }}</a>
            <span>/</span>
            <a href="{{ route('affiliator.campaign.products', $campaign->id) }}" class="hover:text-indigo-600 font-medium">Produk</a>
            <span>/</span>
            <span class="text-gray-800 font-semibold text-ellipsis overflow-hidden whitespace-nowrap max-w-[150px]">{{ $selectedProduct->nama_produk }}</span>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <span class="px-2 py-0.5 bg-blue-50 text-blue-700 text-[10px] font-bold rounded-md uppercase border border-blue-100">
                    {{ $selectedProduct->nama_merek ?? 'Merek' }}
                </span>
                <h2 class="text-xl font-bold text-gray-900 tracking-tight mt-2">{{ $selectedProduct->nama_produk }}</h2>
                <p class="text-xs text-gray-400 mt-0.5">Riwayat submisi konten video khusus untuk produk ini.</p>
            </div>
            
            @if($videosForThisProduct->count() >= ($selectedProduct->total_video_target ?? 0))
                <div class="px-5 py-3 bg-emerald-50 rounded-xl border border-emerald-100 flex items-center gap-3 w-fit shrink-0">
                    <div class="text-emerald-600 text-xl animate-bounce">🎉</div>
                    <div>
                        <p class="text-[10px] font-bold text-emerald-600 uppercase tracking-wider">Target Selesai</p>
                        <h4 class="text-xl font-extrabold text-emerald-800 mt-0.5">
                            {{ $videosForThisProduct->count() }} <span class="text-sm font-normal text-emerald-600">/ {{ $selectedProduct->total_video_target ?? 0 }} Video</span>
                        </h4>
                    </div>
                </div>
            @else
                <div class="px-5 py-3 bg-amber-50 rounded-xl border border-amber-100 flex items-center gap-3 w-fit shrink-0">
                    <div class="text-amber-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-amber-500 uppercase tracking-wider">Progres Unggahan</p>
                        <h4 class="text-xl font-extrabold text-amber-800 mt-0.5">
                            {{ $videosForThisProduct->count() }} <span class="text-sm font-normal text-amber-600">/ {{ $selectedProduct->total_video_target ?? 0 }} Video</span>
                        </h4>
                    </div>
                </div>
            @endif
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
            
            <div class="lg:col-span-1">
                @if($videosForThisProduct->count() >= ($selectedProduct->total_video_target ?? 0))
                    <div class="bg-gradient-to-br from-emerald-50 to-green-50 p-6 rounded-2xl shadow-xs border border-emerald-200 text-center space-y-3 relative overflow-hidden">
                        <div class="text-4xl">🥳</div>
                        <h3 class="font-bold text-emerald-900 text-base">Selamat! Target Tercapai</h3>
                        <p class="text-xs text-emerald-700 leading-relaxed">
                            Anda telah sukses mengirimkan semua tautan video sesuai standardisasi brief produk ini. Terima kasih atas dedikasi Anda!
                        </p>
                        <div class="pt-2">
                            <span class="inline-flex items-center gap-1 px-3 py-1 bg-emerald-600 text-white text-[11px] font-bold rounded-full shadow-xs">
                                🔒 Submisi Dikunci
                            </span>
                        </div>
                    </div>
                @else
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 space-y-4">
                        <h3 class="font-bold text-gray-800 text-sm border-b border-gray-50 pb-2">➕ Submit Link Baru</h3>
                        
                        <form id="form-submission" action="{{ route('affiliator.video.store') }}" method="POST" class="space-y-4">
                            @csrf
                            <input type="hidden" name="id_campaign" value="{{ $campaign->id }}">
                            <input type="hidden" name="id_produk" value="{{ $selectedProduct->id }}">

                            <div>
                                <label class="block text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-1.5">URL Video Konten</label>
                                <input type="url" name="link_video" placeholder="https://www.tiktok.com/..." 
                                    class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500 text-gray-800" required>
                            </div>

                            <button type="submit" id="btn-submit" class="w-full py-2.5 bg-indigo-600 hover:bg-indigo-700 disabled:bg-gray-400 disabled:cursor-not-allowed text-white text-xs font-bold rounded-xl transition shadow-xs cursor-pointer flex items-center justify-center gap-2">
                                <span id="btn-text">Kirim Tautan Video</span>
                                
                                <span id="btn-spinner" class="hidden">
                                    <svg class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                </span>
                            </button>
                        </form>
                    </div>
                @endif
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 lg:col-span-2">
                <h3 class="font-bold text-gray-800 text-sm border-b border-gray-50 pb-3 mb-4">Tautan Video Terdaftar</h3>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-gray-100 text-xs font-semibold text-gray-400 uppercase tracking-wider">
                                <th class="pb-2">URL Konten</th>
                                <th class="pb-2 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50 text-xs text-gray-600">
                            @forelse($videosForThisProduct as $video)
                            <tr>
                                <td class="py-3 pr-4 break-all max-w-[200px] text-gray-500 font-mono">
                                    {{ $video->link_video }}
                                </td>
                                <td class="py-3 text-right whitespace-nowrap">
                                    <a href="{{ $video->link_video }}" target="_blank" class="inline-flex items-center gap-1 px-2.5 py-1 bg-gray-100 hover:bg-[#003da5] hover:text-white text-gray-700 text-[11px] font-medium rounded-lg transition">
                                        Buka Link ↗
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="2" class="text-center py-6 text-gray-400">
                                    Belum ada video yang di-upload untuk produk ini.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

    </main>
</div>

<script>
    document.getElementById('form-submission').addEventListener('submit', function (e) {
        const btnSubmit = document.getElementById('btn-submit');
        const btnText = document.getElementById('btn-text');
        const btnSpinner = document.getElementById('btn-spinner');

        // 1. Kunci tombol agar tidak bisa diklik dua kali
        btnSubmit.disabled = true;

        // 2. Ubah teks tombol menjadi status verifikasi
        btnText.innerText = 'Sedang memverifikasi tautan video...';

        // 3. Munculkan animasi loading spinner Tailwind
        btnSpinner.classList.remove('hidden');
    });
</script>
@endsection