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
        Schema::create('bookings', function (Blueprint $table) {
        $table->id();

        $table->string('booking_code',30)->unique();

        $table->timestamp('booking_date')->useCurrent();

        $table->foreignId('user_id')
            ->constrained('users')
            ->cascadeOnUpdate()
            ->restrictOnDelete();

        $table->foreignId('package_id')
            ->constrained('packages')
            ->cascadeOnUpdate()
            ->restrictOnDelete();

        $table->foreignId('schedule_id')
            ->constrained('photographer_schedules')
            ->cascadeOnUpdate()
            ->restrictOnDelete();

        $table->foreignId('booking_status_id')
            ->constrained('booking_statuses')
            ->cascadeOnUpdate()
            ->restrictOnDelete();

        $table->text('location');

        $table->text('notes')->nullable();

        $table->text('admin_notes')->nullable();

        $table->text('cancel_reason')->nullable();

        $table->decimal('total_price',12,2);

        $table->decimal('down_payment',12,2)->default(0);

        $table->decimal('remaining_payment',12,2)->default(0);

        $table->enum('payment_status',[
            'unpaid',
            'down_payment',
            'paid',
            'refund'
        ])->default('unpaid');

        $table->timestamps();

        $table->softDeletes();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
