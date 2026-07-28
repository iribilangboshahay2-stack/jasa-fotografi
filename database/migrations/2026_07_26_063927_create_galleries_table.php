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
        Schema::create('galleries', function (Blueprint $table) {
        $table->id();

        $table->foreignId('booking_id')
            ->constrained('bookings')
            ->cascadeOnUpdate()
            ->cascadeOnDelete();

        $table->string('photo_title',100)->nullable();

        $table->string('photo');

        $table->text('description')->nullable();

        $table->unsignedSmallInteger('photo_order')->default(1);

        $table->boolean('is_downloadable')->default(false);

        $table->foreignId('uploaded_by')
            ->nullable()
            ->constrained('users')
            ->cascadeOnUpdate()
            ->nullOnDelete();

        $table->timestamps();

        $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('galleries');
    }
};
