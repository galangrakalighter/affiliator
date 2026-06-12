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
        Schema::create('affiliator', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_user')->constrained('users')->onDelete('cascade');
            $table->string('nama_tiktok')->nullable();
            $table->string('url_tiktok')->nullable();
            $table->integer('foll_tiktok')->nullable();
            $table->string('nama_ig')->nullable();
            $table->string('url_ig')->nullable();
            $table->integer('foll_ig')->nullable();
            $table->string('nama_shopee')->nullable();
            $table->string('url_shopee')->nullable();
            $table->integer('foll_shopee')->nullable();
            $table->integer('gmv_tt')->nullable();
            $table->integer('gmv_shopee')->nullable();
            $table->string('provinsi');
            $table->string('gender');
            $table->string('contact');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('affiliator');
    }
};
