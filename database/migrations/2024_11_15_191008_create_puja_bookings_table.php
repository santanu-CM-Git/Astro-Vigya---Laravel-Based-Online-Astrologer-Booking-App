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
        Schema::create('puja_bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users','id')->onDelete('cascade');
            $table->foreignId('astrologer_id')->constrained('users','id')->onDelete('cascade');
            $table->foreignId('puja_id')->constrained('pujas','id')->onDelete('cascade');
            $table->foreignId('puja_date_id')->constrained('puja_dates','id')->onDelete('cascade');
            $table->foreignId('puja_available_id')->constrained('puja_availabilities','id')->onDelete('cascade');
            $table->foreignId('transaction_id')->constrained('transactions','id')->onDelete('cascade');
            $table->string('event_id')->nullable();
            $table->string('meetLink')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('puja_bookings');
    }
};
