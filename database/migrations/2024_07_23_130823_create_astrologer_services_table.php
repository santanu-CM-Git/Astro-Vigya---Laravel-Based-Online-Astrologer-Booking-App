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
        Schema::create('astrologer_services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users', 'id')->onDelete('cascade');
            $table->string('consultation')->default('astrology');
            $table->integer('rate_price')->nullable()->comment('call or chats per minute');
            $table->enum('remedies_service', [0,1])->default(0)->comment('0:No, 1: yes ( availabil for puja');
            // $table->enum('plateform_fees', [0,1])->default(1)->comment('0:reject, 1:accept (50% will be deducted as platform fees)');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('astrologer_services');
    }
};
