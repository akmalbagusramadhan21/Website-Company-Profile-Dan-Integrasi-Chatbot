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
        $table->string('name');
        $table->string('phone');
        $table->text('address');
        $table->string('service');
        $table->integer('price');
        $table->string('payment_method');
        $table->text('notes')->nullable();
        $table->timestamps();
        $table->string('payment_proof')->nullable();
        $table->string('status')->default('pending');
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
