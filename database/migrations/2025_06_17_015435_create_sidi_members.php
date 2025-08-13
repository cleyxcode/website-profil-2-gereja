<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('sidi_members', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nama lengkap
            $table->string('photo')->nullable(); // Foto
            $table->date('birth_date')->nullable(); // Tanggal lahir
            $table->string('birth_place')->nullable(); // Tempat lahir
            $table->enum('gender', ['male', 'female']); // Jenis kelamin
            $table->text('address')->nullable(); // Alamat lengkap
            $table->date('sidi_date'); // Tanggal sidi
            $table->string('sidi_location')->nullable(); // Tempat pelaksanaan sidi
            $table->string('pastor_name')->nullable(); // Nama pendeta yang mensidi
            $table->year('sidi_year'); // Tahun sidi untuk grouping
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('sidi_members');
    }
};
