<?php
// database/migrations/xxxx_xx_xx_000013_create_prayer_requests_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prayer_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->string('name')->nullable();
            $table->string('email')->nullable();
            $table->enum('type', ['personal', 'family', 'health', 'financial', 'spiritual', 'other'])->default('personal');
            $table->text('request');
            $table->enum('visibility', ['private', 'prayer_team', 'public'])->default('private');
            $table->enum('status', ['pending', 'praying', 'answered', 'closed'])->default('pending');
            $table->integer('prayer_count')->default(0);
            $table->json('prayed_by')->nullable(); // JSON array of user IDs who prayed
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prayer_requests');
    }
};