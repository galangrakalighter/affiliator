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
                                    <td colspan="4" class="text-center py-6 text-gray-400">Belum ada affiliator terdaftar di project ini.</td>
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
                        <thead>
                            <tr class="border-b border-gray-50 text-[10px] font-bold text-gray-400 uppercase">
                                <th class="pb-2">Link Video</th>
                                <th class="pb-2 pl-4">Catatan Per Video</th>
                                <th class="pb-2 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50 text-xs text-gray-600">
                            @forelse($videosForThisProduct as $video)
                            <tr>
                                <td class="py-3 break-all font-mono text-gray-500">{{ $video->link_video }}</td>
                                
                                <td class="py-3 pl-4 text-gray-700 font-medium">
                                    <div class="flex items-center gap-2 group/note">
                                        <span id="text_note_{$video->id}}">{{ $video->note ?? '-' }}</span>
                                        <button type="button" onclick="openNoteEditModal('{{ $video->id }}', '{{ $video->note ?? '' }}')" class="p-1 rounded bg-gray-50 text-gray-400 hover:text-indigo-600 hover:bg-indigo-50 transition opacity-0 group-hover/note:opacity-100 focus:opacity-100" title="Edit Catatan">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                                
                                <td class="py-3 text-right whitespace-nowrap space-x-1">
                                    <a href="{{ $video->link_video }}" target="_blank" class="px-2.5 py-1 bg-gray-100 hover:bg-[#003da5] hover:text-white rounded-lg transition inline-block">Buka Link ↗</a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center py-4 text-gray-400">Affiliator ini belum men-submit link video apa pun pada produk ini.</td>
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

<div id="editNoteModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4">
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm" onclick="closeNoteEditModal()"></div>
    
    <form id="editNoteForm" method="POST" class="bg-white rounded-3xl max-w-md w-full p-5 shadow-xl border border-gray-100 transform transition-all relative z-10 space-y-4">
        @csrf
        @method('PUT')

        <div class="flex items-center justify-between border-b border-gray-100 pb-3">
            <div>
                <h3 class="text-sm font-bold text-gray-800">Edit Catatan Internal Video</h3>
                <p class="text-[11px] text-gray-400 mt-0.5">Berikan evaluasi, koreksi, atau status catatan pada kiriman video ini.</p>
            </div>
            <button type="button" onclick="closeNoteEditModal()" class="text-gray-400 hover:text-gray-600 p-1 hover:bg-gray-50 rounded-lg transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <div>
            <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1.5">Isi Catatan / Note</label>
            <textarea name="note" id="formFieldNote" rows="4" placeholder="Tulis catatan di sini... (Contoh: Video revisi, Masalah pencahayaan, SOW Clear)" 
                class="w-full px-3 py-2 text-xs rounded-xl border border-gray-200 focus:outline-none focus:border-indigo-600 text-gray-700 resize-none font-medium bg-gray-50/30"></textarea>
        </div>

        <div class="border-t border-gray-100 pt-3 flex items-center justify-end gap-2.5">
            <button type="button" onclick="closeNoteEditModal()" class="px-3.5 py-1.5 bg-gray-50 hover:bg-gray-100 text-gray-600 text-xs font-bold rounded-xl transition">Batal</button>
            <button type="submit" class="px-4 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold rounded-xl transition shadow-sm">Simpan Catatan</button>
        </div>
    </form>
</div>

<script>
function openNoteEditModal(videoId, currentNote) {
    const modal = document.getElementById('editNoteModal');
    const form = document.getElementById('editNoteForm');
    const textarea = document.getElementById('formFieldNote');

    // Suntik action URL route secara dinamis menyesuaikan ID up_video yang diklik
    form.action = `/admin/video/${videoId}/note`; 

    // Set nilai isi textarea modal dengan teks note saat ini
    textarea.value = currentNote;

    // Tampilkan modal
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    document.body.style.overflow = 'hidden'; // Kunci scroll halaman utama
}

function closeNoteEditModal() {
    const modal = document.getElementById('editNoteModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    document.body.style.overflow = ''; // Lepas kunci scroll
}
</script>
@endsection