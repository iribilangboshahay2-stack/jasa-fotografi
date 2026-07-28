<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
        $table->id();

        $table->foreignId('booking_id')
            ->constrained('bookings')
            ->cascadeOnUpdate()
            ->cascadeOnDelete();

        $table->foreignId('payment_method_id')
            ->constrained('payment_methods')
            ->cascadeOnUpdate()
            ->restrictOnDelete();

        $table->string('payment_code',30)->unique();

        $table->timestamp('payment_date')->useCurrent();

        $table->decimal('amount',12,2);

        $table->enum('payment_type',[
            'dp',
            'settlement',
            'refund'
        ]);

        $table->enum('payment_status',[
            'pending',
            'verified',
            'rejected'
        ])->default('pending');

        $table->string('proof_image')->nullable();

        $table->text('admin_notes')->nullable();

        $table->foreignId('verified_by')
            ->nullable()
            ->constrained('users')
            ->cascadeOnUpdate()
            ->nullOnDelete();

        $table->timestamp('verified_at')->nullable();

        $table->text('rejection_reason')->nullable();

        $table->timestamps();

        $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
