@extends('app')

@section('content')
<div class="min-h-screen bg-gray-50 flex flex-col">

    @include('navbar')

    <main class="flex-1 max-w-7xl w-full mx-auto p-4 sm:p-6 lg:p-8 space-y-6">
        
        <div class="flex items-center justify-between">
            <a href="{{ route('dashboard') }}" class="text-xs font-bold text-gray-500 hover:text-[#002060] flex items-center gap-1.5 transition">
                ← Kembali ke Dashboard
            </a>
            <span class="px-3 py-1 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-full font-bold text-[10px] uppercase tracking-wider">
                Status Kampanye: Aktif
            </span>
        </div>

        @if(session('success'))
            <div class="bg-emerald-500 text-white p-4 rounded-2xl shadow-md text-sm text-center font-medium">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="bg-amber-500 text-white p-4 rounded-2xl shadow-md text-sm text-center font-medium">{{ session('error') }}</div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
            
            <div class="lg:col-span-1 bg-white rounded-3xl border border-gray-200 p-6 shadow-sm space-y-6">
                <div>
                    <span class="px-3 py-1 bg-blue-50 text-[#002060] font-bold text-[10px] rounded-full uppercase tracking-wider">
                        {{ $product->nama_merek }}
                    </span>
                    <h1 class="text-xl font-extrabold text-gray-800 tracking-tight mt-3">{{ $product->nama_produk }}</h1>
                </div>

                <div class="h-px bg-gray-100"></div>

                <div class="space-y-4">
                    <div>
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Harga Jual Komoditas</p>
                        <p class="text-2xl font-black text-gray-900 mt-0.5">Rp {{ number_format($product->harga) }}</p>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div class="bg-emerald-50/50 p-3 rounded-2xl border border-emerald-100">
                            <p class="text-[9px] font-bold text-emerald-600 uppercase tracking-wider">Rate Komisi</p>
                            <p class="text-xl font-black text-emerald-700 mt-0.5">{{ $product->komisi }}%</p>
                        </div>
                        <div class="bg-blue-50/50 p-3 rounded-2xl border border-blue-100">
                            <p class="text-[9px] font-bold text-[#002060] uppercase tracking-wider">Estimasi Cuan</p>
                            <p class="text-xl font-black text-[#002060] mt-0.5">
                                Rp {{ number_format(($product->harga * $product->komisi) / 100) }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-2 space-y-6">
                
                @if($status !== 'Sudah Lengkap')
                    <div class="bg-white rounded-3xl border border-gray-200 p-6 shadow-sm space-y-4">
                        <div>
                            <h3 class="font-bold text-gray-800 text-base">Unggah Tautan Konten Video</h3>
                            <p class="text-xs text-gray-400 mt-0.5">Kirimkan link video promosi TikTok/Shopee yang telah Anda unggah untuk produk ini.</p>
                        </div>

                        <form action="{{ route('affiliator.produk.video') }}" method="POST" class="flex flex-col sm:flex-row gap-3">
                            @csrf
                            <input type="hidden" name="id_affhandle" value="{{ $handle->id }}">
                            
                            <div class="flex-1 relative">
                                <input type="url" 
                                    name="link_video" 
                                    required 
                                    placeholder="Contoh: https://vt.tiktok.com/zs... / https://shopee.co.id/..." 
                                    class="w-full pl-4 pr-4 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:outline-none focus:border-[#002060] text-sm text-gray-700 transition">
                            </div>
                            <button type="submit" class="bg-[#002060] hover:bg-[#003da5] text-white px-6 py-3 rounded-xl font-bold text-xs tracking-wider uppercase transition shrink-0 whitespace-nowrap shadow-sm cursor-pointer">
                                Simpan Link Video
                            </button>
                        </form>
                    </div>
                @endif

                <div class="bg-white rounded-3xl border border-gray-200 p-6 shadow-sm space-y-4">
                    <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                        <div>
                            <h3 class="font-bold text-gray-800 text-base">Riwayat Konten Video Anda</h3>
                            <div class="flex flex-wrap items-center gap-2 mt-1">
                                <p class="text-xs text-gray-400">
                                    Total terdata: 
                                    <span class="font-bold text-[#002060]">
                                        {{ $uploadedVideos->count() }} dari {{ $product->jumlah_video }} Video
                                    </span>
                                </p>
                                
                                <span class="h-3 w-px bg-gray-200 hidden sm:block"></span>
                                
                                @if($status === 'Sudah Lengkap')
                                    <span class="px-2 py-0.5 bg-emerald-50 text-emerald-700 border border-emerald-200 font-bold text-[10px] rounded-md tracking-wide uppercase">
                                        ✓ {{ $status }}
                                    </span>
                                @else
                                    <span class="px-2 py-0.5 bg-amber-50 text-amber-700 border border-amber-200 font-bold text-[10px] rounded-md tracking-wide uppercase">
                                        ⚠ {{ $status }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="space-y-3">
                        @forelse($uploadedVideos as $index => $video)
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between p-4 bg-gray-50 rounded-2xl border border-gray-150 gap-3 group hover:border-[#002060]/30 transition">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-8 h-8 bg-gray-200 text-gray-600 font-bold text-xs rounded-xl flex items-center justify-center shrink-0">
                                        {{ $index + 1 }}
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Tautan Video Kampanye</p>
                                        <a href="{{ $video->link_video }}" target="_blank" class="text-sm font-semibold text-[#002060] hover:underline block truncate mt-0.5">
                                            {{ $video->link_video }} ↗
                                        </a>
                                    </div>
                                </div>
                                
                                <div class="flex items-center sm:self-center self-end">
                                    <span class="px-2.5 py-1 bg-blue-50 text-[#002060] font-bold text-[9px] rounded-lg border border-blue-150 uppercase tracking-wide">
                                        Aktif
                                    </span>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-12 text-gray-400 text-sm border border-dashed border-gray-200 rounded-2xl bg-gray-50/50">
                                Belum ada link video yang diunggah untuk produk ini.
                            </div>
                        @endforelse
                    </div>
                </div>

            </div>
            
        </div>

    </main>
</div>
@endsection