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
        Schema::create('up_video', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_affhandle')->constrained('aff_handle')->onDelete('cascade');
            $table->foreignId('id_produk')->constrained('produk')->onDelete('cascade');
            $table->string('link_video', 2048);
            $table->string('note')->nullable();
            $table->json('trafic')->nullable();
            $table->string('status_video');
            $table->string('hook');
            $table->string('cta');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('up_video');
    }
};
