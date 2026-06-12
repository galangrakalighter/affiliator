@extends('app')

@section('content')
<div class="min-h-screen bg-gray-50 flex flex-col">
    @include('navbar') 
    
    <main class="flex-1 max-w-7xl w-full mx-auto p-4 sm:p-6 lg:p-8 space-y-6">

        <div class="border-b border-gray-200 pb-5">
            <h2 class="text-2xl font-bold text-gray-950 tracking-tight">Campaign Pemasaran Aktif</h2>
            <p class="text-sm text-gray-500 mt-1">Berikut adalah daftar program campaign yang sedang berjalan. Pilih dan penuhi target video untuk mengklaim komisi Anda.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($activeCampaigns as $campaign)
            @php
                // 1. Cek status pendaftaran affiliator saat ini
                $hasRegistered = array_key_exists($campaign->id, $joinedCampaignIds);
                $isApproved = $hasRegistered && $joinedCampaignIds[$campaign->id];
                
                // 2. Cek status limit kuota pendaftar untuk tombol pendaftaran baru
                $currentJoinedCount = (int) ($campaign->affiliator_saat_ini ?? 0);
                $maxQuotaLimit = (int) ($campaign->jumlah_affiliator ?? 1);
                $isQuotaFull = !$hasRegistered && ($currentJoinedCount >= $maxQuotaLimit);

                // 3. Hitung rasio kemajuan total video terkumpul untuk tim internal
                $currentVideosUploaded = (int) ($campaign->video_saat_ini ?? 0);
                $targetCampaignVideos = (int) ($campaign->jumlah_allvideo ?? 1);
                $videoProgressPercent = min(100, round(($currentVideosUploaded / $targetCampaignVideos) * 100));

                // Cek Kualifikasi
                
            @endphp
            
            <div class="bg-white rounded-3xl border {{ $isApproved ? 'border-[#003da5]/30 ring-1 ring-[#003da5]/5 cursor-pointer hover:border-[#003da5]' : ($hasRegistered ? 'border-amber-200 bg-amber-50/10' : ($isQuotaFull ? 'border-gray-200 bg-gray-50/40 opacity-85' : 'border-gray-100')) }} shadow-xs hover:shadow-md transition-all duration-300 flex flex-col justify-between overflow-hidden group relative">
                
                @if($isApproved)
                    <a href="{{ route('affiliator.campaign.detail', $campaign->id) }}" class="absolute inset-0 z-10" title="Buka Dashboard Campaign"></a>
                @endif
                
                <div class="p-6 space-y-4">
                    <div class="flex items-center justify-between gap-2">
                        @if($isApproved)
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-blue-50 text-[#003da5] rounded-xl text-xs font-bold uppercase tracking-wider">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#003da5]"></span>
                                Sedang Diikuti
                            </span>
                        @elseif($hasRegistered)
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-amber-50 text-amber-700 rounded-xl text-xs font-bold uppercase tracking-wider animate-pulse">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                Menunggu Approval
                            </span>
                        @elseif($isQuotaFull)
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-red-50 text-red-700 rounded-xl text-xs font-bold uppercase tracking-wider">
                                <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>
                                Kuota Penuh
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-emerald-50 text-emerald-700 rounded-xl text-xs font-bold uppercase tracking-wider">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                Tersedia Slot
                            </span>
                        @endif
                        
                        <span class="text-[11px] text-gray-400 font-medium">Ref: #CP-{{ $campaign->id }}</span>
                    </div>

                    <div>
                        <h3 class="text-lg font-extrabold text-gray-900 {{ $isApproved ? 'group-hover:text-[#003da5]' : '' }} transition duration-200">
                            {{ $campaign->nama_campaign }}
                        </h3>
                        <p class="text-xs text-amber-600 font-semibold mt-1.5 flex items-center gap-1">
                            ⏳ Berakhir pada: {{ date('d M Y', strtotime($campaign->tanggal_selesai)) }}
                        </p>
                    </div>

                    <div class="p-3.5 bg-slate-50 rounded-2xl border border-slate-100 space-y-3 relative z-20">
                        <div class="flex items-center justify-between text-xs">
                            <span class="text-gray-400 font-medium">Slot Affiliator Terdaftar:</span>
                            <span class="font-bold text-gray-800 font-mono">{{ $currentJoinedCount }} / {{ $maxQuotaLimit }} Slot</span>
                        </div>
                    </div>
                </div>

                <div class="p-6 bg-gray-50 border-t border-gray-100 flex items-center justify-between gap-4 relative z-20">
                    <div class="text-xs text-gray-400">
                        Periode: <span class="block font-semibold text-gray-600">{{ date('d/m', strtotime($campaign->tanggal_mulai)) }} - {{ date('d/m/y', strtotime($campaign->tanggal_selesai)) }}</span>
                    </div>

                    @if($isApproved)
                        <div class="text-right">
                            <span class="text-xs font-bold text-emerald-600 flex items-center gap-1">
                                Masuk Workspace →
                            </span>
                        </div>
                    @elseif($hasRegistered)
                        <div class="text-right">
                            <span class="text-xs font-bold text-amber-600 flex items-center gap-1">
                                Menunggu Review
                            </span>
                        </div>
                    @elseif($isQuotaFull)
                        <div class="text-right">
                            <button type="button" disabled class="px-4 py-2 bg-gray-200 text-gray-400 text-xs font-bold rounded-xl cursor-not-allowed">
                                Kuota Habis
                            </button>
                        </div>
                    @else
                        <button type="button" onclick="openCampaignModal('{{ $campaign->id }}')" class="px-4 py-2 bg-[#003da5] hover:bg-[#002060] text-white text-xs font-bold rounded-xl transition shadow-xs cursor-pointer">
                            Lihat Detail & Gabung
                        </button>
                    @endif
                </div>

            </div>

            @if(!$hasRegistered && !$isQuotaFull)
            <div id="modal-campaign-{{ $campaign->id }}" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
                <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                    
                    <div class="fixed inset-0 bg-gray-900/60 backdrop-blur-xs transition-opacity" onclick="closeCampaignModal('{{ $campaign->id }}')"></div>
                    <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                    <form action="{{ route('affiliator.campaign.join') }}" method="POST" onsubmit="return validateProductSelection('{{ $campaign->id }}')" class="inline-block align-bottom bg-white rounded-3xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full border border-gray-100">
                        @csrf
                        <input type="hidden" name="id_campaign" value="{{ $campaign->id }}">

                        <div class="px-6 py-4 bg-gray-50 border-b border-gray-100 flex justify-between items-center">
                            <div>
                                <h3 class="text-lg font-extrabold text-gray-900">
                                    {{ $campaign->nama_campaign }}
                                </h3>
                                <p class="text-xs text-gray-400 mt-0.5">Ref: #CP-{{ $campaign->id }}</p>
                            </div>
                            <button type="button" onclick="closeCampaignModal('{{ $campaign->id }}')" class="p-1.5 bg-gray-200/50 hover:bg-gray-200 text-gray-500 rounded-xl transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            </button>
                        </div>

                        <div class="px-4 bg-gray-50 border-b border-gray-100 flex gap-1 overflow-x-auto scrollbar-none snap-x">
                            <button type="button" id="tab-btn-desc-{{ $campaign->id }}" onclick="switchFiveTab('{{ $campaign->id }}', 'desc')" class="snap-mini shrink-0 border-b-2 border-[#003da5] text-[#003da5] px-3 py-3 text-xs font-bold transition focus:outline-none">
                                📑 Deskripsi
                            </button>
                            <button type="button" id="tab-btn-sow-{{ $campaign->id }}" onclick="switchFiveTab('{{ $campaign->id }}', 'sow')" class="snap-mini shrink-0 border-b-2 border-transparent text-gray-400 hover:text-gray-600 px-3 py-3 text-xs font-bold transition focus:outline-none">
                                📝 SOW
                            </button>
                            <button type="button" id="tab-btn-brief-{{ $campaign->id }}" onclick="switchFiveTab('{{ $campaign->id }}', 'brief')" class="snap-mini shrink-0 border-b-2 border-transparent text-gray-400 hover:text-gray-600 px-3 py-3 text-xs font-bold transition focus:outline-none">
                                📁 File Brief
                            </button>
                            <button type="button" id="tab-btn-rate-{{ $campaign->id }}" onclick="switchFiveTab('{{ $campaign->id }}', 'rate')" class="snap-mini shrink-0 border-b-2 border-transparent text-gray-400 hover:text-gray-600 px-3 py-3 text-xs font-bold transition focus:outline-none">
                                💰 Tipe Rate
                            </button>
                            <button type="button" id="tab-btn-prod-{{ $campaign->id }}" onclick="switchFiveTab('{{ $campaign->id }}', 'prod')" class="snap-mini shrink-0 border-b-2 border-transparent text-amber-500 hover:text-amber-600 px-3 py-3 text-xs font-bold transition focus:outline-none">
                                📦 Pilih Produk Target ★
                            </button>
                        </div>

                        <div class="p-6 max-h-[50vh] overflow-y-auto">
                            
                            <div id="tab-pane-desc-{{ $campaign->id }}" class="space-y-2">
                                <h4 class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Tentang Program Ini:</h4>
                                <div class="text-sm text-gray-700 bg-gray-50 p-4 rounded-2xl border border-gray-100 leading-relaxed whitespace-pre-line">
                                    {{ $campaign->deskripsi ?? 'Tidak ada deskripsi tambahan untuk program ini.' }}
                                </div>
                            </div>

                            <div id="tab-pane-sow-{{ $campaign->id }}" class="space-y-2 hidden">
                                <h4 class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Kewajiban Konten (SOW):</h4>
                                <div class="text-sm text-gray-700 bg-gray-50 p-4 rounded-2xl border border-gray-100 leading-relaxed whitespace-pre-line">
                                    {{ $campaign->sow ?? "1. Mengunggah konten video kreatif original.\n2. Menyematkan tautan produk afiliasi resmi.\n3. Menjaga durasi keaktifan video minimal 30 hari." }}
                                </div>
                            </div>

                            <div id="tab-pane-brief-{{ $campaign->id }}" class="space-y-3 hidden">
                                <h4 class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Unduh Dokumen Panduan Konten:</h4>
                                @if(!empty($campaign->file_brief))
                                    <a href="{{ asset('storage/' . $campaign->file_brief) }}" target="_blank" class="inline-flex items-center gap-2.5 px-4 py-3 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 text-emerald-800 rounded-2xl text-xs font-bold transition w-full">
                                        <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                        Buka & Unduh File Berkas Brief Utama (.PDF / .JPG)
                                    </a>
                                @else
                                    <div class="p-4 text-center bg-gray-50 border border-dashed border-gray-200 rounded-2xl text-xs text-gray-400">
                                        Tidak ada file lampiran asset/brief khusus dari admin.
                                    </div>
                                @endif
                            </div>

                            <div id="tab-pane-rate-{{ $campaign->id }}" class="space-y-3 hidden">
                                <h4 class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Sistem Kontrak Pembayaran:</h4>
                                <div class="p-4 bg-indigo-50/70 border border-indigo-100 text-indigo-950 rounded-2xl">
                                    <span class="block text-[10px] font-bold text-indigo-500 uppercase tracking-wider mb-0.5">Tipe Kontrak Kemitraan</span>
                                    <p class="text-base font-extrabold">{{ $campaign->tipe_rate ?? 'Cost Per Sale (CPS) / Pembagian Komisi Penjualan' }}</p>
                                    <p class="text-xs text-indigo-700/80 mt-2 leading-relaxed">Nilai rate ditentukan secara proporsional sesuai dengan performa tautan keranjang yang disematkan di dalam video kreatif Anda.</p>
                                </div>
                            </div>

                            <div id="tab-pane-prod-{{ $campaign->id }}" class="space-y-3 hidden">
                                <div class="bg-blue-50 border border-blue-200 p-3 rounded-xl text-[11px] text-blue-800 leading-relaxed">
                                    💡 <strong>PILIH PRODUK AFFILIATE:</strong> Silakan centang satu atau beberapa produk di bawah ini yang ingin Anda daftarkan ke dalam program penjualan video Anda.
                                </div>
                                
                                <div class="space-y-2">
                                    @foreach($campaign->produk_array as $index => $item)
                                        @php
                                            $detailProduk = $products->get($item['id_produk']);
                                            $namaProduk = $detailProduk ? $detailProduk->nama_produk : 'Produk Terhapus';
                                        @endphp
                                        
                                        <label class="p-3 bg-gray-50 hover:bg-gray-100/70 active:bg-gray-100 rounded-2xl border border-gray-200/60 flex items-center justify-between gap-3 cursor-pointer transition select-none group/item">
                                            <div class="flex items-center gap-3 min-w-0 flex-1">
                                                <input type="checkbox" 
                                                    name="pilihan_produk[]" 
                                                    value="{{ $item['id_produk'] }}"
                                                    data-campaign="{{ $campaign->id }}"
                                                    class="w-4 h-4 rounded-md text-[#003da5] border-gray-300 focus:ring-[#003da5] cursor-pointer">
                                                
                                                <div class="min-w-0">
                                                    <p class="text-xs font-bold text-gray-800 truncate group-hover/item:text-gray-950">{{ $namaProduk }}</p>
                                                    <p class="text-[10px] text-gray-400 mt-0.5">Target Unggah: <span class="text-indigo-600 font-bold font-mono">{{ $item['jumlah_video'] }} Video</span></p>
                                                </div>
                                            </div>
                                            
                                            <div class="bg-emerald-500 text-white px-2.5 py-1 rounded-lg text-center shrink-0">
                                                <span class="block text-[8px] font-bold uppercase tracking-wide text-emerald-100">Komisi</span>
                                                <span class="text-xs font-black font-mono">{{ $item['komisi'] }}%</span>
                                            </div>
                                        </label>
                                    @endforeach
                                </div>

                                <div class="pt-2 border-t border-gray-100 space-y-1.5">
                                    <label for="boost_code-{{ $campaign->id }}" class="block text-[11px] font-bold text-gray-500 uppercase tracking-wider flex items-center gap-1">
                                        ⚡ Boost Code <span class="text-[10px] text-gray-400 font-normal lowercase">(opsional)</span>
                                    </label>
                                    <div class="relative rounded-2xl shadow-xs">
                                        <input type="text" 
                                            name="boost_code" 
                                            id="boost_code-{{ $campaign->id }}" 
                                            placeholder="Masukkan kode booster / referral jika ada..." 
                                            class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-2xl text-xs text-gray-800 placeholder-gray-400 focus:outline-none focus:border-[#003da5] focus:bg-white transition uppercase font-mono tracking-wider">
                                    </div>
                                    <p class="text-[10px] text-gray-400 leading-normal">Masukkan kode khusus untuk mendapatkan prioritas review atau penyesuaian rate bonus dari manajemen.</p>
                                </div>
                                
                                <div id="error-msg-{{ $campaign->id }}" class="hidden text-xs text-red-600 font-bold mt-2">
                                    ❌ Wajib memilih minimal 1 produk sebelum menekan tombol gabung!
                                </div>
                            </div>

                        </div>

                        <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex items-center justify-between gap-3">
                            <div class="text-[11px] text-amber-600 font-bold">
                                ⚠️ Sisa Slot: {{ $maxQuotaLimit - $currentJoinedCount }} Slot
                            </div>
                            <div class="flex gap-2">
                                <button type="button" onclick="closeCampaignModal('{{ $campaign->id }}')" class="px-4 py-2 bg-white border border-gray-200 text-gray-700 hover:bg-gray-50 text-xs font-bold rounded-xl transition cursor-pointer">
                                    Kembali
                                </button>
                                <button type="submit" class="px-4 py-2 bg-[#003da5] hover:bg-[#002060] text-white text-xs font-bold rounded-xl transition shadow-xs cursor-pointer">
                                    Konfirmasi Gabung Campaign
                                </button>
                            </div>
                        </div>

                    </form> </div>
            </div>
            @endif

            @empty
            <div class="col-span-1 md:col-span-2 lg:col-span-3 text-center py-16 bg-white border border-dashed border-gray-200 rounded-3xl">
                <div class="w-12 h-12 bg-gray-150 rounded-full flex items-center justify-center mx-auto mb-3 text-gray-400">📢</div>
                <h3 class="text-base font-bold text-gray-800">Belum Ada Campaign Aktif</h3>
                <p class="text-xs text-gray-400 mt-1 max-w-sm mx-auto">Saat ini belum ada program marketing yang berjalan.</p>
            </div>
            @endforelse
        </div>

    </main>
</div>

<script>
    function openCampaignModal(campaignId) {
        const modal = document.getElementById(`modal-campaign-${campaignId}`);
        if (modal) {
            modal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
            
            // Sembunyikan pesan error lama jika ada
            const errBox = document.getElementById(`error-msg-${campaignId}`);
            if(errBox) errBox.classList.add('hidden');
            
            switchFiveTab(campaignId, 'desc');
        }
    }

    function closeCampaignModal(campaignId) {
        const modal = document.getElementById(`modal-campaign-${campaignId}`);
        if (modal) {
            modal.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }
    }

    function switchFiveTab(campaignId, activeTabKey) {
        const tabKeys = ['desc', 'sow', 'brief', 'rate', 'prod'];
        
        tabKeys.forEach(key => {
            const pane = document.getElementById(`tab-pane-${key}-${campaignId}`);
            const btn = document.getElementById(`tab-btn-${key}-${campaignId}`);
            
            if (pane && btn) {
                if (key === activeTabKey) {
                    pane.classList.remove('hidden');
                    if (key === 'prod') {
                        // Kasih warna khusus amber/emas pada tombol produk agar menonjol
                        btn.className = "snap-mini shrink-0 border-b-2 border-amber-500 text-amber-600 px-3 py-3 text-xs font-bold transition focus:outline-none";
                    } else {
                        btn.className = "snap-mini shrink-0 border-b-2 border-[#003da5] text-[#003da5] px-3 py-3 text-xs font-bold transition focus:outline-none";
                    }
                } else {
                    pane.classList.add('hidden');
                    if (key === 'prod') {
                        btn.className = "snap-mini shrink-0 border-b-2 border-transparent text-amber-400/80 hover:text-amber-500 px-3 py-3 text-xs font-bold transition focus:outline-none";
                    } else {
                        btn.className = "snap-mini shrink-0 border-b-2 border-transparent text-gray-400 hover:text-gray-600 px-3 py-3 text-xs font-bold transition focus:outline-none";
                    }
                }
            }
        });
    }

    /**
     * 🛡️ VALIDASI FRONTEND: Mencegah submit jika belum memilih produk apapun
     */
    function validateProductSelection(campaignId) {
        // Cari semua checkbox yang dicentang di dalam modal campaign ini
        const checkedBoxes = document.querySelectorAll(`input[name="pilihan_produk[]"][data-campaign="${campaignId}"]:checked`);
        const errorBox = document.getElementById(`error-msg-${campaignId}`);

        if (checkedBoxes.length === 0) {
            // Jika kosong, paksa buka tab produk dan tampilkan pesan error
            switchFiveTab(campaignId, 'prod');
            if (errorBox) errorBox.classList.remove('hidden');
            return false; // Batalkan submit form
        }

        if (errorBox) errorBox.classList.add('hidden');
        return true; // Izinkan lanjut kirim data ke Controller Laravel
    }

    // Shortcut ESC untuk tutup modal
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            const openModals = document.querySelectorAll('[id^="modal-campaign-"]:not(.hidden)');
            openModals.forEach(modal => {
                const id = modal.id.replace('modal-campaign-', '');
                closeCampaignModal(id);
            });
        }
    });
</script>
@endsection