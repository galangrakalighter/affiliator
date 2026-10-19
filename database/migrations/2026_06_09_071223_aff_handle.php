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
        Schema::create('aff_handle', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_campaign')->constrained('campaign')->onDelete('cascade');
            $table->foreignId('id_affiliator')->constrained('affiliator')->onDelete('cascade');
            $table->boolean('is_approved')->default(false);
            $table->json('produk');
            $table->string('boost_code')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aff_handle');
    }
};
