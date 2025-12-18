<?php
// database/migrations/xxxx_xx_xx_000004_create_sermons_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sermons', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');
            $table->text('scripture')->nullable();
            $table->string('book')->nullable();
            $table->integer('chapter')->nullable();
            $table->integer('verse_start')->nullable();
            $table->integer('verse_end')->nullable();
            $table->foreignId('speaker_id')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('series_id')->nullable()->constrained('sermon_series')->onDelete('set null');
            $table->string('audio_file')->nullable();
            $table->string('video_file')->nullable();
            $table->string('video_url')->nullable();
            $table->string('thumbnail')->nullable();
            $table->integer('duration')->nullable(); // Duration in seconds
            $table->integer('views')->default(0);
            $table->integer('downloads')->default(0);
            $table->string('notes_file')->nullable();
            $table->json('tags')->nullable();
            $table->boolean('is_published')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->timestamp('preached_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sermons');
    }
};