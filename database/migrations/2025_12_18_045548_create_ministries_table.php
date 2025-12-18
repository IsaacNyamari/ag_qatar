<?php
// database/migrations/xxxx_xx_xx_000006_create_ministries_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ministries', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description');
            $table->text('mission_statement')->nullable();
            $table->string('image')->nullable();
            $table->string('icon')->default('users');
            $table->string('color')->default('#4361ee');
            $table->foreignId('leader_id')->nullable()->constrained('users')->onDelete('set null');
            $table->json('coordinators')->nullable(); // JSON array of coordinator user IDs
            $table->string('meeting_day')->nullable();
            $table->time('meeting_time')->nullable();
            $table->string('meeting_location')->nullable();
            $table->string('contact_email')->nullable();
            $table->string('contact_phone')->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ministries');
    }
};