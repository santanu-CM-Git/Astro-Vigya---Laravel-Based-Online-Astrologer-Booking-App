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
        //
        Schema::create('store_category_variation', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('store_categories')->onDelete('cascade');
            $table->foreignId('variation_type_id')->constrained('store_variation_types')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
