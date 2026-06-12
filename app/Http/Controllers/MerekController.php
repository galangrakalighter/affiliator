<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MerekController extends Controller
{
    public function index()
    {
        if (Auth::user()->id !== 1) {
            return redirect()->route('dashboard');
        }

        // Ambil data merek diurutkan berdasarkan nama
        $brands = DB::table('merek')->orderBy('nama_merek', 'asc')->get(); 
        
        // Ambil data produk komersial
        $products = DB::table('produk')
            ->join('merek', 'produk.merek_id', '=', 'merek.id')
            ->select('produk.*', 'merek.nama_merek')
            ->orderBy('produk.id', 'desc')
            ->get();

        return view('admin.merek', compact('brands', 'products'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate(['nama_merek' => 'required|string|max:255']);
        
        DB::table('merek')->insert([
            'nama_merek' => $request->nama_merek,
        ]);

        return back()->with('success', 'Merek baru berhasil ditambahkan!');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate(['nama_merek' => 'required|string|max:255']);

        DB::table('merek')->where('id', $id)->update([
            'nama_merek' => $request->nama_merek,
        ]);

        return back()->with('success', 'Merek berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        DB::table('merek')->where('id', $id)->delete();
        return back()->with('success', 'Merek beserta produk di dalamnya berhasil dihapus!');
    }
}
