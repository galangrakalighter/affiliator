<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RegistrationAffiliatorController extends Controller
{
    public function index()
    {
        $affiliatorId = DB::table('affiliator')->where('id_user', Auth::id())->first()->id;

        // 1. Ambil semua merek bisnis untuk filter komponen Card tahap 1
        $brands = DB::table('merek')->get();

        // 2. Ambil ID produk yang SUDAH didaftarkan oleh affiliator ini
        $registeredIds = DB::table('aff_handle')
            ->where('id_affiliator', $affiliatorId)
            ->pluck('id_produk')
            ->toArray();

        // 3. KATEGORI A: Produk yang BELUM didaftarkan (Tampil dengan Tombol Daftar)
        $availableProducts = DB::table('produk')
            ->whereNotIn('id', $registeredIds)
            ->get();

        // 4. KATEGORI B: Produk yang SUDAH didaftarkan (Tampil murni sebagai info / TANPA TOMBOL)
        $registeredProducts = DB::table('produk')
            ->join('merek', 'produk.merek_id', '=', 'merek.id') // Sesuaikan foreign key brand Anda jika 'merek_id'
            ->whereIn('produk.id', $registeredIds)
            ->select('produk.*', 'merek.nama_merek')
            ->get();

        return view('affiliator.produk', compact('brands', 'availableProducts', 'registeredProducts'));
    }

    /**
     * Memproses Pendaftaran Affiliate Baru (Insert ke aff_handle)
     */
    public function registerProduct(Request $request)
    {
        // Validasi input data request token produk
        $request->validate([
            'product_id' => 'required|integer',
        ]);

        $affiliatorId = DB::table('affiliator')->where('id_user', Auth::id())->first()->id;
        $productId = $request->product_id;

        // Validasi Double-Entry (Mencegah submit ganda lewat bypass inspect element)
        $isAlreadyRegistered = DB::table('aff_handle')
            ->where('id_affiliator', $affiliatorId)
            ->where('id_produk', $productId)
            ->exists();

        if ($isAlreadyRegistered) {
            return back()->with('error', 'Anda sudah terdaftar dalam kampanye produk komersial ini.');
        }

        // Eksekusi insert data ke tabel relasi aff_handle
        DB::table('aff_handle')->insert([
            'id_affiliator' => $affiliatorId,
            'id_produk'     => $productId,
            'created_at'    => now()
        ]);

        return back()->with('success', 'Pendaftaran berhasil! Produk dipindahkan ke daftar etalase promosi Anda.');
    }

    public function showProduct($id)
    {
        $affiliatorId = Auth::id();

        // 1. Ambil data profil affiliator internal Anda terlebih dahulu
        $affiliator = DB::table('affiliator')->where('id_user', $affiliatorId)->first();
        
        if (!$affiliator) {
            return redirect()->route('dashboard')->with('error', 'Profil tidak ditemukan.');
        }

        // 2. Pastikan relasi pendaftarannya memang sah (mencegah bypass URL manual)
        $handle = DB::table('aff_handle')
            ->where('id_affiliator', $affiliator->id)
            ->where('id_produk', $id)
            ->first();

        if (!$handle) {
            return redirect()->route('dashboard')->with('error', 'Anda tidak memiliki akses ke kampanye produk ini.');
        }

        // 3. Ambil data spesifik produk beserta nama mereknya
        $product = DB::table('produk')
            ->join('merek', 'produk.merek_id', '=', 'merek.id') // Sesuaikan brand_id / merek_id database Anda
            ->where('produk.id', $id)
            ->select('produk.*', 'merek.nama_merek')
            ->first();

        // 4. Ambil list video yang sudah pernah diunggah oleh affiliator ini khusus untuk produk ini
        $uploadedVideos = DB::table('up_video')
            ->where('id_affhandle', $handle->id)
            ->get();

        $status = $product->jumlah_video == $uploadedVideos->count() ? 'Sudah Lengkap' : 'Belum Upload Lengkap' ;

        return view('affiliator.detail-produk', compact('product', 'uploadedVideos', 'handle', 'status'));
    }

    public function addVideo(Request $request)
    {
        $request->validate([
            'link_video' => 'required|url'
        ]);

        DB::table('up_video')->insert([
            'id_affhandle' => $request->id_affhandle,
            'link_video' => $request->link_video
        ]);

        return redirect()->back()->with('success', 'Video Link Video Berhasil Di tambahkan');
    }
}
