@extends('app')

@section('content')
<div class="min-h-screen bg-gray-50 flex flex-col" x-data="{ openModal: false, modalTitle: '', modalVideos: [] }">

    @include('navbar')

    <main class="flex-1 max-w-7xl w-full mx-auto p-4 sm:p-6 lg:p-8 space-y-6">
        
        <div class="flex items-center justify-between">
            <a href="{{ route('admin.merek.produk', $product->merek_id) }}" class="text-xs font-bold text-gray-500 hover:text-[#003da5] flex items-center gap-1.5 transition">
                ← Kembali ke Daftar Produk {{ $product->nama_merek }}
            </a>
            <span class="px-3 py-1 bg-indigo-50 border border-indigo-200 text-indigo-700 rounded-full font-bold text-[10px] uppercase tracking-wider">
                Analitik Affiliator Produk
            </span>
        </div>

        <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <span class="px-2 py-0.5 bg-blue-50 text-[#003da5] font-bold text-[10px] rounded-md uppercase tracking-wider">
                    {{ $product->nama_merek }}
                </span>
                <h2 class="text-xl font-extrabold text-gray-800 tracking-tight mt-1.5">{{ $product->nama_produk }}</h2>
                <p class="text-xs text-gray-400 mt-0.5">Target Kewajiban Kampanye: <span class="font-bold text-gray-700">{{ $product->jumlah_video }} Video Konten</span></p>
            </div>
            <div class="bg-gray-50 px-4 py-3 rounded-xl border border-gray-100 shrink-0 text-center sm:text-right">
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Total Affiliator Join</p>
                <p class="text-xl font-black text-[#003da5] mt-0.5">{{ $handlers->count() }} Orang</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-gray-100 text-xs font-semibold text-gray-400 uppercase tracking-wider">
                            <th class="pb-3 pl-2">Nama Affiliator</th>
                            <th class="pb-3">Tanggal Gabung</th>
                            <th class="pb-3 text-center">Progres Video</th>
                            <th class="pb-3 text-center">Status Tugas</th>
                            <th class="pb-3 text-right pr-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50 text-sm text-gray-600">
                        @forelse($handlers as $handler)
                        @php
                            $isComplete = $handler->total_submitted_video >= $product->jumlah_video;
                            
                            // Ambil link video real-time khusus untuk handle id milik affiliator ini
                            $videos = DB::table('up_video')
                                        ->where('id_affhandle', $handler->handle_id)
                                        ->select('link_video', 'created_at')
                                        ->orderBy('id', 'desc')
                                        ->get();
                        @endphp
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="py-4 pl-2">
                                <div class="font-bold text-gray-800">{{ $handler->affiliator_name }}</div>
                                <div class="text-xs text-gray-400 font-mono mt-0.5">{{ $handler->affiliator_email }}</div>
                            </td>
                            <td class="py-4 text-gray-500 font-medium">
                                {{ date('d M Y', strtotime($handler->join_date)) }}
                            </td>
                            <td class="py-4 text-center">
                                <span class="font-mono font-bold text-gray-800">
                                    {{ $handler->total_submitted_video }}
                                </span> 
                                <span class="text-gray-400 text-xs">/ {{ $product->jumlah_video }} Video</span>
                            </td>
                            <td class="py-4 text-center">
                                @if($isComplete)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-emerald-50 text-emerald-700 font-bold text-[10px] rounded-lg border border-emerald-200 uppercase tracking-wide">
                                        ✓ Lengkap
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-amber-50 text-amber-700 font-bold text-[10px] rounded-lg border border-amber-200 uppercase tracking-wide">
                                        ⏳ Progres
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 text-right pr-2">
                                <button type="button" 
                                        onclick="showVideoModal('{{ $handler->affiliator_name }}', {{ json_encode($videos) }})"
                                        class="inline-flex items-center gap-1 px-3 py-1.5 bg-[#003da5] text-white text-xs font-bold rounded-xl hover:bg-[#002060] transition shadow-sm cursor-pointer">
                                    Detail Video ({{ $handler->total_submitted_video }})
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-12 text-gray-400 bg-gray-50/50 rounded-xl border border-dashed border-gray-100">
                                Belum ada affiliator yang mengambil atau mendaftarkan diri pada produk ini.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<div id="videoModal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4">
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm" onclick="closeVideoModal()"></div>
    
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 shadow-xl border border-gray-100 transform transition-all relative z-10 flex flex-col max-h-[85vh]">
        
        <div class="flex items-center justify-between border-b border-gray-100 pb-4">
            <div>
                <h3 class="text-base font-bold text-gray-800">Tautan Video Affiliator</h3>
                <p id="modalAffiliatorName" class="text-xs text-[#003da5] font-semibold mt-0.5"></p>
            </div>
            <button onclick="closeVideoModal()" class="text-gray-400 hover:text-gray-600 p-1.5 hover:bg-gray-50 rounded-lg transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <div id="modalVideoContainer" class="flex-1 overflow-y-auto py-4 space-y-3 pr-1">
            </div>

        <div class="border-t border-gray-100 pt-3 text-right">
            <button onclick="closeVideoModal()" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold rounded-xl transition">
                Tutup Panel
            </button>
        </div>
    </div>
</div>

<script>
function showVideoModal(name, videos) {
    document.getElementById('modalAffiliatorName').innerText = "Affiliator: " + name;
    const container = document.getElementById('modalVideoContainer');
    container.innerHTML = ''; // Reset kontainer data sebelumnya

    if (videos.length === 0) {
        container.innerHTML = `
            <div class="text-center py-8 text-xs text-gray-400 border border-dashed border-gray-200 rounded-xl">
                Affiliator belum pernah mengunggah tautan video untuk produk ini.
            </div>`;
    } else {
        videos.forEach((video, index) => {
            // Format sederhana untuk tanggal submission video
            const submitDate = new Date(video.created_at).toLocaleDateString('id-ID', {
                day: '2-digit', month: 'short', year: 'numeric'
            });

            container.innerHTML += `
                <div class="p-3.5 bg-gray-50 border border-gray-200/60 rounded-xl flex items-center justify-between gap-3 hover:border-blue-300 transition">
                    <div class="min-w-0 flex-1">
                        <span class="text-[10px] font-bold text-gray-400 uppercase">Video #${videos.length - index}</span>
                        <p class="text-xs text-gray-600 font-mono truncate mt-0.5">${video.link_video}</p>
                        <p class="text-[9px] text-gray-400 mt-1">Disubmit pada: ${submitDate}</p>
                    </div>
                    <a href="${video.link_video}" target="_blank" class="inline-flex items-center gap-1 px-3 py-1.5 bg-[#003da5] text-white text-[11px] font-bold rounded-lg hover:bg-[#002060] transition shrink-0 shadow-sm">
                        Buka Tautan ↗
                    </a>
                </div>`;
        });
    }

    // Tampilkan Modal
    const modal = document.getElementById('videoModal');
    modal.classList.remove('hidden');
    document.body.style.overflow = 'hidden'; // Kunci scroll halaman utama
}

function closeVideoModal() {
    const modal = document.getElementById('videoModal');
    modal.classList.add('hidden');
    document.body.style.overflow = ''; // Aktifkan kembali scroll halaman utama
}
</script>
@endsection