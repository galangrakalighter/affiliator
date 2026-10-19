<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MerekController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\RegistrationAffiliatorController;

// Halaman Utama (Dapat diakses siapa saja)
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Route Guest (Hanya untuk user yang BELUM login)
Route::middleware(['guest'])->group(function () {
    Route::post('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

// Route Auth (Hanya untuk user yang SUDAH login)
Route::middleware(['auth'])->group(function () {
    // Tombol logout aman di dalam sini
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/merek', [MerekController::class, 'index'])->name('dashboard.merek');
    Route::get('/dashboard/affiliator', [DashboardController::class, 'affiliator'])->name('admin.affiliator');

    Route::resource('merek', MerekController::class);
    Route::resource('produk', ProdukController::class);

    Route::get('dashboard/produk', [RegistrationAffiliatorController::class, 'index'])->name('affiliator.produk');
    Route::post('dashboard/produk', [RegistrationAffiliatorController::class, 'registerProduct'])->name('affiliator.daftar');
    Route::get('/affiliator/produk/{id}', [RegistrationAffiliatorController::class, 'showProduct'])->name('affiliator.produk.detail');
    Route::post('/affiliator/produk', [RegistrationAffiliatorController::class, 'addVideo'])->name('affiliator.produk.video');
    Route::get('/admin/merek/{id}/produk', [DashboardController::class, 'listProdukByMerek'])->name('admin.merek.produk');
    Route::get('/admin/produk/{id}/affiliator', [DashboardController::class, 'viewProductAffiliators'])->name('admin.produk.affiliator');
    
    Route::get('/campaign/approve', [CampaignController::class, 'approve'])->name('campaign.approve');
    Route::post('/campaign/approve/{id}', [CampaignController::class, 'approve_affiliator'])->name('campaign.approve_affiliator');
    Route::resource('campaign', CampaignController::class);
    Route::get('/campaign/{id}/analisis', [CampaignController::class, 'AnalisisCampaign'])->name('campaign.analisis');
    Route::get('/affiliator/campaign', [CampaignController::class, 'ListCampaignActive'])->name('affiliator.campaign');
    Route::post('/affiliator/campaign', [CampaignController::class, 'join'])->name('affiliator.campaign.join');
    Route::get('/affiliator/campaign/{id}', [CampaignController::class, 'show_campaign_dashboard'])->name('affiliator.campaign.detail');
    Route::get('/campaign/{id}/products', [CampaignController::class, 'show_campaign_products'])->name('affiliator.campaign.products');
    Route::get('/campaign/{id}/products/{id_produk}', [CampaignController::class, 'show_product_submission_detail'])->name('affiliator.campaign.products.detail');
    Route::get('/campaign/{id}/products/admin/{id_produk}', [CampaignController::class, 'admin_show_product_submission_detail'])->name('affiliator.campaign.products.detail.admin');
    Route::post('/affiliator/video/store', [CampaignController::class, 'store_video_submission'])->name('affiliator.video.store');
    Route::put('/admin/video/{id}/note', [CampaignController::class, 'admin_update_video_note']);
});