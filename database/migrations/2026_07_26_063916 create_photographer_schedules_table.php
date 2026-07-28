<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('photographer_schedules', function (Blueprint $table) {

        $table->id();

        $table->foreignId('photographer_id')
            ->constrained('photographers')
            ->cascadeOnUpdate()
            ->restrictOnDelete();

        $table->date('schedule_date');

        $table->time('start_time');

        $table->time('end_time');

        $table->enum('schedule_status', [
            'available',
            'booked',
            'blocked'
        ])->default('available');

        $table->text('notes')->nullable();

        $table->timestamps();

        $table->softDeletes();

        $table->unique([
            'photographer_id',
            'schedule_date',
            'start_time'
        ], 'photographer_schedule_unique');

    });

    DB::statement("
        ALTER TABLE photographer_schedules
        ADD CONSTRAINT photographer_schedule_time_check
        CHECK (start_time < end_time);
    ");
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("
        ALTER TABLE photographer_schedules
        DROP CONSTRAINT IF EXISTS photographer_schedule_time_check;
        ");

        Schema::dropIfExists('photographer_schedules');
    }
};
