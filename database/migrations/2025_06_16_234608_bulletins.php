 <?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
    public function up()
    {
        Schema::create('bulletins', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('file_path');
            $table->string('original_filename');
            $table->integer('file_size'); // in bytes
            $table->enum('type', ['warta', 'tata_ibadah'])->default('warta');
            $table->enum('church', ['lahai_roi', 'irene', 'gabungan'])->default('gabungan');
            $table->enum('status', ['draft', 'published'])->default('draft');
            $table->date('bulletin_date');
            $table->datetime('published_at')->nullable();
            $table->timestamps();
        });
    }
    public function down()
    {
        Schema::dropIfExists('bulletins');
    }
};
