<?php
// database/migrations/xxxx_xx_xx_000003_create_event_registrations_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('event_registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->integer('number_of_guests')->default(1);
            $table->json('guest_names')->nullable(); // Names of additional guests
            $table->text('special_requests')->nullable();
            $table->enum('status', ['pending', 'confirmed', 'cancelled', 'attended'])->default('confirmed');
            $table->decimal('amount_paid', 8, 2)->default(0.00);
            $table->string('payment_method')->nullable();
            $table->string('transaction_id')->nullable();
            $table->timestamp('checkin_time')->nullable();
            $table->timestamp('checkout_time')->nullable();
            $table->timestamps();
            
            $table->unique(['event_id', 'user_id']); // Prevent duplicate registrations
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('event_registrations');
    }
};