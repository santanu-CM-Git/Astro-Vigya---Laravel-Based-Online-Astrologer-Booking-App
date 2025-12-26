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
        Schema::create('store_variation_attributes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('variation_type_id')->constrained('store_variation_types')->onDelete('cascade');
            $table->string('attribute');
            $table->enum('status',[0,1])->default(1)->comment('0:inactive 1:active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('store_variation_attributes');
    }
};
