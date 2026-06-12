@extends('app')

@section('content')
<div class="min-h-screen bg-gray-50 flex flex-col">

    @include('navbar')

    <main class="flex-1 max-w-7xl w-full mx-auto p-4 sm:p-6 lg:p-8 space-y-12 overflow-y-auto">
        <section id="section_merek" class="space-y-4">
            <div class="border-b border-gray-200 pb-4">
                <h1 class="text-xl font-bold text-gray-800 tracking-tight">Langkah 1: Pilih Merek Bisnis</h1>
                <p class="text-xs text-gray-500 mt-0.5">Pilih salah satu merek di bawah ini untuk mengeksplorasi produk baru yang tersedia untuk didaftarkan.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
                @foreach($brands as $brand)
                    <div onclick="selectBrand('{{ $brand->id }}', '{{ $brand->nama_merek }}')" 
                         id="brand_card_{{ $brand->id }}"
                         class="brand-card bg-white p-6 rounded-2xl border border-gray-200 shadow-sm flex flex-col justify-between items-start cursor-pointer hover:border-[#002060] hover:shadow-md transition duration-200 group">
                        <div class="w-10 h-10 bg-blue-50 text-[#002060] font-bold rounded-xl flex items-center justify-center text-sm group-hover:bg-[#002060] group-hover:text-white transition duration-200">
                            {{ substr($brand->nama_merek, 0, 2) }}
                        </div>
                        <div class="mt-4">
                            <h3 class="font-bold text-gray-800 text-base group-hover:text-[#002060] transition">{{ $brand->nama_merek }}</h3>
                            <p class="text-[10px] text-gray-400 font-semibold tracking-wider uppercase mt-0.5">Lihat Produk Pilihan ↗</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <section id="section_produk" class="space-y-4 hidden animate-fade-in">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-gray-200 pb-4">
                <div>
                    <h2 class="text-xl font-bold text-gray-800 tracking-tight">Langkah 2: Pilih Produk untuk Dipromosikan</h2>
                    <p class="text-xs text-gray-500 mt-0.5">Daftar komoditas produk baru dari merek: <span id="active_brand_title" class="font-bold text-[#002060]"></span></p>
                </div>
                <button onclick="resetSelection()" class="text-xs font-semibold text-gray-500 hover:text-[#002060] bg-gray-200/60 hover:bg-gray-200 px-3 py-1.5 rounded-lg transition">
                    ← Ganti Merek
                </button>
            </div>

            <div id="product_grid_container" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                </div>
        </section>

        <section id="section_terdaftar" class="space-y-4 pt-6 border-t border-gray-200">
            <div class="pb-2">
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-5 bg-[#002060] rounded-full"></span>
                    <h2 class="text-lg font-bold text-gray-800 tracking-tight">Produk Affiliate Saya (Aktif)</h2>
                </div>
                <p class="text-xs text-gray-500 mt-0.5">Daftar produk komersial yang sudah sukses Anda daftarkan. Gunakan halaman ini murni untuk meninjau status kampanye Anda.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @forelse($registeredProducts as $regProduct)
                    <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm flex flex-col justify-between space-y-4 bg-gradient-to-br from-white to-gray-50/30">
                        <div class="space-y-2">
                            <div class="flex justify-between items-start">
                                <span class="px-2.5 py-0.5 bg-blue-50 text-[#002060] font-bold text-[9px] rounded-full uppercase tracking-wider">
                                    {{ $regProduct->nama_merek }}
                                </span>
                                <div class="flex items-center gap-1 text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-lg border border-emerald-200/40">
                                    <span class="text-xs font-black">{{ $regProduct->komisi }}%</span>
                                    <span class="text-[8px] font-medium uppercase text-emerald-500 tracking-wide">Komisi</span>
                                </div>
                            </div>
                            <h3 class="font-bold text-gray-700 text-sm line-clamp-2 pt-1 min-h-[40px]">{{ $regProduct->nama_produk }}</h3>
                        </div>

                        <div class="pt-2 border-t border-gray-100 flex items-center justify-between">
                            <div>
                                <p class="text-[9px] font-bold text-gray-400 uppercase tracking-wider">Harga Jual</p>
                                <p class="text-sm font-black text-gray-800 mt-0.5">Rp {{ number_format($regProduct->harga) }}</p>
                            </div>
                            <span class="px-3 py-1 bg-emerald-100 text-emerald-700 font-bold text-[10px] rounded-xl tracking-wide uppercase">
                                ✓ Terdaftar
                            </span>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-white text-center py-12 rounded-2xl border border-dashed border-gray-200 text-xs text-gray-400">
                        Belum ada produk yang Anda daftarkan. Pilih merek di atas untuk mulai mendaftar ke kampanye baru.
                    </div>
                @endforelse
            </div>
        </section>

    </main>
</div>

<form id="hidden_register_form" action="{{ route('affiliator.daftar') }}" method="POST" class="hidden">
    @csrf
    <input type="hidden" id="hidden_product_id" name="product_id">
</form>

<script>
    // Membaca array data produk yang belum didaftarkan saja dari server
    const availableProducts = @json($availableProducts);

    const sectionMerek = document.getElementById('section_merek');
    const sectionProduk = document.getElementById('section_produk');
    const activeBrandTitle = document.getElementById('active_brand_title');
    const productGridContainer = document.getElementById('product_grid_container');
    const hiddenRegisterForm = document.getElementById('hidden_register_form');
    const hiddenProductId = document.getElementById('hidden_product_id');

    // Handler Saat Card Merek Di-klik
    function selectBrand(brandId, brandName) {
        // Beri efek highlight border biru pada card merek yang dipilih
        document.querySelectorAll('.brand-card').forEach(c => c.classList.remove('border-[#002060]', 'bg-blue-50/20'));
        document.getElementById(`brand_card_${brandId}`).classList.add('border-[#002060]', 'bg-blue-50/20');

        activeBrandTitle.textContent = brandName;
        productGridContainer.innerHTML = '';

        // Filter produk berdasarkan brand_id / merek_id
        const filtered = availableProducts.filter(p => p.brand_id == brandId || p.merek_id == brandId);

        if (filtered.length > 0) {
            filtered.forEach(product => {
                const cardHtml = `
                    <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm hover:shadow-md transition flex flex-col justify-between space-y-4">
                        <div class="space-y-2">
                            <div class="flex justify-between items-start">
                                <span class="px-2.5 py-0.5 bg-gray-100 text-gray-500 font-bold text-[9px] rounded-full uppercase tracking-wider">
                                    ${brandName}
                                </span>
                                <div class="flex items-center gap-1 text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-lg">
                                    <span class="text-xs font-extrabold">${product.komisi}%</span>
                                    <span class="text-[8px] font-medium uppercase text-emerald-500 tracking-wide">Komisi</span>
                                </div>
                            </div>
                            <h3 class="font-bold text-gray-800 text-sm line-clamp-2 pt-1 min-h-[40px]">${product.nama_produk}</h3>
                        </div>

                        <div class="pt-2 border-t border-gray-100 space-y-3">
                            <div>
                                <p class="text-[9px] font-bold text-gray-400 uppercase tracking-wider">Harga Jual</p>
                                <p class="text-base font-black text-gray-900 mt-0.5">Rp ${new Intl.NumberFormat('id-ID').format(product.harga)}</p>
                            </div>
                            
                            <button onclick="executeRegistration('${product.id}')" class="w-full text-center py-2.5 bg-[#002060] hover:bg-[#003da5] text-white font-bold rounded-xl text-xs transition shadow-sm cursor-pointer">
                                Daftar Affiliate Produk
                            </button>
                        </div>
                    </div>
                `;
                productGridContainer.insertAdjacentHTML('beforeend', cardHtml);
            });
        } else {
            productGridContainer.innerHTML = `
                <div class="col-span-full bg-white text-center py-12 rounded-2xl border border-dashed border-gray-300 text-sm text-gray-400">
                    Semua produk baru dari merek bisnis ini sudah selesai Anda daftarkan semuanya.
                </div>
            `;
        }

        // Tampilkan section list produk secara smooth
        sectionProduk.classList.remove('hidden');
        sectionProduk.scrollIntoView({ behavior: 'smooth' });
    }

    // Eksekusi trigger pendaftaran ke database
    function executeRegistration(productId) {
        if(confirm('Apakah Anda yakin ingin mendaftar sebagai affiliator resmi untuk produk pilihan ini?')) {
            hiddenProductId.value = productId;
            hiddenRegisterForm.submit();
        }
    }

    // Kembalikan view ke atas (pilih merek)
    function resetSelection() {
        sectionProduk.classList.add('hidden');
        document.querySelectorAll('.brand-card').forEach(c => c.classList.remove('border-[#002060]', 'bg-blue-50/20'));
        sectionMerek.scrollIntoView({ behavior: 'smooth' });
    }
</script>
@endsection