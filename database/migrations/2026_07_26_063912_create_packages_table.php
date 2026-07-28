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
        Schema::create('packages', function (Blueprint $table) {
            $table->id();

            $table->foreignId('package_category_id')
                ->constrained('package_categories')
                ->restrictOnDelete();

            $table->string('package_name',100)->index();

            $table->text('description');

            $table->decimal('price',12,2);

            $table->unsignedSmallInteger('duration');

            $table->unsignedSmallInteger('edited_photo');

            $table->unsignedSmallInteger('max_people')->default(1);

            $table->unsignedSmallInteger('delivery_day')->default(7);

            $table->string('thumbnail')->nullable();

            $table->boolean('status')->default(true);

            $table->timestamps();

            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('packages');
    }
};
