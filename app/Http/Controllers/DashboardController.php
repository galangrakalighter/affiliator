<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    // Dashboard Admin
    public function index()
    {
        $user = Auth::user();

        // 🛡️ KONDISI 1: Jika User adalah Admin Server Utama (ID = 1)
        if ($user->id === 1) {
            $totalMerek = DB::table('merek')->count();
            $totalProduk = DB::table('produk')->count();
            $totalAffiliator = DB::table('affiliator')->count();
            $totalVideo = DB::table('up_video')->count();
            $dataVideo = DB::table('up_video')->join('aff_handle', 'up_video.id_affhandle', '=', 'aff_handle.id')
                         ->join('produk', 'aff_handle.id_campaign', '=', 'produk.id')
                         ->join('merek', 'produk.merek_id', '=', 'merek.id')
                         ->join('affiliator', 'aff_handle.id_affiliator', '=', 'affiliator.id')
                         ->join('users', 'affiliator.id_user', '=', 'users.id')
                         ->select('users.name as affiliator_name', 'merek.nama_merek', 'produk.nama_produk', 'up_video.link_video', 'affiliator.contact', 'merek.id as id_merek', 'up_video.trafic', 'up_video.note', 'up_video.hook', 'up_video.cta')
                         ->orderBy('up_video.id', 'desc')
                         ->limit(5)
                         ->get();
            
            $topBrands = DB::table('up_video')
                ->join('aff_handle', 'up_video.id_affhandle', '=', 'aff_handle.id')
                ->join('produk', 'aff_handle.id_campaign', '=', 'produk.id')
                ->join('merek', 'produk.merek_id', '=', 'merek.id') // Sesuaikan brand_id atau merek_id
                ->select('merek.nama_merek', DB::raw('count(up_video.id) as total_videos'), 'merek.id as merek_id')
                ->groupBy('merek.id', 'merek.nama_merek')
                ->orderBy('total_videos', 'desc')
                ->take(5)
                ->get();

            $maxVideos = $topBrands->first()->total_videos ?? 0;
        
            $allMerek = DB::table('merek')
                ->leftJoin('produk', 'merek.id', '=', 'produk.merek_id')
                ->select('merek.id', 'merek.nama_merek', DB::raw('count(produk.id) as total_produk'))
                ->groupBy('merek.id', 'merek.nama_merek')
                ->orderBy('merek.nama_merek', 'asc')
                ->get();
            return view('admin.dashboard', compact('totalMerek', 'totalProduk', 'totalVideo', 'totalAffiliator', 'dataVideo', 'topBrands', 'maxVideos', 'allMerek')); // Tampilkan halaman admin (Sisi Biru)
        }

        // 🛡️ KONDISI 2: Jika User adalah Affiliator (ID selain 1)
        // Cari data profilnya di tabel affiliator berdasarkan Foreign Key `id_user`
        $affiliator = DB::table('affiliator')
            ->where('id_user', $user->id)
            ->first();

        if (!$affiliator) {
            $affiliator = (object) [
                'id' => 0,
                'nama_tiktok' => '-', 'url_tiktok' => '#', 'foll_tiktok' => 0, 'gmv_tt' => 0,
                'nama_ig' => '-', 'url_ig' => '#', 'foll_ig' => 0,
                'nama_shopee' => '-', 'url_shopee' => '#', 'foll_shopee' => 0, 'gmv_shopee' => 0,
                'provinsi' => '-', 'gender' => '-', 'contact' => '-'
            ];
        }

        $registeredProducts = DB::table('produk')
            ->join('merek', 'produk.merek_id', '=', 'merek.id')
            ->join('aff_handle', 'produk.id', '=', 'aff_handle.id_campaign')
            ->where('aff_handle.id_affiliator', $affiliator->id)
            ->select('produk.*', 'merek.nama_merek')
            ->get();

        // ✨ PERUBAHAN QUERY: Tambah Join ke tabel Merek untuk mengambil nama_merek
        $myCampaigns = DB::table('aff_handle')
                ->join('campaign', 'aff_handle.id_campaign', '=', 'campaign.id')
                ->join('merek', 'campaign.merek_id', '=', 'merek.id') // <-- Join Merek
                ->select(
                    'campaign.*', 
                    'aff_handle.is_approved', 
                    'aff_handle.created_at as joined_at',
                    'merek.nama_merek', // <-- Ambil Nama Merek
                    DB::raw("CASE WHEN campaign.tanggal_selesai >= NOW() THEN 'Berjalan' ELSE 'Selesai' END as status_berjalan")
                )
                ->where('aff_handle.id_affiliator', $affiliator->id)
                ->orderBy('aff_handle.created_at', 'desc')
                ->get();

        // ✨ AMBIL DATA MEREK AKTIF: Untuk drop-down filtering di Blade
        $brands = DB::table('merek')->orderBy('nama_merek', 'asc')->get();

        return view('affiliator.dashboard_affiliator', compact('affiliator', 'registeredProducts', 'myCampaigns', 'brands'));
    }

    public function affiliator(){
        $user = Auth::user();
        if ($user->id !== 1) {
            return redirect()->route('dashboard');
        }

        // Ambil semua data affiliator yang terhubung dengan akun user-nya
        $affiliators = DB::table('affiliator')
            ->join('users', 'affiliator.id_user', '=', 'users.id')
            ->select('affiliator.*', 'users.name', 'users.email')
            ->orderBy('affiliator.created_at', 'desc')
            ->get();

        return view('admin.affiliator', compact('affiliators'));
    }

    public function listProdukByMerek($id)
    {
        // 1. Ambil info data Merek target
        $merek = DB::table('merek')->where('id', $id)->first();
        
        if (!$merek) {
            return redirect()->route('dashboard')->with('error', 'Merek tidak ditemukan.');
        }

        // 2. Ambil semua produk yang bernaung di bawah merek ini
        $products = DB::table('produk')
            ->where('merek_id', $id)
            ->orderBy('nama_produk', 'asc')
            ->get();

        return view('admin.merek-produk', compact('merek', 'products'));
    }

    public function viewProductAffiliators($id)
    {
        // 1. Ambil informasi produk beserta mereknya
        $product = DB::table('produk')
            ->join('merek', 'produk.merek_id', '=', 'merek.id')
            ->where('produk.id', $id)
            ->select('produk.*', 'merek.nama_merek')
            ->first();

        if (!$product) {
            return redirect()->back()->with('error', 'Produk tidak ditemukan.');
        }

        // 2. Ambil list affiliator yang mendaftar (mengambil) produk ini
        $handlers = DB::table('aff_handle')
            ->join('affiliator', 'aff_handle.id_affiliator', '=', 'affiliator.id')
            ->join('users', 'affiliator.id_user', '=', 'users.id')
            ->where('aff_handle.id_campaign', $id)
            ->select(
                'aff_handle.id as handle_id',
                'aff_handle.created_at as join_date',
                'users.name as affiliator_name',
                'users.email as affiliator_email',
                // Subquery menghitung jumlah video yang diunggah oleh affiliator ini khusus untuk produk ini
                DB::raw('(SELECT count(*) FROM up_video WHERE up_video.id_affhandle = aff_handle.id) as total_submitted_video')
            )
            ->orderBy('total_submitted_video', 'desc')
            ->get();

        return view('admin.produk-affiliator', compact('product', 'handlers'));
    }
}
