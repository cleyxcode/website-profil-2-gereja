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
        Schema::create('contacts', function (Blueprint $table) {
            $table->id();
            $table->string('church_name'); // Nama gereja
            $table->text('address'); // Alamat lengkap
            $table->string('phone')->nullable(); // Nomor telepon
            $table->string('whatsapp')->nullable(); // Nomor WhatsApp
            $table->string('email')->nullable(); // Email
            $table->text('google_maps_embed')->nullable(); // Google Maps embed code
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contacts');
    }
};
