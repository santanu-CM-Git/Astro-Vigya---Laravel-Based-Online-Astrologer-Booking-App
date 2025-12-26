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
        Schema::create('share_birth_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users', 'id')->onDelete('cascade');
            $table->foreignId('astrologer_id')->nullable()->constrained('users', 'id')->onDelete('cascade');
            $table->string('full_name');
            $table->string('gender');
            $table->string('date_of_birth');
            $table->string('time_of_birth');
            $table->string('place_of_birth');
            $table->string('martial_status')->nullable();
            $table->string('occupation')->nullable();
            $table->string('consult_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('share_birth_details');
    }
};
