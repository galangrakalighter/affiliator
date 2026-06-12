<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CampaignController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $campaigns = DB::table('campaign')->orderBy('id', 'desc')->get();
        $products = DB::table('produk')->orderBy('nama_produk', 'asc')->get();

        // Decode JSON produk agar bisa dibaca di list tabel
        foreach ($campaigns as $campaign) {
            $campaign->produk_array = json_decode($campaign->produk, true) ?? [];
        }

        return view('admin.campaign', compact('campaigns', 'products'));
    }

    // 2. Proses Simpan Data Campaign (Create)
    public function store(Request $request)
    {
        // Validasi seluruh inputan form dari Blade
        $request->validate([
            'nama_campaign'          => 'required|string|max:255',
            'tanggal_mulai'          => 'required|date',
            'tanggal_selesai'        => 'required|date|after_or_equal:tanggal_mulai',
            'produk'                 => 'required|array|min:1',
            'platform_chosen'        => 'required|array|min:1',
            'platform_meta'          => 'nullable|array',
            'tipe_rate'              => 'required|string|max:100',
            'deskripsi'              => 'required|string',
            'sow'                    => 'required|string',
            'target_video_campaign'  => 'required|integer|min:1', // Validasi Baru
            'maksimal_affiliator'    => 'required|integer|min:1', // Validasi Baru
            'file_brief'             => 'nullable|file|mimes:pdf,docx,png,jpg,jpeg|max:5120',
        ]);

        // A. Pemetaan Array Produk Terikat ke format JSON terstruktur
        $produkJsonData = [];
        foreach ($request->produk as $p) {
            if (isset($p['id_produk']) && $p['id_produk'] != '') {
                $produkJsonData[] = [
                    'id_produk'    => (int) $p['id_produk'],
                    'jumlah_video' => (int) $p['jumlah_video'],
                    'komisi'       => (float) $p['komisi']
                ];
            }
        }

        // B. Sinkronisasi Platform Terpilih & Kriteria Meta (Followers/GMV) ke JSON Object
        $platformStructuredData = [];
        foreach ($request->platform_chosen as $platName) {
            $platformStructuredData[$platName] = [
                'followers' => $request->platform_meta[$platName]['followers'] ?? '-',
                'gmv'       => $request->platform_meta[$platName]['gmv'] ?? '-',
            ];
        }

        // C. Handler Upload File Brief Campaign
        $filePath = null;
        if ($request->hasFile('file_brief')) {
            $filePath = $request->file('file_brief')->store('campaign_briefs', 'public');
        }

        // D. Eksekusi Query Insert ke Database
        DB::table('campaign')->insert([
            'nama_campaign'          => $request->nama_campaign,
            'produk'                 => json_encode($produkJsonData),
            'platform'               => json_encode($platformStructuredData),
            'tipe_rate'              => $request->tipe_rate,
            'deskripsi'              => $request->deskripsi,
            'sow'                    => $request->sow,
            'file_brief'             => $filePath,
            'jumlah_affiliator'      => (int) $request->maksimal_affiliator, // Counter pendaftar awal (realtime dari pendaftaran)
            'jumlah_allvideo'        => (int) $request->target_video_campaign, // Counter akumulasi video terupload saat ini
            'tanggal_mulai'          => $request->tanggal_mulai,
            'tanggal_selesai'        => $request->tanggal_selesai,
            'created_at'             => now(),
            'updated_at'             => now(),
        ]);

        return redirect()->route('campaign.index')->with('success', 'Campaign baru berhasil dibuat!');
    }

    // 3. Proses Update Data Campaign (Update)
    public function update(Request $request, $id)
    {
        // Validasi inputan edit mode
        $request->validate([
            'nama_campaign'          => 'required|string|max:255',
            'tanggal_mulai'          => 'required|date',
            'tanggal_selesai'        => 'required|date|after_or_equal:tanggal_mulai',
            'produk'                 => 'required|array|min:1',
            'platform_chosen'        => 'required|array|min:1',
            'platform_meta'          => 'nullable|array',
            'tipe_rate'              => 'required|string|max:100',
            'deskripsi'              => 'required|string',
            'sow'                    => 'required|string',
            'target_video_campaign'  => 'required|integer|min:1', // Validasi Baru
            'maksimal_affiliator'    => 'required|integer|min:1', // Validasi Baru
            'file_brief'             => 'nullable|file|mimes:pdf,docx,png,jpg,jpeg|max:5120',
        ]);

        // A. Cek keberadaan data campaign lama
        $campaignLama = DB::table('campaign')->where('id', $id)->first();
        if (!$campaignLama) {
            return redirect()->route('campaign.index')->with('error', 'Data campaign tidak ditemukan.');
        }

        // B. Re-mapping Array Produk Terikat
        $produkJsonData = [];
        foreach ($request->produk as $p) {
            if (isset($p['id_produk']) && $p['id_produk'] != '') {
                $produkJsonData[] = [
                    'id_produk'    => (int) $p['id_produk'],
                    'jumlah_video' => (int) $p['jumlah_video'],
                    'komisi'       => (float) $p['komisi']
                ];
            }
        }

        // C. Re-mapping Platform & Kriteria Baru
        $platformStructuredData = [];
        foreach ($request->platform_chosen as $platName) {
            $platformStructuredData[$platName] = [
                'followers' => $request->platform_meta[$platName]['followers'] ?? '-',
                'gmv'       => $request->platform_meta[$platName]['gmv'] ?? '-',
            ];
        }

        // D. Manajemen File Brief (Ganti Berkas / Pertahankan Berkas Lama)
        $filePath = $campaignLama->file_brief; // Default pasang path lama

        if ($request->hasFile('file_brief')) {
            // Hapus berkas brief lama dari storage server jika ada untuk menghemat space
            if ($campaignLama->file_brief && Storage::disk('public')->exists($campaignLama->file_brief)) {
                Storage::disk('public')->delete($campaignLama->file_brief);
            }
            // Simpan berkas penunjang yang baru diunggah
            $filePath = $request->file('file_brief')->store('campaign_briefs', 'public');
        }

        // E. Eksekusi Query Update Data ke Database
        DB::table('campaign')->where('id', $id)->update([
            'nama_campaign'          => $request->nama_campaign,
            'produk'                 => json_encode($produkJsonData),
            'platform'               => json_encode($platformStructuredData),
            'tipe_rate'              => $request->tipe_rate,
            'deskripsi'              => $request->deskripsi,
            'sow'                    => $request->sow,
            'file_brief'             => $filePath,
            'jumlah_affiliator'      => (int) $request->maksimal_affiliator, // Counter pendaftar awal (realtime dari pendaftaran)
            'jumlah_allvideo'        => (int) $request->target_video_campaign, // Counter akumulasi video terupload saat ini
            'tanggal_mulai'          => $request->tanggal_mulai,
            'tanggal_selesai'        => $request->tanggal_selesai,
            'updated_at'             => now(),
        ]);

        return redirect()->route('campaign.index')->with('success', 'Aturan program campaign berhasil diperbarui!');
    }

    // 4. Hapus Campaign (Delete)
    public function destroy($id)
    {
        DB::table('campaign')->where('id', $id)->delete();
        return redirect()->route('campaign.index')->with('success', 'Campaign berhasil dihapus.');
    }

    public function ListCampaignActive()
    {
        $today = date('Y-m-d');
        
        // 1. Ambil data profil lengkap affiliator yang sedang login
        $affiliator = DB::table('affiliator')->where('id_user', Auth::id())->first();

        if (!$affiliator) {
            return redirect()->back()->with('error', 'Profil akun affiliator Anda belum terdaftar.');
        }

        $affiliatorId = $affiliator->id;

        // 2. Ambil semua campaign yang aktif untuk periode hari ini
        $allActiveCampaigns = DB::table('campaign')
            ->where('tanggal_mulai', '<=', $today)
            ->where('tanggal_selesai', '>=', $today)
            ->orderBy('tanggal_selesai', 'asc')
            ->get();

        // 3. Ambil daftar status keikutsertaan affiliator ini (untuk cek status pendaftaran)
        $joinedCampaignIds = DB::table('aff_handle')
            ->where('id_affiliator', $affiliatorId)
            ->pluck('is_approved', 'id_campaign')
            ->toArray();

        // 4. Ambil data master produk untuk kebutuhan badge list di looping blade
        $products = DB::table('produk')->get()->keyBy('id');

        // Wadah tampungan untuk menampung campaign yang lolos kualifikasi akun
        $activeCampaigns = [];

        foreach ($allActiveCampaigns as $campaign) {
            
            // Pengecekan: Jika affiliator SUDAH TERDAFTAR/IKUT di campaign ini, 
            // abaikan filter kualifikasi (tetap tampilkan agar mereka tidak kehilangan akses workspace)
            if (array_key_exists($campaign->id, $joinedCampaignIds)) {
                $campaign->produk_array = json_decode($campaign->produk, true) ?? [];
                $campaign->platform_array = json_decode($campaign->platform, true) ?? [];
                
                // Cari data handle milik affiliator ini untuk menghitung video miliknya yang sudah di-upload
                $affhandle = DB::table('aff_handle')
                    ->where('id_campaign', $campaign->id)
                    ->where('id_affiliator', $affiliatorId)
                    ->first();
                    
                $campaign->video_saat_ini = $affhandle ? DB::table('up_video')->where('id_affhandle', $affhandle->id)->count() : 0;
                $campaign->affiliator_saat_ini = DB::table('aff_handle')->where('id_campaign', $campaign->id)->count();
                
                $activeCampaigns[] = $campaign;
                continue; // Lanjut ke looping campaign berikutnya
            }

            // Decode kualifikasi platform dari campaign (Contoh format: {"TikTok":{"followers":"1000","gmv":"500000"}})
            $platformCriteria = json_decode($campaign->platform, true) ?? [];
            
            // Flag awal penanda apakah akun affiliator memenuhi kualifikasi program ini
            $isQualified = true;

            foreach ($platformCriteria as $platformName => $criteria) {
                $minFollowers = (int) ($criteria['followers'] ?? 0);
                $minGmv = (int) ($criteria['gmv'] ?? 0);

                // KUALIFIKASI PLATFORM 1: TIKTOK
                if (strcasecmp($platformName, 'TikTok') === 0) {
                    if (empty($affiliator->nama_tiktok) || 
                        $affiliator->foll_tiktok < $minFollowers || 
                        $affiliator->gmv_tt < $minGmv) {
                        $isQualified = false;
                        break; // Gagal di satu platform, hentikan pengecekan platform lain untuk campaign ini
                    }
                } 
                
                // KUALIFIKASI PLATFORM 2: INSTAGRAM (Filter followers saja karena tidak ada kolom gmv_ig)
                elseif (strcasecmp($platformName, 'Instagram') === 0) {
                    if (empty($affiliator->nama_ig) || 
                        $affiliator->foll_ig < $minFollowers) {
                        $isQualified = false;
                        break;
                    }
                } 
                
                // KUALIFIKASI PLATFORM 3: SHOPEE
                elseif (strcasecmp($platformName, 'Shopee') === 0) {
                    if (empty($affiliator->nama_shopee) || 
                        $affiliator->foll_shopee < $minFollowers || 
                        $affiliator->gmv_shopee < $minGmv) {
                        $isQualified = false;
                        break;
                    }
                }
            }

            // 5. Jika lolos seluruh kualifikasi platform (atau campaign tidak mengikat syarat platform tertentu)
            if ($isQualified) {
                $campaign->produk_array = json_decode($campaign->produk, true) ?? [];
                $campaign->platform_array = $platformCriteria;
                
                // Set counter bawaan
                $campaign->video_saat_ini = 0; // Karena statusnya belum bergabung
                $campaign->affiliator_saat_ini = DB::table('aff_handle')->where('id_campaign', $campaign->id)->count();
                
                $activeCampaigns[] = $campaign;
            }
        }

        // Return ke View Dashboard Anda bawa serta datanya
        return view('affiliator.campaign', compact('activeCampaigns', 'joinedCampaignIds', 'products'));
    }

    public function join(Request $request)
    {
        // 1. Validasi input: id_campaign harus ada, pilihan_produk wajib ada, berupa array, dan minimal pilih 1
        $request->validate([
            'id_campaign' => 'required|exists:campaign,id',
            'pilihan_produk' => 'required|array|min:1',
            'pilihan_produk.*' => 'integer', // Memastikan setiap item di dalam array adalah ID produk (integer)
            'boost_code' => 'nullable|string|max:50'
        ]);

        // 2. Ambil ID Affiliator berdasarkan user yang sedang login
        $affiliatorId = DB::table('affiliator')->where('id_user', Auth::id())->first()->id; 
        
        // 3. Pengecekan ganda untuk mencegah duplikasi data registrasi pada campaign yang sama
        $exists = DB::table('aff_handle')
            ->where('id_affiliator', $affiliatorId)
            ->where('id_campaign', $request->id_campaign)
            ->exists();

        if (!$exists) {
            // 4. Masukkan data ke database
            DB::table('aff_handle')->insert([
                'id_campaign' => $request->id_campaign,
                'id_affiliator' => $affiliatorId,
                'is_approved' => false,
                'produk' => json_encode($request->pilihan_produk),  
                'boost_code' => $request->boost_code ? strtoupper(trim($request->boost_code)) : null, // Ambil & rapikan kode boost              
                'created_at' => now(),
                'updated_at' => now()
            ]);
            
            return redirect()->back()->with('success', 'Berhasil mendaftar dan memilih produk untuk campaign baru!');
        }

        return redirect()->back()->with('error', 'Anda sudah mendaftar atau mengikuti campaign ini.');
    }

    public function approve()
    {
        $pendingApprovals = DB::table('aff_handle')
            // Hubungkan ke tabel affiliator terlebih dahulu
            ->join('affiliator', 'aff_handle.id_affiliator', '=', 'affiliator.id')
            // Hubungkan dari tabel affiliator baru ke master data users
            ->join('users', 'affiliator.id_user', '=', 'users.id')
            ->join('campaign', 'aff_handle.id_campaign', '=', 'campaign.id')
            ->select(
                'aff_handle.id as handle_id',
                'aff_handle.created_at',
                'users.name as affiliator_name',
                'users.email as affiliator_email',
                'campaign.nama_campaign',
                'campaign.tanggal_mulai',
                'campaign.tanggal_selesai',
                'campaign.platform',
                'affiliator.url_tiktok',
                'affiliator.url_ig',
                'affiliator.url_shopee',
                'affiliator.nama_tiktok',
                'affiliator.nama_ig',
                'affiliator.nama_shopee',
                'affiliator.gmv_tt',
                'affiliator.gmv_shopee'
            )
            ->where('aff_handle.is_approved', false)
            ->orderBy('aff_handle.created_at', 'desc')
            ->get();

        foreach ($pendingApprovals as $row) {
            // Decode platform data JSON dari campaign ke array PHP biasa
            $row->platform_required = json_decode($row->platform, true) ?? [];
        }

        return view('admin.approval', compact('pendingApprovals'));
    }

    public function approve_affiliator($id)
    {
        DB::table('aff_handle')
            ->where('id', $id)
            ->update([
                'is_approved' => true,
                'updated_at' => now()
            ]);

        return redirect()->back()->with('success', 'Affiliator berhasil disetujui untuk mengikuti campaign!');
    }

    public function show_campaign_dashboard($id)
    {
        $isAdmin = (Auth::id() == 1);
        $affHandle = null;
        $affiliator = null;

        if (!$isAdmin) {
            // 🧑‍💻 JALUR AFFILIATOR: Harus terdaftar dan aktif di campaign ini
            $affiliator = DB::table('affiliator')->where('id_user', Auth::id())->first();
            
            if (!$affiliator) {
                return redirect()->route('dashboard')->with('error', 'Anda bukan affiliator terdaftar.');
            }

            $affHandle = DB::table('aff_handle')
                ->where('id_campaign', $id)
                ->where('id_affiliator', $affiliator->id)
                ->where('is_approved', true)
                ->first();

            if (!$affHandle) {
                return redirect()->route('dashboard')->with('error', 'Akses ditolak atau belum disetujui.');
            }
        }

        // Ambil data Master Campaign
        $campaign = DB::table('campaign')->where('id', $id)->first();
        if (!$campaign) { abort(404); }
        
        // =========================================================================
        // ✨ KOREKSI UTAMA: Pemisahan ID Produk Berdasarkan Role (Admin vs Affiliator)
        // =========================================================================
        if ($isAdmin) {
            // 👑 ADMIN: Mengambil semua data produk bawaan campaign saat dibuat
            $campaignProducts = json_decode($campaign->produk, true) ?? []; 
            $productIds = array_column($campaignProducts, 'id_produk');
        } else {
            // 🧑‍💻 AFFILIATOR: Mengambil data produk pilihan yang ia centang saat mendaftar
            // Kita membaca dari kolom 'produk' milik tabel 'aff_handle'
            $affiliatorProducts = json_decode($affHandle->produk, true) ?? [];
            
            // Cek struktur array JSON Anda, jika ia berupa array ID langsung: [1, 2, 3]
            // Gunakan: $productIds = $affiliatorProducts;
            // Namun jika strukturnya berupa object [{id_produk: 1}, {id_produk: 2}], gunakan baris di bawah:
            $productIds = array_column($affiliatorProducts, 'id_produk');
            
            // Jaga-jaga jika struktur data JSON di aff_handle Anda ternyata adalah array ID langsung
            if (empty($productIds) && !empty($affiliatorProducts)) {
                $productIds = $affiliatorProducts;
            }
        }

        // 3. Summary Counters dinamis berdasarkan hasil filter $productIds di atas
        $totalProduk = count($productIds);

        // Otomatis total merek juga akan ikut menyusut mengikuti jumlah produk pilihan si affiliator
        $totalMerek = DB::table('produk')
            ->whereIn('id', $productIds)
            ->distinct('merek_id')
            ->count('merek_id');

        $totalAffiliator = DB::table('aff_handle')
            ->where('id_campaign', $id)
            ->where('is_approved', true)
            ->count();

        // =========================================================================
        // 🎥 PROSES QUERY DATA VIDEO SUBMISSION (Tetap Aman Seperti Bawaan Anda)
        // =========================================================================
        if ($isAdmin) {
            $totalVideo = DB::table('up_video')
                ->join('aff_handle', 'up_video.id_affhandle', '=', 'aff_handle.id')
                ->where('aff_handle.id_campaign', $id)
                ->count();

            $dataVideo = DB::table('up_video')
                ->join('aff_handle', 'up_video.id_affhandle', '=', 'aff_handle.id')
                ->join('affiliator', 'aff_handle.id_affiliator', '=', 'affiliator.id')
                ->join('users', 'affiliator.id_user', '=', 'users.id')
                ->join('produk', 'up_video.id_produk', '=', 'produk.id')
                ->join('merek', 'produk.merek_id', '=', 'merek.id')
                ->select('up_video.*', 'merek.nama_merek', 'produk.nama_produk', 'users.name as nama_affiliator', 'affiliator.contact')
                ->where('aff_handle.id_campaign', $id)
                ->orderBy('up_video.id', 'desc')
                ->get();
        } else {
            $totalVideo = DB::table('up_video')
                ->where('id_affhandle', $affHandle->id)
                ->count();

            $dataVideo = DB::table('up_video')
                ->join('produk', 'up_video.id_produk', '=', 'produk.id')
                ->join('merek', 'produk.merek_id', '=', 'merek.id')
                ->select('up_video.*', 'merek.nama_merek', 'produk.nama_produk')
                ->where('up_video.id_affhandle', $affHandle->id)
                ->orderBy('up_video.id', 'desc')
                ->get();
        }

        // Statistik Top Brand
        if ($isAdmin) {
            $topBrands = DB::table('up_video')
                ->join('aff_handle', 'up_video.id_affhandle', '=', 'aff_handle.id')
                ->join('produk', 'up_video.id_produk', '=', 'produk.id')
                ->join('merek', 'produk.merek_id', '=', 'merek.id')
                ->select('merek.nama_merek', DB::raw('count(up_video.id) as total_videos'))
                ->where('aff_handle.id_campaign', $id)
                ->groupBy('merek.id', 'merek.nama_merek')
                ->orderBy('total_videos', 'desc')
                ->get();
        } else {
            $topBrands = DB::table('up_video')
                ->join('aff_handle', 'up_video.id_affhandle', '=', 'aff_handle.id')
                ->join('produk', 'up_video.id_produk', '=', 'produk.id')
                ->join('merek', 'produk.merek_id', '=', 'merek.id')
                ->select('merek.nama_merek', DB::raw('count(up_video.id) as total_videos'))
                ->where('aff_handle.id_campaign', $id)
                ->where('aff_handle.id_affiliator', $affiliator->id)
                ->groupBy('merek.id', 'merek.nama_merek')
                ->orderBy('total_videos', 'desc')
                ->get();
        }

        $maxVideos = $topBrands->max('total_videos') ?? 0;

        return view('campaign_dashboard', compact(
            'campaign', 'totalMerek', 'totalProduk', 'totalAffiliator', 
            'totalVideo', 'dataVideo', 'topBrands', 'maxVideos', 'isAdmin'
        ));
    }

    public function show_campaign_products($id)
    {
        $isAdmin = (Auth::id() == 1);
        
        // 1. Ambil data master Campaign dasar
        $campaign = DB::table('campaign')->where('id', $id)->first();
        if (!$campaign) { abort(404); }

        // =========================================================================
        // ✨ KOREKSI UTAMA: Filter Array Produk Berdasarkan Role (Admin vs Affiliator)
        // =========================================================================
        if ($isAdmin) {
            // 👑 ADMIN: Gunakan semua produk bawaan campaign
            $produkArray = json_decode($campaign->produk, true) ?? [];
        } else {
            // 🧑‍💻 AFFILIATOR: Cari data pendaftaran mereka di campaign ini
            $affiliator = DB::table('affiliator')->where('id_user', Auth::id())->first();
            
            if (!$affiliator) {
                return redirect()->route('dashboard')->with('error', 'Anda bukan affiliator terdaftar.');
            }

            $affHandle = DB::table('aff_handle')
                ->where('id_campaign', $id)
                ->where('id_affiliator', $affiliator->id)
                ->where('is_approved', true)
                ->first();

            if (!$affHandle) {
                return redirect()->route('dashboard')->with('error', 'Akses ditolak atau belum disetujui.');
            }

            // Ambil produk pilihan affiliator dari aff_handle
            $affiliatorProducts = json_decode($affHandle->produk, true) ?? [];

            // Normalisasi struktur data JSON aff_handle agar seragam dengan template $campaign->produk
            // Menjaga jika aff_handle hanya menyimpan array ID langsung seperti: [1, 2, 3]
            if (!empty($affiliatorProducts) && !is_array(reset($affiliatorProducts))) {
                $produkArray = array_map(function($prodId) {
                    return ['id_produk' => $prodId];
                }, $affiliatorProducts);
            } else {
                $produkArray = $affiliatorProducts;
            }
        }

        // Ambil semua ID Produk yang telah difilter di atas
        $productIds = collect($produkArray)->pluck('id_produk')->toArray();

        // 2. Query ke database untuk mengambil detail nama produk dan nama merek terkait
        $products = DB::table('produk')
            ->leftJoin('merek', 'produk.merek_id', '=', 'merek.id')
            ->whereIn('produk.id', $productIds)
            ->select('produk.*', 'merek.nama_merek')
            ->get()
            ->keyBy('id');

        // Suntik array produk yang sudah difilter ke dalam object campaign
        $campaign->produk_array = $produkArray;

        // Tambahkan variabel $isAdmin ke dalam compact untuk mempermudah pengecekan di Blade
        return view('campaign_product', compact('campaign', 'products', 'isAdmin'));
    }

    /**
     * LEVEL 3: Detail Produk & Form Submit Link
     */
    public function show_product_submission_detail($id, $id_produk)
    {
        $campaign = DB::table('campaign')->where('id', $id)->first();
        if (!$campaign) { abort(404); }

        // =========================================================================
        // ✨ TAMBAHAN UTAMA: Ambil data target total_video dari JSON Column Campaign
        // =========================================================================
        $produkArray = json_decode($campaign->produk, true) ?? []; // Sesuaikan jika nama kolomnya 'produk' atau 'produk_array'
        $campaignProductData = collect($produkArray)->firstWhere('id_produk', $id_produk);
        
        if (!$campaignProductData) {
            abort(404, 'Produk tidak terdaftar dalam campaign ini.');
        }

        // 2. Ambil data produk spesifik
        $selectedProduct = DB::table('produk')
            ->leftJoin('merek', 'produk.merek_id', '=', 'merek.id')
            ->where('produk.id', $id_produk)
            ->select('produk.*', 'merek.nama_merek')
            ->first();
        
        if (!$selectedProduct) { abort(404); }

        // Inject data target video dan komisi dari JSON ke object produk supaya bisa dibaca di Blade
        $selectedProduct->total_video_target = $campaignProductData['jumlah_video'] ?? 0;
        $selectedProduct->komisi = $campaignProductData['komisi'] ?? 0;

        // 3. Ambil data affiliator dengan proteksi jika data null
        $affiliator = DB::table('affiliator')->where('id_user', Auth::id())->first();
        if (!$affiliator) { abort(403, 'Anda bukan affiliator terdaftar.'); }

        // 4. Ambil data handle campaign
        $affHandle = DB::table('aff_handle')
            ->where('id_campaign', $id)
            ->where('id_affiliator', $affiliator->id)
            ->first();
            
        if (!$affHandle) { abort(403, 'Anda belum terdaftar di campaign ini.'); }
        
        // 5. Ambil riwayat video user khusus untuk produk dan campaign ini
        $videosForThisProduct = DB::table('up_video')
            ->where('id_affhandle', $affHandle->id)
            ->where('id_produk', $id_produk)
            ->orderBy('id', 'desc')
            ->get();

        return view('product_submission_affiliator', compact('campaign', 'selectedProduct', 'videosForThisProduct'));
    }

    public function admin_show_product_submission_detail($id, $id_produk)
    {
        if (Auth::id() != 1) { abort(403); } // Proteksi Admin

        $campaign = DB::table('campaign')->where('id', $id)->first();
        if (!$campaign) { abort(404); }

        $selectedProduct = $this->getCampaignProductData($campaign, $id_produk);

        // Ambil daftar orang yang join
        $affiliatorsList = DB::table('aff_handle')
            ->join('affiliator', 'aff_handle.id_affiliator', '=', 'affiliator.id')
            ->join('users', 'affiliator.id_user', '=', 'users.id')
            ->where('aff_handle.id_campaign', $id)
            ->where('aff_handle.is_approved', true)
            ->select('aff_handle.id as id_affhandle', 'users.name as nama_affiliator')
            ->get();

        foreach ($affiliatorsList as $aff) {
            $aff->total_submitted = DB::table('up_video')
                ->where('id_affhandle', $aff->id_affhandle)
                ->where('id_produk', $id_produk)
                ->count();
        }

        $videosForThisProduct = collect();
        $selectedAffiliator = null;

        if (request()->has('affhandle_id')) {
            $targetHandleId = request('affhandle_id');
            $selectedAffiliator = collect($affiliatorsList)->firstWhere('id_affhandle', $targetHandleId);
            $videosForThisProduct = DB::table('up_video')->where('id_affhandle', $targetHandleId)->where('id_produk', $id_produk)->orderBy('id', 'desc')->get();
        }

        return view('product_submission_admin', [
            'campaign' => $campaign,
            'selectedProduct' => $selectedProduct,
            'affiliatorsList' => $affiliatorsList,
            'videosForThisProduct' => $videosForThisProduct,
            'selectedAffiliator' => $selectedAffiliator,
            'isAdmin' => true
        ]);
    }

    private function getCampaignProductData($campaign, $id_produk) {
        $produkArray = json_decode($campaign->produk, true) ?? [];
        $campaignProductData = collect($produkArray)->firstWhere('id_produk', $id_produk);
        if (!$campaignProductData) { abort(404, 'Produk tidak ada di campaign ini.'); }

        $product = DB::table('produk')->leftJoin('merek', 'produk.merek_id', '=', 'merek.id')->where('produk.id', $id_produk)->select('produk.*', 'merek.nama_merek')->first();
        if (!$product) { abort(404); }

        $product->total_video_target = $campaignProductData['jumlah_video'] ?? $campaignProductData['total_video'] ?? 0;
        $product->komisi = $campaignProductData['komisi'] ?? 0;
        return $product;
    }

    /**
     * PROSES ACTION: Handle data form POST link video
     */
    public function store_video_submission(Request $request)
    {
        $request->validate([
            'id_campaign' => 'required',
            'id_produk'   => 'required',
            'link_video'  => 'required|url'
        ]);

        $affiliator = DB::table('affiliator')->where('id_user', Auth::id())->first()->id;

        $affhandle = DB::table('aff_handle')->where('id_campaign', $request->id_campaign)->where('id_affiliator', $affiliator)->first()->id;

        // Insert data langsung menggunakan DB::table
        DB::table('up_video')->insert([
            'id_affhandle' => $affhandle,
            'id_produk'   => $request->id_produk,
            'link_video'  => $request->link_video,
        ]);

        return redirect()->route('affiliator.campaign.products.detail', [
            'id'        => $request->id_campaign,
            'id_produk' => $request->id_produk
        ])->with('success', 'Tautan video submission berhasil dikirim!');
    }
}
