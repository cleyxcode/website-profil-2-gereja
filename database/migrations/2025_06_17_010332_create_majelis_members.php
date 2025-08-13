<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('majelis_members', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nama lengkap
            $table->string('position'); // Jabatan (Ketua, Sekretaris, Bendahara, dll)
            $table->string('photo')->nullable(); // Foto profil
            $table->text('description')->nullable(); // Deskripsi/biodata singkat
            $table->date('start_date')->nullable(); // Tanggal mulai menjabat
            $table->date('end_date')->nullable(); // Tanggal berakhir jabatan (nullable untuk yang masih aktif)
            $table->enum('status', ['active', 'inactive'])->default('active'); // Status aktif/tidak
            $table->integer('order')->default(0); // Urutan tampil
            $table->enum('church_category', ['lahai_roi', 'irene', 'gabungan'])->default('gabungan'); // Kategori gereja
            $table->json('contact_info')->nullable(); // Info kontak (telepon, email, dll)
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('majelis_members');
    }
};
