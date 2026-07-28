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
        Schema::create('payment_methods', function (Blueprint $table) {
        $table->id();

        $table->string('method_name',50)->unique();

        $table->string('account_name',100)->nullable();

        $table->string('account_number',100)->nullable();

        $table->string('logo')->nullable();

        $table->text('description')->nullable();

        $table->unsignedSmallInteger('display_order')->default(1);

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
        Schema::dropIfExists('payment_methods');
    }
};
