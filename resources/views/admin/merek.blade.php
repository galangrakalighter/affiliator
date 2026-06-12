@extends('app')

@section('content')
<div class="min-h-screen bg-gray-50 flex flex-col">

    @include('navbar')
    <main class="flex-1 max-w-7xl w-full mx-auto p-4 sm:p-6 lg:p-8 space-y-10 overflow-y-auto">
        
        @if(session('success'))
            <div class="bg-emerald-500 text-white p-4 rounded-2xl shadow-md text-sm text-center font-medium animate-fade-in">{{ session('success') }}</div>
        @endif

        <section class="space-y-4">
            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-6 bg-[#003da5] rounded-full"></span>
                    <h2 class="text-lg font-bold text-gray-800">Daftar Merek Korporasi</h2>
                </div>
                
                <div class="flex items-center gap-3">
                    <div class="relative w-full sm:w-60">
                        <input type="text" id="searchBrandInput" onkeyup="filterBrandsOnly()" placeholder="Cari nama merek..." class="w-full pl-9 pr-4 py-2 text-xs rounded-xl bg-white border border-gray-200 focus:outline-none focus:border-blue-500 text-gray-700 placeholder-gray-400 shadow-sm transition">
                        <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none">
                            <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </div>
                    </div>
                    <button onclick="openModal('addBrandModal')" class="px-4 py-2 bg-[#003da5] hover:bg-[#002060] text-white font-medium text-xs rounded-xl shadow-sm transition whitespace-nowrap cursor-pointer">Tambah Merek</button>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4" id="brandGridContainer">
                @forelse($brands as $brand)
                    <div class="brand-card bg-white p-5 rounded-2xl shadow-sm border border-gray-200 flex items-center justify-between group hover:border-blue-300 transition duration-200" 
                        data-brand-name="{{ $brand->nama_merek }}">
                        <div>
                            <h3 class="font-bold text-gray-800 text-base brand-card-name">{{ $brand->nama_merek }}</h3>
                            <p class="text-[11px] text-gray-400 font-medium tracking-wide uppercase">ID Merek: #{{ $brand->id }}</p>
                        </div>
                        <div class="flex gap-1 opacity-60 group-hover:opacity-100 transition">
                            <button onclick="openEditBrandModal('{{ $brand->id }}', '{{ $brand->nama_merek }}')" class="p-1.5 hover:bg-gray-100 text-blue-600 rounded-lg transition"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg></button>
                            <form action="{{ route('merek.destroy', $brand->id) }}" method="POST" onsubmit="return confirm('Hapus merek ini? Semua produk terkait juga akan terhapus secara permanen.');" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="p-1.5 hover:bg-gray-100 text-red-500 rounded-lg transition"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg></button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div id="emptyBrandState" class="col-span-full bg-white text-center py-8 rounded-2xl border border-dashed border-gray-300 text-sm text-gray-400">Belum ada data merek terdaftar.</div>
                @endforelse

                <div id="noBrandResults" class="col-span-full bg-white text-center py-8 rounded-2xl border border-dashed border-gray-300 text-sm text-gray-400 italic hidden">Tidak ada merek yang cocok dengan pencarian.</div>
            </div>
        </section>

        <section class="space-y-4">
            <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4">
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-6 bg-emerald-600 rounded-full"></span>
                    <h2 class="text-lg font-bold text-gray-800">Data Detail Produk Komersial</h2>
                </div>
                
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
                    <div class="relative flex-1 sm:w-64">
                        <input type="text" id="searchProductInput" onkeyup="filterProductsTable()" placeholder="Cari nama produk..." class="w-full pl-9 pr-4 py-2 text-xs rounded-xl bg-white border border-gray-200 focus:outline-none focus:border-emerald-500 text-gray-700 placeholder-gray-400 shadow-sm transition">
                        <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none">
                            <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </div>
                    </div>
                    
                    <select id="filterBrandSelect" onchange="filterProductsTable()" class="px-3 py-2 text-xs rounded-xl bg-white border border-gray-200 focus:outline-none focus:border-emerald-500 text-gray-700 shadow-sm transition cursor-pointer">
                        <option value="">Semua Merek</option>
                        @foreach($brands as $brand)
                            <option value="{{ $brand->nama_merek }}">{{ $brand->nama_merek }}</option>
                        @endforeach
                    </select>

                    <button onclick="openModal('addProductModal')" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-medium text-xs rounded-xl shadow-sm transition flex items-center justify-center gap-1.5 cursor-pointer whitespace-nowrap">Tambah Produk Baru</button>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse" id="productsTable">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-200 text-xs font-bold text-gray-500 uppercase tracking-wider">
                                <th class="px-6 py-4">Nama Produk</th>
                                <th class="px-6 py-4">Merek</th>
                                <th class="px-6 py-4">Harga Jual</th>
                                <th class="px-6 py-4">Link Produk</th>
                                <th class="px-6 py-4 text-right">Aksi Kontrol</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-sm text-gray-700">
                            @forelse($products as $product)
                                <tr class="product-row hover:bg-gray-50/80 transition" data-brand="{{ $product->nama_merek }}">
                                    <td class="px-6 py-4 font-semibold text-gray-900 product-name">{{ $product->nama_produk }}</td>
                                    <td class="px-6 py-4">
                                        <span class="px-2.5 py-1 bg-blue-50 text-blue-700 font-medium text-xs rounded-full">{{ $product->nama_merek }}</span>
                                    </td>
                                    <td class="px-6 py-4 font-medium text-gray-600">Rp {{ number_format($product->harga) }}</td>
                                    <td class="px-6 py-4 font-medium text-gray-600"><a href="{{ $product->link_produk }}" target="_blank" class="text-blue-600 hover:underline">Link Produk</a></td>
                                    <td class="px-6 py-4 text-right space-x-1 whitespace-nowrap">
                                        <button onclick="openEditProductModal('{{ $product->id }}', '{{ $product->nama_produk }}', '{{ $product->merek_id }}', '{{ $product->harga }}', '{{ $product->link_produk }}')" class="px-2.5 py-1.5 text-xs font-medium text-blue-600 hover:bg-blue-50 rounded-lg transition">Edit</button>
                                        <form action="{{ route('produk.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Hapus produk ini secara permanen?');" class="inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="px-2.5 py-1.5 text-xs font-medium text-red-500 hover:bg-red-50 rounded-lg transition">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr id="emptyStateRow">
                                    <td colspan="5" class="text-center py-12 text-sm text-gray-400">Data produk kosong. Silakan tambahkan komoditas produk baru.</td>
                                </tr>
                            @endforelse
                            
                            <tr id="noResultsRow" class="hidden">
                                <td colspan="5" class="text-center py-12 text-sm text-gray-400 italic bg-gray-50/30">Tidak ada produk yang cocok dengan pencarian Anda.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </main>
</div>

<div id="addBrandModal" class="fixed inset-0 bg-black/60 backdrop-blur-sm hidden items-center justify-center z-[100] p-4 animate-fade-in">
    <div class="bg-white rounded-3xl p-8 max-w-md w-full shadow-2xl relative">
        <h3 class="text-xl font-bold text-gray-800 mb-4">Tambah Merek Baru</h3>
        <form action="{{ route('merek.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Nama Merek</label>
                <input type="text" name="nama_merek" required class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:outline-none focus:border-blue-500 text-sm text-gray-700">
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeModal('addBrandModal')" class="px-4 py-2 border border-gray-200 text-gray-500 text-xs font-medium rounded-xl">Batal</button>
                <button type="submit" class="px-4 py-2 bg-[#003da5] text-white text-xs font-medium rounded-xl">Simpan</button>
            </div>
        </form>
    </div>
</div>

<div id="editBrandModal" class="fixed inset-0 bg-black/60 backdrop-blur-sm hidden items-center justify-center z-[100] p-4 animate-fade-in">
    <div class="bg-white rounded-3xl p-8 max-w-md w-full shadow-2xl relative">
        <h3 class="text-xl font-bold text-gray-800 mb-4">Edit Nama Merek</h3>
        <form id="editBrandForm" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Nama Merek</label>
                <input type="text" id="edit_nama_brand" name="nama_merek" required class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:outline-none focus:border-blue-500 text-sm text-gray-700">
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeModal('editBrandModal')" class="px-4 py-2 border border-gray-200 text-gray-500 text-xs font-medium rounded-xl">Batal</button>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white text-xs font-medium rounded-xl">Perbarui</button>
            </div>
        </form>
    </div>
</div>

<div id="addProductModal" class="fixed inset-0 bg-black/60 backdrop-blur-sm hidden items-center justify-center z-[100] p-4 animate-fade-in">
    <div class="bg-white rounded-3xl p-8 max-w-md w-full shadow-2xl relative">
        <h3 class="text-xl font-bold text-gray-800 mb-4">Tambah Produk Komersial</h3>
        <form action="{{ route('produk.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Pilih Kepemilikan Merek</label>
                <select name="merek_id" required class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:outline-none focus:border-emerald-500 text-sm text-gray-700">
                    <option value="">Pilih Merek</option>
                    @foreach($brands as $brand) <option value="{{ $brand->id }}">{{ $brand->nama_merek }}</option> @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Nama Produk</label>
                <input type="text" name="nama_produk" required class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:outline-none focus:border-emerald-500 text-sm text-gray-700">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Harga Jual (Rp)</label>
                <input type="number" name="harga" required class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:outline-none focus:border-emerald-500 text-sm text-gray-700">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Tautan / Link Produk</label>
                <input type="url" name="link_produk" placeholder="https://..." class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:outline-none focus:border-emerald-500 text-sm text-gray-700">
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeModal('addProductModal')" class="px-4 py-2 border border-gray-200 text-gray-500 text-xs font-medium rounded-xl">Batal</button>
                <button type="submit" class="px-4 py-2 bg-emerald-600 text-white text-xs font-medium rounded-xl">Simpan</button>
            </div>
        </form>
    </div>
</div>

<div id="editProductModal" class="fixed inset-0 bg-black/60 backdrop-blur-sm hidden items-center justify-center z-[100] p-4 animate-fade-in">
    <div class="bg-white rounded-3xl p-8 max-w-md w-full shadow-2xl relative">
        <h3 class="text-xl font-bold text-gray-800 mb-4">Edit Data Produk</h3>
        <form id="editProductForm" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Merek</label>
                <select id="edit_brand_id" name="merek_id" required class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:outline-none focus:border-blue-500 text-sm text-gray-700">
                    @foreach($brands as $brand) <option value="{{ $brand->id }}">{{ $brand->nama_merek }}</option> @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Nama Produk</label>
                <input type="text" id="edit_nama_produk" name="nama_produk" required class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:outline-none focus:border-blue-500 text-sm text-gray-700">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Harga Jual (Rp)</label>
                <input type="number" id="edit_harga" name="harga" required class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:outline-none focus:border-blue-500 text-sm text-gray-700">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Tautan / Link Produk</label>
                <input type="url" id="edit_link_produk" name="link_produk" placeholder="https://..." class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:outline-none focus:border-blue-500 text-sm text-gray-700">
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeModal('editProductModal')" class="px-4 py-2 border border-gray-200 text-gray-500 text-xs font-medium rounded-xl">Batal</button>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white text-xs font-medium rounded-xl">Perbarui</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openModal(id) {
        const modal = document.getElementById(id);
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeModal(id) {
        const modal = document.getElementById(id);
        modal.classList.remove('flex');
        modal.classList.add('hidden');
    }

    function openEditBrandModal(id, namaBrand) {
        document.getElementById('editBrandForm').action = `/merek/${id}`;
        document.getElementById('edit_nama_brand').value = namaBrand;
        openModal('editBrandModal');
    }

    function openEditProductModal(id, namaProduk, brandId, harga, link) {
        document.getElementById('editProductForm').action = `/produk/${id}`;
        document.getElementById('edit_nama_produk').value = namaProduk;
        document.getElementById('edit_brand_id').value = brandId;
        document.getElementById('edit_harga').value = harga;
        document.getElementById('edit_link_produk').value = link;
        openModal('editProductModal');
    }

    // ✨ HOOK FUNCTION: Live Real-time Filter Pencarian & Seleksi Dropdown
    function filterBrandsOnly() {
        const searchKeyword = document.getElementById('searchBrandInput').value.toLowerCase();
        const brandCards = document.getElementsByClassName('brand-card');
        const noBrandResults = document.getElementById('noBrandResults');
        let visibleBrandsCount = 0;

        for (let i = 0; i < brandCards.length; i++) {
            const card = brandCards[i];
            const brandName = card.getAttribute('data-brand-name').toLowerCase();

            // Hanya membandingkan nama merek dengan input kolom search merek
            if (brandName.includes(searchKeyword)) {
                card.classList.remove('hidden');
                visibleBrandsCount++;
            } else {
                card.classList.add('hidden');
            }
        }

        // Tampilkan info kosong jika merek tidak ditemukan
        if (visibleBrandsCount === 0 && brandCards.length > 0) {
            if(noBrandResults) noBrandResults.classList.remove('hidden');
        } else {
            if(noBrandResults) noBrandResults.classList.add('hidden');
        }
    }

    // 2. 📦 KONTROL KHUSUS FILTER TABEL PRODUK (BAWAH)
    function filterProductsTable() {
        const searchKeyword = document.getElementById('searchProductInput').value.toLowerCase();
        const selectedBrand = document.getElementById('filterBrandSelect').value;
        const productRows = document.getElementsByClassName('product-row');
        const noResultsRow = document.getElementById('noResultsRow');
        let visibleProductsCount = 0;

        for (let i = 0; i < productRows.length; i++) {
            const row = productRows[i];
            const productName = row.getElementsByClassName('product-name')[0].textContent.toLowerCase();
            const productBrand = row.getAttribute('data-brand');

            // Evaluasi kecocokan data produk
            const matchesProductSearch = productName.includes(searchKeyword);
            const matchesProductBrand = selectedBrand === "" || productBrand === selectedBrand;

            if (matchesProductSearch && matchesProductBrand) {
                row.classList.remove('hidden');
                visibleProductsCount++;
            } else {
                row.classList.add('hidden');
            }
        }

        // Tampilkan info kosong jika item produk tidak ditemukan
        if (visibleProductsCount === 0 && productRows.length > 0) {
            if(noResultsRow) noResultsRow.classList.remove('hidden');
        } else {
            if(noResultsRow) noResultsRow.classList.add('hidden');
        }
    }
</script>
@endsection