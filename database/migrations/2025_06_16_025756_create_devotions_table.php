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
            Schema::create('devotions', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->text('bible_verse'); // Ayat Alkitab
                $table->text('content'); // Isi renungan
                $table->text('prayer')->nullable(); // Doa
                $table->date('devotion_date'); // Tanggal tayang renungan
                $table->enum('status', ['draft', 'published'])->default('draft');
                $table->timestamps();

                // Index untuk pencarian berdasarkan tanggal
                $table->index('devotion_date');
                $table->unique('devotion_date'); // Satu renungan per hari
            });
        }

        /**
         * Reverse the migrations.
         */
        public function down(): void
        {
            Schema::dropIfExists('devotions');
        }
    };
