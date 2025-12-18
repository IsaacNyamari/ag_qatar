<?php
// database/migrations/xxxx_xx_xx_000015_create_galleries_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('galleries', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->enum('type', ['photos', 'videos', 'mixed'])->default('photos');
            $table->string('cover_image')->nullable();
            $table->enum('category', ['events', 'ministries', 'worship', 'outreach', 'other'])->default('events');
            $table->date('event_date')->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('galleries');
    }
};