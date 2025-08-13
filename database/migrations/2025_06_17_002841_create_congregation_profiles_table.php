<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('congregation_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // Judul profil
            $table->enum('type', [
                'sejarah',
                'visi_misi',
                'struktur_majelis',
                'info_gereja_lahai_roi',
                'info_gereja_irene',
                'tentang_jemaat'
            ]); // Tipe konten profil
            $table->text('content'); // Konten utama
            $table->string('image')->nullable(); // Foto struktur atau gambar pendukung
            $table->json('additional_images')->nullable(); // Untuk multiple images jika diperlukan
            $table->integer('order')->default(0); // Urutan tampil
            $table->boolean('is_active')->default(true); // Status aktif/tidak
            $table->json('metadata')->nullable(); // Data tambahan seperti alamat, kontak, dll
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('congregation_profiles');
    }
};
