<?php
// database/migrations/xxxx_xx_xx_000007_create_ministry_members_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ministry_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ministry_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->enum('role', ['leader', 'coordinator', 'member', 'volunteer'])->default('member');
            $table->date('joined_date')->nullable();
            $table->text('responsibilities')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->unique(['ministry_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ministry_members');
    }
};