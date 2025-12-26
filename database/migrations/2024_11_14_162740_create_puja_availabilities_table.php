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
        Schema::create('puja_availabilities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users','id')->onDelete('cascade');
            $table->foreignId('puja_id')->constrained('pujas', 'id')->onDelete('cascade');
            $table->foreignId('puja_date_id')->constrained('puja_dates','id')->onDelete('cascade');
            $table->date('date');
            $table->time('st');
            $table->time('et');
            $table->enum('booking_status',[0,1])->default('0')->comment('0:not booked , 1:booked');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('puja_availabilities');
    }
};
