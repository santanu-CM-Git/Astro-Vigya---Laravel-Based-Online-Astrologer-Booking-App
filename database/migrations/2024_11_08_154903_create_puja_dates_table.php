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
        Schema::create('puja_dates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('puja_id')->constrained('pujas', 'id')->onDelete('cascade');
            $table->date('date');
            $table->time('st')->nullable();
            $table->time('et')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('puja_dates');
    }
};
