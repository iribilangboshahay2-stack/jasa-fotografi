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
        Schema::create('booking_status_logs', function (Blueprint $table) {
        $table->id();

        // Booking
        $table->foreignId('booking_id')
            ->constrained('bookings')
            ->cascadeOnUpdate()
            ->cascadeOnDelete();

        // Status lama
        $table->foreignId('old_status_id')
            ->constrained('booking_statuses')
            ->cascadeOnUpdate()
            ->restrictOnDelete();

        // Status baru
        $table->foreignId('new_status_id')
            ->constrained('booking_statuses')
            ->cascadeOnUpdate()
            ->restrictOnDelete();

        // Admin yang mengubah
        $table->foreignId('updated_by')
            ->nullable()
            ->constrained('users')
            ->cascadeOnUpdate()
            ->nullOnDelete();

        // Catatan
        $table->text('notes')->nullable();

        $table->timestamps();

        $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('booking_status_logs');
    }
};
