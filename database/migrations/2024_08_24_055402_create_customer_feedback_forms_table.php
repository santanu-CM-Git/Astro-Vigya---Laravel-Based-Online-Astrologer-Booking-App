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
        Schema::create('customer_feedback_forms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users', 'id')->onDelete('cascade');
            $table->foreignId('astrologer_id')->constrained('users', 'id')->onDelete('cascade');
            $table->foreignId('session_id')->constrained('session_astrologers', 'id')->onDelete('cascade');
            $table->string('astrologer_name')->nullable();
            $table->string('customer_feedback_id');
            $table->string('feedback')->nullable();
            $table->enum('specification', ['call','chat','puja'])->nullable()->comment('call, chat, puja for specification'); 
            $table->integer('rating')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customer_feedback_forms');
    }
};
