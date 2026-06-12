@extends('app')

@section('content')
<div class="min-h-screen bg-gray-50 flex flex-col">

    @include('navbar')

    <main class="flex-1 max-w-7xl w-full mx-auto p-4 sm:p-6 lg:p-8 space-y-6">
        
        <div class="flex items-center justify-between">
            <a href="{{ route('dashboard') }}" class="text-xs font-bold text-gray-500 hover:text-[#003da5] flex items-center gap-1.5 transition">
                ← Kembali ke Overview
            </a>
            <span class="px-3 py-1 bg-blue-50 border border-blue-200 text-[#003da5] rounded-full font-bold text-[10px] uppercase tracking-wider">
                Manajemen Internal Merek
            </span>
        </div>

        <div class="bg-gradient-to-r from-slate-800 to-slate-900 rounded-2xl p-6 text-white shadow-sm flex justify-between items-center">
            <div>
                <span class="text-[10px] font-bold bg-white/10 text-blue-200 px-2.5 py-1 rounded-md uppercase tracking-wider">Merek Korporat</span>
                <h2 class="text-2xl font-bold tracking-tight mt-2">Daftar Produk: {{ $merek->nama_merek }}</h2>
            </div>
            <div class="text-right">
                <p class="text-xs text-slate-400">Total Komoditas</p>
                <p class="text-xl font-black text-blue-400">{{ $products->count() }} Item</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-gray-100 text-xs font-semibold text-gray-400 uppercase tracking-wider">
                            <th class="pb-3 pl-2">Nama Produk</th>
                            <th class="pb-3">Harga Retail</th>
                            <th class="pb-3 text-center">Rate Komisi</th>
                            <th class="pb-3 text-center">Target Video</th>
                            <th class="pb-3 text-right pr-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50 text-sm text-gray-600">
                        @forelse($products as $product)
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="py-4 pl-2 font-semibold text-gray-800">
                                {{ $product->nama_produk }}
                            </td>
                            <td class="py-4 font-mono font-bold text-gray-700">
                                Rp {{ number_format($product->harga) }}
                            </td>
                            <td class="py-4 text-center">
                                <span class="px-2.5 py-1 bg-emerald-50 text-emerald-700 font-bold rounded-md border border-emerald-100">
                                    {{ $product->komisi }}%
                                </span>
                            </td>
                            <td class="py-4 text-center font-semibold text-gray-500">
                                {{ $product->jumlah_video ?? 0 }} Konten
                            </td>
                            <td class="py-4 text-right pr-2">
                                <a href="{{ route('admin.produk.affiliator', $product->id) }}" class="inline-flex items-center gap-1 px-3 py-1.5 bg-[#003da5] text-white text-xs font-bold rounded-xl hover:bg-[#002060] transition shadow-sm">
                                    Lihat Affiliator →
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-10 text-gray-400 bg-gray-50/50 rounded-xl border border-dashed border-gray-100">
                                Belum ada item produk yang didaftarkan di bawah merek {{ $merek->nama_merek }}.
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