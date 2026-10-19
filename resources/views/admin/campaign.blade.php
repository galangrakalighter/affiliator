@extends('app')

@section('content')
<div class="min-h-screen bg-gray-50 flex flex-col">
    @include('navbar')

    <main class="flex-1 max-w-7xl w-full mx-auto p-4 sm:p-6 lg:p-8 space-y-6">

        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-gray-200 pb-5">
            <div>
                <h2 class="text-2xl font-bold text-gray-900 tracking-tight">Manajemen Campaign</h2>
                <p class="text-sm text-gray-500 mt-1">Kelola program kampanye marketing, distribusi produk, target video, dan komisi.</p>
            </div>
            
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 w-full md:w-auto">
                <div class="relative flex-1 sm:w-64">
                    <input type="text" id="searchCampaignInput" onkeyup="filterCampaigns()" placeholder="Cari nama campaign..." class="w-full pl-9 pr-4 py-2 text-xs rounded-xl bg-white border border-gray-200 focus:outline-none focus:border-blue-500 text-gray-700 placeholder-gray-400 shadow-sm transition">
                    <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none">
                        <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                </div>

                <select id="filterBrandSelect"
                    onchange="filterCampaigns()"
                    class="px-3 py-2 text-xs rounded-xl bg-white border border-gray-200 focus:outline-none focus:border-blue-500 text-gray-700 shadow-sm transition cursor-pointer">
                <option value="">Semua Merek</option>
                @foreach($brands as $brandId => $brandNama)
                    <option value="{{ $brandId }}">{{ $brandNama }}</option>
                @endforeach
            </select>

                <select id="filterStatusSelect" onchange="filterCampaigns()" class="px-3 py-2 text-xs rounded-xl bg-white border border-gray-200 focus:outline-none focus:border-blue-500 text-gray-700 shadow-sm transition cursor-pointer">
                    <option value="">Semua Status</option>
                    <option value="aktif">Aktif</option>
                    <option value="terjadwal">Terjadwal</option>
                    <option value="expired">Expired</option>
                </select>

                <button onclick="openCampaignModal('tambah')" class="inline-flex items-center gap-2 px-4 py-2 bg-[#003da5] text-white text-sm font-bold rounded-xl hover:bg-[#002060] transition shadow-sm shrink-0 text-center cursor-pointer justify-center">
                    + Buat Campaign Baru
                </button>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse" id="campaignsTable">
                    <thead>
                        <tr class="border-b border-gray-100 text-xs font-semibold text-gray-400 uppercase tracking-wider">
                            <th class="pb-3 pl-2">Nama Campaign</th>
                            <th class="pb-3">Durasi Periode</th>
                            <th class="pb-3 text-center">Jumlah Produk Terikat</th>
                            <th class="pb-3 text-right pr-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50 text-sm text-gray-600">
                        @forelse($campaigns as $campaign)
                        @php
                            $isExpired = date('Y-m-d') > $campaign->tanggal_selesai;
                            $isNotStarted = date('Y-m-d') < $campaign->tanggal_mulai;
                            
                            // Definisikan slug status untuk dibaca Javascript filter
                            $statusSlug = 'aktif';
                            if ($isExpired) $statusSlug = 'expired';
                            elseif ($isNotStarted) $statusSlug = 'terjadwal';
                            
                            $campaignBrandId = '';

                            if (!empty($campaign->produk_array)) {
                                $firstProductId = $campaign->produk_array[0]['id_produk'] ?? null;

                                $product = $products->firstWhere('id', $firstProductId);

                                if ($product) {
                                    $campaignBrandId = $product->merek_id;
                                }
                            }
                        @endphp

                        <tr class="campaign-row hover:bg-gray-50/50 transition" data-status="{{ $statusSlug }}">
                            <td class="py-4 pl-2">
                                <div class="font-bold text-gray-800 text-base campaign-name">{{ $campaign->nama_campaign }}</div>
                                <div class="text-[11px] text-gray-400 mt-0.5">ID Ref: #CP-00{{ $campaign->id }}</div>
                            </td>
                            <td class="py-4">
                                <div class="text-xs font-medium text-gray-700">
                                    📅 {{ date('d M Y', strtotime($campaign->tanggal_mulai)) }} - {{ date('d M Y', strtotime($campaign->tanggal_selesai)) }}
                                </div>
                                
                                @if($isExpired)
                                    <span class="inline-block text-[9px] font-bold text-red-600 bg-red-50 px-1.5 py-0.5 rounded-md uppercase mt-1">Expired</span>
                                @elseif($isNotStarted)
                                    <span class="inline-block text-[9px] font-bold text-amber-600 bg-amber-50 px-1.5 py-0.5 rounded-md uppercase mt-1">Terjadwal</span>
                                @else
                                    <span class="inline-block text-[9px] font-bold text-emerald-600 bg-emerald-50 px-1.5 py-0.5 rounded-md uppercase mt-1">Aktif</span>
                                @endif
                            </td>
                            <td class="py-4 text-center font-bold text-slate-800">
                                <span class="px-2.5 py-1 bg-blue-50 text-[#003da5] rounded-md text-xs">
                                    {{ count($campaign->produk_array) }} Item
                                </span>
                            </td>
                            <td class="py-4 text-right pr-2">
                                <div class="inline-flex gap-2">
                                    <a href="{{ route('affiliator.campaign.detail', $campaign->id) }}" class="inline-block px-3 py-1.5 bg-blue-50 text-[#003da5] hover:bg-blue-100 text-xs font-bold rounded-lg transition cursor-pointer text-center">
                                        Dashboard
                                    </a>
                                    <a href="{{ route('campaign.analisis', $campaign->id) }}" class="inline-block px-3 py-1.5 bg-blue-50 text-[#003da5] hover:bg-blue-100 text-xs font-bold rounded-lg transition cursor-pointer text-center">
                                        Analisis
                                    </a>
                                    <button onclick="openDetailModal({{ json_encode($campaign) }})" class="px-3 py-1.5 bg-blue-50 text-[#003da5] hover:bg-blue-100 text-xs font-bold rounded-lg transition cursor-pointer">
                                        Detail
                                    </button>
                                    <button onclick="openCampaignModal('edit', {{ json_encode($campaign) }})" class="px-3 py-1.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold rounded-lg transition cursor-pointer">
                                        Edit
                                    </button>
                                    <form action="{{ route('campaign.destroy', $campaign->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus campaign ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1.5 bg-red-50 text-red-600 hover:bg-red-100 text-xs font-bold rounded-lg transition cursor-pointer">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr id="emptyStateRow">
                            <td colspan="4" class="text-center py-12 text-gray-400 bg-gray-50/50 rounded-xl border border-dashed border-gray-100">
                                Belum ada campaign pemasaran yang dibuat saat ini.
                            </td>
                        </tr>
                        @endforelse

                        <tr id="noCampaignResultsRow" class="hidden">
                            <td colspan="4" class="text-center py-12 text-sm text-gray-400 italic bg-gray-50/30">
                                Tidak ada data campaign yang cocok dengan kriteria filter Anda.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<div id="detailCampaignModal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4">
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm" onclick="closeDetailModal()"></div>
    
    <div class="bg-white rounded-3xl max-w-xl w-full p-6 shadow-xl border border-gray-100 transform transition-all relative z-10 flex flex-col max-h-[85vh]">
        
        <div class="flex items-center justify-between border-b border-gray-100 pb-4">
            <div>
                <span class="px-2 py-0.5 bg-blue-50 text-[#003da5] font-bold text-[9px] rounded-md uppercase tracking-wider">Detail Program</span>
                <h3 id="detailTitle" class="text-lg font-extrabold text-gray-800 mt-0.5">Nama Campaign</h3>
            </div>
            <button type="button" onclick="closeDetailModal()" class="text-gray-400 hover:text-gray-600 p-1.5 hover:bg-gray-50 rounded-lg transition cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <div class="flex-1 overflow-y-auto py-4 space-y-4 pr-1 text-sm">
            <div class="grid grid-cols-2 gap-4 bg-gray-50 p-4 rounded-2xl border border-gray-100">
                <div>
                    <span class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider">Tanggal Mulai</span>
                    <span id="detailTanggalMulai" class="font-semibold text-gray-700 mt-0.5 block">-</span>
                </div>
                <div>
                    <span class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider">Tanggal Selesai</span>
                    <span id="detailTanggalSelesai" class="font-semibold text-gray-700 mt-0.5 block">-</span>
                </div>
            </div>

            <div class="space-y-2.5">
                <h4 class="text-xs font-bold text-gray-400 uppercase tracking-wider">Daftar Produk & Aturan Komisi</h4>
                <div id="detailProdukContainer" class="space-y-2">
                    </div>
            </div>
        </div>

        <div class="border-t border-gray-100 pt-4 text-right">
            <button type="button" onclick="closeDetailModal()" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold rounded-xl transition cursor-pointer">
                Tutup Panel
            </button>
        </div>
    </div>
</div>

<div id="campaignModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4">
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm" onclick="closeCampaignModal()"></div>
    
    <form id="campaignForm" method="POST" enctype="multipart/form-data" class="bg-white rounded-3xl max-w-2xl w-full p-6 shadow-xl border border-gray-100 transform transition-all relative z-10 flex flex-col max-h-[90vh]">
        @csrf
        <div id="methodContainer"></div>

        <div class="flex items-center justify-between border-b border-gray-100 pb-4">
            <div>
                <h3 id="modalTitle" class="text-base font-bold text-gray-800">Atur Campaign</h3>
                <p class="text-xs text-gray-400 mt-0.5">Lengkapi kriteria detail periode program, target kualifikasi platform, dan integrasi produk.</p>
            </div>
            <button type="button" onclick="closeCampaignModal()" class="text-gray-400 hover:text-gray-600 p-1.5 hover:bg-gray-50 rounded-lg transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <div class="flex-1 overflow-y-auto py-4 space-y-4 pr-1">
            
            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Nama Program Campaign</label>
                <input type="text" name="nama_campaign" id="formNamaCampaign" required placeholder="Contoh: Campaign Ramadan Berkah GAFI" 
                       class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:border-[#003da5] text-sm text-gray-700">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Tanggal Mulai</label>
                    <input type="date" name="tanggal_mulai" id="formTanggalMulai" required class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:border-[#003da5] text-sm text-gray-700">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Tanggal Selesai</label>
                    <input type="date" name="tanggal_selesai" id="formTanggalSelesai" required class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:border-[#003da5] text-sm text-gray-700">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Tipe Rate Pembayaran</label>
                    <select name="tipe_rate" id="formTipeRate" required class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:border-[#003da5] text-sm text-gray-700 bg-white">
                        <option value="">Pilih Tipe Rate</option>
                        <option value="Flat Rate">Flat Rate</option>
                        <option value="Paid Promote">Paid Promote</option>
                        <option value="Pure Commission">Pure Commission</option>
                        <option value="Hybrid (Rate + Comm)">Hybrid (Rate + Komisi)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Upload Dokumen Brief (PDF/DOCX/Gambar)</label>
                    <input type="file" name="file_brief" id="formFileBrief" class="w-full px-4 py-1.5 rounded-xl border border-gray-200 focus:outline-none focus:border-[#003da5] text-xs text-gray-500 file:mr-4 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-[#003da5] hover:file:bg-blue-100">
                    <p id="editFileHint" class="text-[10px] text-amber-600 mt-1 hidden">*Kosongkan jika tidak ingin mengganti file brief lama</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 bg-blue-50/40 p-4 rounded-2xl border border-blue-100/70">
                <div>
                    <label class="block text-xs font-bold text-blue-900 uppercase tracking-wider mb-1.5">Target Total Video Campaign</label>
                    <input type="number" min="1" name="target_video_campaign" id="formTargetVideoCampaign" required placeholder="Cth: 100" 
                           class="w-full px-4 py-2.5 bg-white rounded-xl border border-gray-200 focus:outline-none focus:border-[#003da5] text-sm text-gray-700">
                    <span class="text-[10px] text-gray-400 block mt-1">Acuan tim internal untuk memantau akumulasi upload semua creator.</span>
                </div>
                <div>
                    <label class="block text-xs font-bold text-blue-900 uppercase tracking-wider mb-1.5">Maksimal Affiliator Terdaftar</label>
                    <input type="number" min="1" name="maksimal_affiliator" id="formMaksimalAffiliator" required placeholder="Cth: 25" 
                           class="w-full px-4 py-2.5 bg-white rounded-xl border border-gray-200 focus:outline-none focus:border-[#003da5] text-sm text-gray-700">
                    <span class="text-[10px] text-gray-400 block mt-1">Membatasi jumlah maksimal registrasi slot creator di campaign ini.</span>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Deskripsi Campaign</label>
                    <textarea name="deskripsi" id="formDeskripsi" rows="3" required placeholder="Jelaskan ringkasan materi atau tujuan program..." class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:border-[#003da5] text-sm text-gray-700 resize-none"></textarea>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Scope of Work (SOW)</label>
                    <textarea name="sow" id="formSow" rows="3" required placeholder="Contoh: 1x Posting Video Reels, Keep minimal 30 hari, tag akun..." class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:border-[#003da5] text-sm text-gray-700 resize-none"></textarea>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Target Platform & Kriteria Minimal Affiliator</label>
                <div class="space-y-3 p-4 rounded-2xl bg-gray-50 border border-gray-100">
                    
                    <div class="space-y-2 border-b border-gray-200/60 pb-3 last:border-b-0 last:pb-0">
                        <label class="inline-flex items-center text-xs font-bold text-gray-700 cursor-pointer">
                            <input type="checkbox" name="platform_chosen[]" value="TikTok" onchange="togglePlatformCriteria('TikTok')" class="rounded text-[#003da5] focus:ring-[#003da5] mr-2">
                            🎵 TikTok
                        </label>
                        <div id="criteria_TikTok" class="hidden grid grid-cols-2 gap-3 pl-6 animate-fade-in">
                            <div>
                                <label class="block text-[10px] text-gray-400 font-semibold mb-1">Min. Followers</label>
                                <input type="text" name="platform_meta[TikTok][followers]" placeholder="Cth: 10k" class="w-full px-3 py-1.5 bg-white rounded-lg border border-gray-200 text-xs focus:outline-none focus:border-[#003da5]">
                            </div>
                            <div>
                                <label class="block text-[10px] text-gray-400 font-semibold mb-1">Min. GMV / Penjualan</label>
                                <input type="text" name="platform_meta[TikTok][gmv]" placeholder="Cth: Rp 5.000.000" class="w-full px-3 py-1.5 bg-white rounded-lg border border-gray-200 text-xs focus:outline-none focus:border-[#003da5]">
                            </div>
                        </div>
                    </div>

                    {{-- <div class="space-y-2 border-b border-gray-200/60 pb-3 last:border-b-0 last:pb-0">
                        <label class="inline-flex items-center text-xs font-bold text-gray-700 cursor-pointer">
                            <input type="checkbox" name="platform_chosen[]" value="Instagram" onchange="togglePlatformCriteria('Instagram')" class="rounded text-[#003da5] focus:ring-[#003da5] mr-2">
                            📸 Instagram
                        </label>
                        <div id="criteria_Instagram" class="hidden grid grid-cols-2 gap-3 pl-6 animate-fade-in">
                            <div>
                                <label class="block text-[10px] text-gray-400 font-semibold mb-1">Min. Followers</label>
                                <input type="text" name="platform_meta[Instagram][followers]" placeholder="Cth: 5k" class="w-full px-3 py-1.5 bg-white rounded-lg border border-gray-200 text-xs focus:outline-none focus:border-[#003da5]">
                            </div>
                            <div>
                                <label class="block text-[10px] text-gray-400 font-semibold mb-1">Min. GMV / Penjualan</label>
                                <input type="text" name="platform_meta[Instagram][gmv]" placeholder="Cth: -" class="w-full px-3 py-1.5 bg-white rounded-lg border border-gray-200 text-xs focus:outline-none focus:border-[#003da5]">
                            </div>
                        </div>
                    </div>

                    <div class="space-y-2 border-b border-gray-200/60 pb-3 last:border-b-0 last:pb-0">
                        <label class="inline-flex items-center text-xs font-bold text-gray-700 cursor-pointer">
                            <input type="checkbox" name="platform_chosen[]" value="Shopee" onchange="togglePlatformCriteria('Shopee')" class="rounded text-[#003da5] focus:ring-[#003da5] mr-2">
                            🧡 Shopee Video / Live
                        </label>
                        <div id="criteria_Shopee" class="hidden grid grid-cols-2 gap-3 pl-6 animate-fade-in">
                            <div>
                                <label class="block text-[10px] text-gray-400 font-semibold mb-1">Min. Followers / Fitur</label>
                                <input type="text" name="platform_meta[Shopee][followers]" placeholder="Cth: SVA / Member" class="w-full px-3 py-1.5 bg-white rounded-lg border border-gray-200 text-xs focus:outline-none focus:border-[#003da5]">
                            </div>
                            <div>
                                <label class="block text-[10px] text-gray-400 font-semibold mb-1">Min. GMV / Penjualan</label>
                                <input type="text" name="platform_meta[Shopee][gmv]" placeholder="Cth: Rp 2.000.000" class="w-full px-3 py-1.5 bg-white rounded-lg border border-gray-200 text-xs focus:outline-none focus:border-[#003da5]">
                            </div>
                        </div>
                    </div> --}}

                </div>
            </div>

            <div class="p-4 bg-slate-50 rounded-2xl border border-gray-200/80">
                <label class="block text-xs font-bold text-[#003da5] uppercase tracking-wider mb-2">Pilih Merek Utama Campaign</label>
                <select id="formMerekUtama" onchange="handleMerekUtamaChange()" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:border-[#003da5] text-sm font-bold text-gray-700 bg-white shadow-xs">
                    <option value="">-- Pilih Merek Utama --</option>
                    @foreach($brands as $brandId => $brandNama)
                        <option value="{{ $brandId }}">{{ $brandNama }}</option>
                    @endforeach
                </select>
                <p class="text-[10px] text-gray-400 mt-1.5">*Pilih salah satu entitas merek mitra di atas terlebih dahulu untuk membuka kunci pemetaan sub-produk di bawah.</p>
            </div>

            <div class="border-t border-gray-100 pt-4 space-y-3">
                <div class="flex items-center justify-between">
                    <div>
                        <span class="text-xs font-bold text-gray-700 uppercase tracking-wider block">Pemetaan Produk Terikat</span>
                        <span class="text-[10px] text-gray-400 block mt-0.5">*Target Video di bawah ini adalah beban wajib per individu affiliator</span>
                    </div>
                    <button type="button" id="btnTambahProduk" onclick="addProdukRow()" disabled class="px-2.5 py-1 bg-gray-100 text-gray-400 text-xs font-bold rounded-lg cursor-not-allowed transition">
                        + Tambah Produk
                    </button>
                </div>
                
                <div id="produk-wrapper" class="space-y-3"></div>
            </div>
        </div>

        <div class="border-t border-gray-100 pt-4 flex items-center justify-end gap-3">
            <button type="button" onclick="closeCampaignModal()" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold rounded-xl transition">Batal</button>
            <button type="submit" class="px-5 py-2 bg-[#003da5] hover:bg-[#002060] text-white text-xs font-bold rounded-xl transition shadow-sm">Simpan Aturan</button>
        </div>
    </form>
</div>

<script>
let rowIndex = 0;

const masterProducts = @json($products);

function openCampaignModal(mode, data = null) {
    const modal = document.getElementById('campaignModal');
    const form = document.getElementById('campaignForm');
    const title = document.getElementById('modalTitle');
    const methodContainer = document.getElementById('methodContainer');
    const wrapper = document.getElementById('produk-wrapper');
    const editFileHint = document.getElementById('editFileHint');
    
    wrapper.innerHTML = ''; 
    rowIndex = 0;

    // Reset status awal tombol baris sub-produk ke kondisi terkunci
    lockProductSection();

    // Reset status platform checkbox & sub-kriteria element
    document.querySelectorAll('input[name="platform_chosen[]"]').forEach(cb => {
        cb.checked = false;
        const criteriaDiv = document.getElementById(`criteria_${cb.value}`);
        if (criteriaDiv) { criteriaDiv.classList.add('hidden'); criteriaDiv.classList.remove('grid'); }
    });
    document.querySelectorAll('[name^="platform_meta"]').forEach(input => input.value = '');

    if (mode === 'tambah') {
        title.innerText = "Buat Program Campaign Baru";
        form.action = "{{ route('campaign.store') }}"; 
        methodContainer.innerHTML = ''; 
        
        document.getElementById('formNamaCampaign').value = '';
        document.getElementById('formTanggalMulai').value = '';
        document.getElementById('formTanggalSelesai').value = '';
        document.getElementById('formTipeRate').value = '';
        document.getElementById('formMerekUtama').value = ''; // Reset Dropdown Merek
        document.getElementById('formDeskripsi').value = '';
        document.getElementById('formSow').value = '';
        document.getElementById('formFileBrief').value = ''; 
        document.getElementById('formTargetVideoCampaign').value = '';
        document.getElementById('formMaksimalAffiliator').value = '';
        
        if (editFileHint) editFileHint.classList.add('hidden');
    } 
    else if (mode === 'edit' && data) {
        title.innerText = "Edit Aturan Program Campaign";
        form.action = `/campaign/${data.id}`; 
        methodContainer.innerHTML = `<input type="hidden" name="_method" value="PUT">`;
        
        document.getElementById('formNamaCampaign').value = data.nama_campaign;
        document.getElementById('formTanggalMulai').value = data.tanggal_mulai;
        document.getElementById('formTanggalSelesai').value = data.tanggal_selesai;
        document.getElementById('formTipeRate').value = data.tipe_rate ?? '';
        document.getElementById('formDeskripsi').value = data.deskripsi ?? '';
        document.getElementById('formSow').value = data.sow ?? '';
        document.getElementById('formFileBrief').value = ''; 
        document.getElementById('formTargetVideoCampaign').value = data.jumlah_allvideo ?? '';
        document.getElementById('formMaksimalAffiliator').value = data.jumlah_affiliator ?? '';

        if (editFileHint) editFileHint.classList.remove('hidden');

        // Populasi Platform JSON Meta
        if (data.platform) {
            const platformObj = typeof data.platform === 'string' ? JSON.parse(data.platform) : data.platform;
            Object.keys(platformObj).forEach(platformName => {
                const checkbox = document.querySelector(`input[name="platform_chosen[]"][value="${platformName}"]`);
                if (checkbox) {
                    checkbox.checked = true;
                    togglePlatformCriteria(platformName); 
                    
                    const followersInput = document.querySelector(`input[name="platform_meta[${platformName}][followers]"]`);
                    const gmvInput = document.querySelector(`input[name="platform_meta[${platformName}][gmv]"]`);
                    if (followersInput) followersInput.value = platformObj[platformName].followers ?? '';
                    if (gmvInput) gmvInput.value = platformObj[platformName].gmv ?? '';
                }
            });
        }

        // Otomatisasi pembacaan Merek Terikat dari item produk pertama saat mode EDIT
        if (data.produk_array && data.produk_array.length > 0) {
            const firstProductId = data.produk_array[0].id_produk;
            const matchingProd = masterProducts.find(p => p.id == firstProductId);
            if (matchingProd) {
                // Set value dropdown Merek Utama sesuai database relasional (merek_id)
                document.getElementById('formMerekUtama').value = matchingProd.merek_id; 
                unlockProductSection();
            }

            // Render ulang seluruh item list produk yang tersimpan
            data.produk_array.forEach(item => { addProdukRow(item); });
        }
    }

    modal.classList.remove('hidden');
    modal.classList.add('flex'); 
    document.body.style.overflow = 'hidden';
}

function handleMerekUtamaChange() {
    const merekId = document.getElementById('formMerekUtama').value;
    const wrapper = document.getElementById('produk-wrapper');
    
    // Setiap kali entitas merek diganti, bersihkan list baris lama agar tidak cross-data
    wrapper.innerHTML = '';
    rowIndex = 0;

    if (merekId !== '') {
        unlockProductSection();
        addProdukRow(); // Inisialisasi baris pertama otomatis setelah terbuka
    } else {
        lockProductSection();
    }
}

function unlockProductSection() {
    const btn = document.getElementById('btnTambahProduk');
    btn.disabled = false;
    btn.classList.remove('bg-gray-100', 'text-gray-400', 'cursor-not-allowed');
    btn.classList.add('bg-blue-50', 'text-[#003da5]', 'hover:bg-blue-100');
}

function lockProductSection() {
    const btn = document.getElementById('btnTambahProduk');
    btn.disabled = true;
    btn.classList.add('bg-gray-100', 'text-gray-400', 'cursor-not-allowed');
    btn.classList.remove('bg-blue-50', 'text-[#003da5]', 'hover:bg-blue-100');
}

function togglePlatformCriteria(platformName) {
    const checkbox = document.querySelector(`input[value="${platformName}"]`);
    const criteriaDiv = document.getElementById(`criteria_${platformName}`);
    if (checkbox && checkbox.checked) {
        criteriaDiv.classList.remove('hidden'); criteriaDiv.classList.add('grid');
    } else if (criteriaDiv) {
        criteriaDiv.classList.add('hidden'); criteriaDiv.classList.remove('grid');
        document.querySelectorAll(`#criteria_${platformName} input`).forEach(input => input.value = '');
    }
}

function addProdukRow(selectedItem = null) {
    const wrapper = document.getElementById('produk-wrapper');
    const selectedMerekId = document.getElementById('formMerekUtama').value;

    if (!selectedMerekId) return; // Keamanan tambahan jika dipanggil paksa

    const row = document.createElement('div');
    row.className = "grid grid-cols-1 sm:grid-cols-12 gap-3 p-3 bg-gray-50 rounded-xl border border-gray-200/60 relative items-end produk-item";

    // FILTER HANYA PRODUK YANG MEMILIKI MEREK_ID YANG SAMA
    let productOptions = `<option value="">-- Pilih Produk --</option>`;
    masterProducts.forEach(prod => {
        // Ganti 'prod.merek_id' jika nama kolom di tabel produk Anda berbeda
        if (prod.merek_id == selectedMerekId) {
            const isSelected = selectedItem && selectedItem.id_produk == prod.id ? 'selected' : '';
            productOptions += `<option value="${prod.id}" ${isSelected}>${prod.nama_produk}</option>`;
        }
    });

    const vVal = selectedItem ? selectedItem.jumlah_video : '';
    const kVal = selectedItem ? selectedItem.komisi : '';

    row.innerHTML = `
        <div class="sm:col-span-6">
            <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1">Produk</label>
            <select name="produk[${rowIndex}][id_produk]" required class="w-full px-3 py-1.5 bg-white rounded-lg border border-gray-200 text-xs focus:outline-none focus:border-[#003da5]">
                ${productOptions}
            </select>
        </div>
        <div class="sm:col-span-2">
            <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1">Target Video</label>
            <input type="number" name="produk[${rowIndex}][jumlah_video]" min="1" required value="${vVal}" placeholder="Cth: 3" class="w-full px-3 py-1.5 bg-white rounded-lg border border-gray-200 text-xs focus:outline-none focus:border-[#003da5]">
        </div>
        <div class="sm:col-span-3">
            <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1">Komisi (%)</label>
            <input type="number" step="0.01" name="produk[${rowIndex}][komisi]" min="0" required value="${kVal}" placeholder="Cth: 10" class="w-full px-3 py-1.5 bg-white rounded-lg border border-gray-200 text-xs focus:outline-none focus:border-[#003da5]">
        </div>
        <div class="sm:col-span-1 text-right">
            <button type="button" onclick="removeRow(this)" class="p-1.5 text-red-500 hover:bg-red-50 rounded-lg transition inline-flex items-center justify-center cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-16v1a1 1 0 001 1h3m-6 0a1 1 0 001-1V4a1 1 0 00-1-1h-3a1 1 0 00-1 1v1M4 7h16"></path></svg>
            </button>
        </div>
    `;
    wrapper.appendChild(row);
    rowIndex++;
}

function filterProductByBrand(brandSelectElement, targetIndex) {
    const selectedBrand = brandSelectElement.value;
    const productSelect = document.getElementById(`select_prod_${targetIndex}`);
    
    // Kosongkan dan set default option
    productSelect.innerHTML = `<option value="">-- Pilih Produk --</option>`;

    // Saring list produk berdasarkan merek terikat
    masterProducts.forEach(prod => {
        if (selectedBrand === '' || prod.merek === selectedBrand) {
            const option = document.createElement('option');
            option.value = prod.id;
            option.text = prod.nama_produk;
            productSelect.appendChild(option);
        }
    });
}

function removeRow(button) {
    const rows = document.getElementsByClassName('produk-item');
    if (rows.length > 1) { button.closest('.produk-item').remove(); } 
    else { alert('Campaign minimal harus mengikat 1 item produk.'); }
}

function closeCampaignModal() {
    const modal = document.getElementById('campaignModal');
    modal.classList.add('hidden'); modal.classList.remove('flex'); document.body.style.overflow = '';
}

function openDetailModal(data) {
    document.getElementById('detailTitle').innerText = data.nama_campaign;
    
    const options = { day: '2-digit', month: 'short', year: 'numeric' };
    const tglMulai = new Date(data.tanggal_mulai).toLocaleDateString('id-ID', options);
    const tglSelesai = new Date(data.tanggal_selesai).toLocaleDateString('id-ID', options);
    
    document.getElementById('detailTanggalMulai').innerText = "📅 " + tglMulai;
    document.getElementById('detailTanggalSelesai').innerText = "📅 " + tglSelesai;

    // Tambahan render untuk field baru di dalam detail modal Anda jika ada element targetnya:
    if(document.getElementById('detailTipeRate')) {
        document.getElementById('detailTipeRate').innerText = data.tipe_rate ?? '-';
    }
    if(document.getElementById('detailDeskripsi')) {
        document.getElementById('detailDeskripsi').innerText = data.deskripsi ?? '-';
    }
    if(document.getElementById('detailSow')) {
        document.getElementById('detailSow').innerText = data.sow ?? '-';
    }

    const container = document.getElementById('detailProdukContainer');
    container.innerHTML = ''; 

    if (data.produk_array && data.produk_array.length > 0) {
        data.produk_array.forEach(item => {
            const produkAsli = masterProducts.find(p => p.id == item.id_produk);
            const namaProduk = produkAsli ? produkAsli.nama_produk : 'Produk Tidak Diketahui';

            container.innerHTML += `
                <div class="p-3 bg-white border border-gray-200 rounded-xl flex items-center justify-between gap-4 shadow-2xs">
                    <div class="min-w-0 flex-1">
                        <span class="font-bold text-gray-800 text-xs block truncate">${namaProduk}</span>
                        <span class="text-[10px] text-gray-400 block mt-0.5">ID Produk: #PROD-${item.id_produk}</span>
                    </div>
                    <div class="flex items-center gap-3 shrink-0">
                        <div class="text-center bg-indigo-50/50 border border-indigo-100 px-2.5 py-1 rounded-lg">
                            <span class="block text-[9px] font-bold text-indigo-400 uppercase">Target</span>
                            <span class="text-xs font-bold text-indigo-700 font-mono">${item.jumlah_video} Video</span>
                        </div>
                        <div class="text-center bg-emerald-50/50 border border-emerald-100 px-2.5 py-1 rounded-lg">
                            <span class="block text-[9px] font-bold text-emerald-400 uppercase">Komisi</span>
                            <span class="text-xs font-bold text-emerald-700 font-mono">${item.komisi}%</span>
                        </div>
                    </div>
                </div>
            `;
        });
    } else {
        container.innerHTML = `<p class="text-center text-xs text-gray-400 py-4">Tidak ada produk terikat pada campaign ini.</p>`;
    }

    const modal = document.getElementById('detailCampaignModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    document.body.style.overflow = 'hidden';
}

// Menutup modal detail
function closeDetailModal() {
    const modal = document.getElementById('detailCampaignModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    document.body.style.overflow = '';
}

function filterCampaigns() {
    // 1. Dapatkan parameter value input filter
    const keyword = document.getElementById('searchCampaignInput').value.toLowerCase();
    const selectedStatus = document.getElementById('filterStatusSelect').value;

    // 2. Tarik semua baris data kempen
    const rows = document.getElementsByClassName('campaign-row');
    const noResultsRow = document.getElementById('noCampaignResultsRow');
    let visibleCount = 0;

    for (let i = 0; i < rows.length; i++) {
        const row = rows[i];
        
        // Cek Nama Campaign
        const campaignName = row.getElementsByClassName('campaign-name')[0].textContent.toLowerCase();
        const matchesSearch = campaignName.includes(keyword);

        // Cek Atribut Status
        const rowStatus = row.getAttribute('data-status');
        const matchesStatus = selectedStatus === "" || rowStatus === selectedStatus;

        // Kombinasikan evaluasi filter
        if (matchesSearch && matchesStatus) {
            row.classList.remove('hidden');
            visibleCount++;
        } else {
            row.classList.add('hidden');
        }
    }

    // Kelola display row penanda hasil kosong
    if (visibleCount === 0 && rows.length > 0) {
        if (noResultsRow) noResultsRow.classList.remove('hidden');
    } else {
        if (noResultsRow) noResultsRow.classList.add('hidden');
    }
}

</script>
@endsection