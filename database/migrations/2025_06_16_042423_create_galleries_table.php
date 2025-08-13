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
        Schema::create('galleries', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->json('images'); // Array untuk multiple images
            $table->enum('category', ['lahai_roi', 'irene', 'gabungan'])->default('gabungan');
            $table->enum('status', ['draft', 'published'])->default('draft');
            $table->date('event_date')->nullable(); // Tanggal acara/kegiatan
            $table->timestamps();

            // Index untuk pencarian
            $table->index('category');
            $table->index('status');
            $table->index('event_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('galleries');
    }
};
