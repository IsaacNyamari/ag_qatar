<?php
// database/migrations/xxxx_xx_xx_000008_create_donations_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('donations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->string('donor_first_name')->nullable();
            $table->string('donor_last_name')->nullable();
            $table->string('donor_email')->nullable();
            $table->string('donor_phone')->nullable();
            $table->enum('donation_type', ['one_time', 'monthly', 'quarterly', 'yearly'])->default('one_time');
            $table->decimal('amount', 10, 2);
            $table->decimal('processing_fee', 10, 2)->default(0.00);
            $table->decimal('net_amount', 10, 2);
            $table->enum('fund', ['general', 'missions', 'benevolence', 'building', 'youth', 'children', 'other'])->default('general');
            $table->string('designation')->nullable(); // Custom designation
            $table->enum('payment_method', ['credit_card', 'debit_card', 'bank_transfer', 'check', 'cash', 'other'])->default('credit_card');
            $table->string('transaction_id')->unique();
            $table->string('payment_gateway')->default('stripe');
            $table->enum('status', ['pending', 'completed', 'failed', 'refunded', 'cancelled'])->default('pending');
            $table->boolean('is_anonymous')->default(false);
            $table->boolean('is_tax_deductible')->default(true);
            $table->text('notes')->nullable();
            $table->json('metadata')->nullable(); // Additional payment data
            $table->timestamps();
            
            $table->index(['user_id', 'status']);
            $table->index(['created_at', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donations');
    }
};