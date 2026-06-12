<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ProdukController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'merek_id' => 'required|integer',
            'nama_produk' => 'required|string|max:255',
            'harga' => 'required|integer',
            'link_produk' => 'required|url'
        ]);

        DB::table('produk')->insert([
            'merek_id' => $request->merek_id,
            'nama_produk' => $request->nama_produk,
            'harga' => $request->harga,
            'link_produk' => $request->link_produk
        ]);

        return back()->with('success', 'Produk baru berhasil ditambahkan!');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'merek_id' => 'required|integer',
            'nama_produk' => 'required|string|max:255',
            'harga' => 'required|integer',
            'link_produk' => 'required|url'
        ]);

        DB::table('produk')->where('id', $id)->update([
            'merek_id' => $request->merek_id,
            'nama_produk' => $request->nama_produk,
            'harga' => $request->harga,
            'link_produk' => $request->link_produk
        ]);

        return back()->with('success', 'Data produk berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        DB::table('produk')->where('id', $id)->delete();
        return back()->with('success', 'Produk berhasil dihapus!');
    }
}
