<?php
// database/migrations/xxxx_xx_xx_000016_create_gallery_items_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gallery_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('gallery_id')->constrained()->onDelete('cascade');
            $table->string('title')->nullable();
            $table->text('description')->nullable();
            $table->string('file_path');
            $table->enum('type', ['image', 'video'])->default('image');
            $table->string('thumbnail')->nullable();
            $table->integer('sort_order')->default(0);
            $table->json('metadata')->nullable(); // JSON: {width: 1920, height: 1080, duration: 120, etc.}
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gallery_items');
    }
};