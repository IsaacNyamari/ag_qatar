<?php
// database/migrations/2025_12_18_000001_create_events_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');
            $table->text('short_description')->nullable();
            $table->date('date');
            $table->time('start_time');
            $table->time('end_time')->nullable();
            $table->string('location');
            $table->string('address')->nullable();
            $table->string('image')->nullable();
            $table->enum('category', ['worship', 'fellowship', 'youth', 'outreach', 'study', 'family', 'other'])->default('fellowship');
            $table->boolean('is_featured')->default(false);
            $table->boolean('requires_rsvp')->default(false);
            $table->integer('max_attendees')->nullable();
            $table->integer('current_attendees')->default(0);
            $table->decimal('price', 8, 2)->default(0.00);
            $table->json('speakers')->nullable();
            $table->json('tags')->nullable();
            $table->string('contact_email')->nullable();
            $table->string('contact_phone')->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamp('published_at')->nullable();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};