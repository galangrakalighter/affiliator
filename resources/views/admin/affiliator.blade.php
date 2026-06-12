@extends('app')

@section('content')
<div class="min-h-screen bg-gray-50 flex flex-col">

    @include('navbar')

    <main class="flex-1 max-w-7xl w-full mx-auto p-4 sm:p-6 lg:p-8 space-y-6 overflow-y-auto">
        
        <div class="border-b border-gray-200 pb-5 flex flex-col md:flex-row md:justify-between md:items-center gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-800 tracking-tight">Direktori Affiliator</h1>
                <p class="text-sm text-gray-500 mt-1">Memantau seluruh jaringan kreator konten dan performa matriks akun yang telah terdaftar.</p>
            </div>
            
            <div class="grid grid-cols-2 sm:flex sm:items-center gap-2.5 w-full md:w-auto">
                <div class="relative col-span-2 sm:w-60">
                    <input type="text" id="searchAffiliatorInput" onkeyup="filterAffiliators()" placeholder="Cari nama, email, sosmed..." class="w-full pl-9 pr-4 py-2 text-xs rounded-xl bg-white border border-gray-200 focus:outline-none focus:border-blue-500 text-gray-700 placeholder-gray-400 shadow-sm transition">
                    <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none">
                        <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                </div>

                <select id="filterFollowersSelect" onchange="filterAffiliators()" class="px-3 py-2 text-xs rounded-xl bg-white border border-gray-200 focus:outline-none focus:border-blue-500 text-gray-700 shadow-sm transition cursor-pointer">
                    <option value="">Followers TikTok (Semua)</option>
                    <option value="under_10k">< 10 Ribu</option>
                    <option value="10k_50k">10 Ribu - 50 Ribu</option>
                    <option value="50k_100k">50 Ribu - 100 Ribu</option>
                    <option value="over_100k">> 100 Ribu</option>
                </select>

                <select id="filterGmvTtSelect" onchange="filterAffiliators()" class="px-3 py-2 text-xs rounded-xl bg-white border border-gray-200 focus:outline-none focus:border-blue-500 text-gray-700 shadow-sm transition cursor-pointer">
                    <option value="">GMV TikTok (Semua)</option>
                    <option value="under_5m">< 5 Juta</option>
                    <option value="5m_25m">5 Juta - 25 Juta</option>
                    <option value="25m_100m">25 Juta - 100 Juta</option>
                    <option value="over_100m">> 100 Juta</option>
                </select>

                <select id="filterGmvShopeeSelect" onchange="filterAffiliators()" class="px-3 py-2 text-xs rounded-xl bg-white border border-gray-200 focus:outline-none focus:border-blue-500 text-gray-700 shadow-sm transition cursor-pointer">
                    <option value="">GMV Shopee (Semua)</option>
                    <option value="under_5m">< 5 Juta</option>
                    <option value="5m_25m">5 Juta - 25 Juta</option>
                    <option value="25m_100m">25 Juta - 100 Juta</option>
                    <option value="over_100m">> 100 Juta</option>
                </select>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse" id="affiliatorTable">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200 text-[11px] font-bold text-gray-500 uppercase tracking-wider">
                            <th class="px-6 py-4">Data Personal / Kontak</th>
                            <th class="px-6 py-4">Metrik TikTok</th>
                            <th class="px-6 py-4">Metrik Instagram</th>
                            <th class="px-6 py-4">Metrik Shopee</th>
                            <th class="px-6 py-4">Domisili & Gender</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm text-gray-700">
                        @forelse($affiliators as $aff)
                            <tr class="affiliator-row hover:bg-gray-50/80 transition" 
                                data-foll-tt="{{ $aff->foll_tiktok ?? 0 }}"
                                data-gmv-tt="{{ $aff->gmv_tt ?? 0 }}"
                                data-gmv-shopee="{{ $aff->gmv_shopee ?? 0 }}">
                                
                                <td class="px-6 py-4 space-y-1">
                                    <p class="font-bold text-gray-900 text-base search-field">{{ $aff->name }}</p>
                                    <p class="text-xs text-gray-400 search-field">{{ $aff->email }}</p>
                                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $aff->contact) }}" target="_blank" class="inline-flex items-center gap-1 text-xs text-emerald-600 font-semibold mt-1 hover:underline">
                                        <span>🟢 WhatsApp: <span class="search-field">{{ $aff->contact }}</span></span>
                                    </a>
                                </td>

                                <td class="px-6 py-4 text-xs space-y-1">
                                    @if($aff->nama_tiktok)
                                        <p class="font-bold text-gray-800">@ <span class="search-field">{{ $aff->nama_tiktok }}</span></p>
                                        <p class="text-gray-500">{{ number_format($aff->foll_tiktok ?? 0) }} Followers</p>
                                        <p class="text-emerald-600 font-medium">GMV: Rp {{ number_format($aff->gmv_tt ?? 0) }}</p>
                                        <a href="{{ $aff->url_tiktok }}" target="_blank" class="text-[10px] text-blue-500 hover:underline block pt-0.5">Buka Profil ↗</a>
                                    @else
                                        <span class="text-gray-400 italic">Tidak Terhubung</span>
                                    @endif
                                </td>

                                <td class="px-6 py-4 text-xs space-y-1">
                                    @if($aff->nama_ig)
                                        <p class="font-bold text-gray-800">@ <span class="search-field">{{ $aff->nama_ig }}</span></p>
                                        <p class="text-gray-500">{{ number_format($aff->foll_ig ?? 0) }} Followers</p>
                                        <a href="{{ $aff->url_ig }}" target="_blank" class="text-[10px] text-blue-500 hover:underline block pt-1">Buka Profil ↗</a>
                                    @else
                                        <span class="text-gray-400 italic">Tidak Terhubung</span>
                                    @endif
                                </td>

                                <td class="px-6 py-4 text-xs space-y-1">
                                    @if($aff->nama_shopee)
                                        <p class="font-bold text-gray-800">🛍️ <span class="search-field">{{ $aff->nama_shopee }}</span></p>
                                        <p class="text-gray-500">{{ number_format($aff->foll_shopee ?? 0) }} Followers</p>
                                        <p class="text-orange-600 font-medium">GMV: Rp {{ number_format($aff->gmv_shopee ?? 0) }}</p>
                                        <a href="{{ $aff->url_shopee }}" target="_blank" class="text-[10px] text-blue-500 hover:underline block pt-0.5">Buka Toko ↗</a>
                                    @else
                                        <span class="text-gray-400 italic">Tidak Terhubung</span>
                                    @endif
                                </td>

                                <td class="px-6 py-4 text-xs space-y-1">
                                    <p class="font-semibold text-gray-700 bg-gray-100 px-2 py-1 rounded-lg inline-block search-field">{{ $aff->provinsi }}</p>
                                    <p class="text-gray-400 font-medium pt-1">Gender: <span class="text-gray-700 font-semibold">{{ $aff->gender }}</span></p>
                                    <p class="text-[10px] text-gray-400 pt-2">Daftar: {{ date('d M Y', strtotime($aff->created_at)) }}</p>
                                </td>

                            </tr>
                        @empty
                            <tr id="emptyStateRow">
                                <td colspan="5" class="text-center py-16 text-sm text-gray-400">
                                    Belum ada data affiliator/kreator yang melakukan registrasi ke dalam sistem.
                                </td>
                            </tr>
                        @endforelse
                        
                        <tr id="noResultsRow" class="hidden">
                            <td colspan="5" class="text-center py-16 text-sm text-gray-400 italic bg-gray-50/30">
                                Tidak ada data affiliator yang cocok dengan parameter filter metrik Anda.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

    </main>
</div>
<script>
function filterAffiliators() {
    // 1. Ambil Parameter Pilihan Filter
    const keyword = document.getElementById('searchAffiliatorInput').value.toLowerCase();
    const selectedFoll = document.getElementById('filterFollowersSelect').value;
    const selectedGmvTt = document.getElementById('filterGmvTtSelect').value;
    const selectedGmvShopee = document.getElementById('filterGmvShopeeSelect').value;

    const rows = document.getElementsByClassName('affiliator-row');
    const noResultsRow = document.getElementById('noResultsRow');
    let visibleCount = 0;

    for (let i = 0; i < rows.length; i++) {
        const row = rows[i];

        // ==========================================
        // 1. FILTER TEXT SEARCH (Nama, Email, Sosmed)
        // ==========================================
        const searchFields = row.getElementsByClassName('search-field');
        let textCombined = "";
        for (let j = 0; j < searchFields.length; j++) {
            textCombined += searchFields[j].textContent.toLowerCase() + " ";
        }
        const matchesSearch = textCombined.includes(keyword);

        // ==========================================
        // 2. FILTER RENTANG FOLLOWERS TIKTOK
        // ==========================================
        const valFollTt = parseInt(row.getAttribute('data-foll-tt')) || 0;
        let matchesFoll = true;
        
        if (selectedFoll === 'under_10k' && valFollTt >= 10000) matchesFoll = false;
        else if (selectedFoll === '10k_50k' && (valFollTt < 10000 || valFollTt > 50000)) matchesFoll = false;
        else if (selectedFoll === '50k_100k' && (valFollTt < 50000 || valFollTt > 100000)) matchesFoll = false;
        else if (selectedFoll === 'over_100k' && valFollTt <= 100000) matchesFoll = false;

        // ==========================================
        // 3. FILTER RENTANG GMV TIKTOK
        // ==========================================
        const valGmvTt = parseFloat(row.getAttribute('data-gmv-tt')) || 0;
        let matchesGmvTt = true;

        if (selectedGmvTt === 'under_5m' && valGmvTt >= 5000000) matchesGmvTt = false;
        else if (selectedGmvTt === '5m_25m' && (valGmvTt < 5000000 || valGmvTt > 25000000)) matchesGmvTt = false;
        else if (selectedGmvTt === '25m_100m' && (valGmvTt < 25000000 || valGmvTt > 100000000)) matchesGmvTt = false;
        else if (selectedGmvTt === 'over_100m' && valGmvTt <= 100000000) matchesGmvTt = false;

        // ==========================================
        // 4. FILTER RENTANG GMV SHOPEE
        // ==========================================
        const valGmvShopee = parseFloat(row.getAttribute('data-gmv-shopee')) || 0;
        let matchesGmvShopee = true;

        if (selectedGmvShopee === 'under_5m' && valGmvShopee >= 5000000) matchesGmvShopee = false;
        else if (selectedGmvShopee === '5m_25m' && (valGmvShopee < 5000000 || valGmvShopee > 25000000)) matchesGmvShopee = false;
        else if (selectedGmvShopee === '25m_100m' && (valGmvShopee < 25000000 || valGmvShopee > 100000000)) matchesGmvShopee = false;
        else if (selectedGmvShopee === 'over_100m' && valGmvShopee <= 100000000) matchesGmvShopee = false;


        // ==========================================
        // KEPUTUSAN AKHIR VISIBILITAS BARIS TABEL
        // ==========================================
        if (matchesSearch && matchesFoll && matchesGmvTt && matchesGmvShopee) {
            row.classList.remove('hidden');
            visibleCount++;
        } else {
            row.classList.add('hidden');
        }
    }

    // Tampilkan informasi jika hasil filter kosong
    if (visibleCount === 0 && rows.length > 0) {
        if(noResultsRow) noResultsRow.classList.remove('hidden');
    } else {
        if(noResultsRow) noResultsRow.classList.add('hidden');
    }
}
</script>
@endsection