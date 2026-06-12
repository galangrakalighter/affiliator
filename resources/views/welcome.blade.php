@extends('app')
@section('content')
    <div class="relative min-h-screen bg-gradient-to-tr from-[#002060] to-[#003da5] flex items-center justify-center">
    
    <nav class="absolute top-0 left-0 w-full z-50 bg-transparent px-8 py-6 flex justify-end items-center gap-4">
        <button onclick="toggleModal('registerModal')" class="text-sm font-semibold text-white border border-white px-6 py-2.5 rounded-full hover:bg-white hover:text-[#003da5] transition cursor-pointer">
            Register
        </button>
        <button onclick="toggleModal('loginModal')" class="text-sm font-semibold text-[#003da5] bg-white px-6 py-2.5 rounded-full hover:bg-[#002060] hover:text-white transition cursor-pointer">
            Login
        </button>
    </nav>

    <div class="text-center text-white px-4">
        <h1 class="text-5xl font-bold tracking-tight sm:text-6xl">Affiliate Hub Management</h1>
        <p class="mt-4 text-lg text-blue-100 max-w-xl mx-auto">Sistem integrasi data creator, manajemen produk, dan monitoring penayangan video affiliate secara real-time.</p>
    </div>

    @include('modals')

</div>
@endsection