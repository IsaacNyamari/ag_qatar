<?php
// database/migrations/xxxx_xx_xx_000009_create_staff_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('staff', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->unique()->constrained()->onDelete('set null');
            $table->string('title');
            $table->string('position');
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('office')->nullable();
            $table->string('image')->nullable();
            $table->text('bio');
            $table->enum('role', ['pastor', 'elder', 'deacon', 'staff', 'volunteer'])->default('staff');
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->boolean('show_contact')->default(true);
            $table->json('ministries')->nullable(); // JSON array of ministry IDs
            $table->json('social_links')->nullable(); // JSON: {facebook: '', twitter: '', etc.}
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('staff');
    }
};