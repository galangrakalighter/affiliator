<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('campaign', function (Blueprint $table) {
            $table->id();
            $table->string('nama_campaign');
            $table->json('produk');
            $table->integer('jumlah_affiliator');
            $table->integer('jumlah_allvideo');
            $table->json('platform');
            $table->text('deskripsi');
            $table->text('sow');
            $table->string('file_brief')->nullable();
            $table->string('tipe_rate');
            $table->string('status');
            $table->foreignId('merek_id')->constrained('merek')->onDelete('cascade');
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('campaign');
    }
};
