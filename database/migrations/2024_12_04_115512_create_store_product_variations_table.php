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
        Schema::create('store_product_variations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_products_id')->constrained('store_products','id')->onDelete('cascade');
            $table->json('variation_attributes'); // Store variation attributes in JSON format
            $table->decimal('price', 10, 2)->nullable(); // Specific price for the variation
            $table->integer('stock')->nullable(); // Specific stock for the variation
            $table->enum('is_default',[0,1])->default(0);
            $table->enum('status',[0,1])->default(1)->comment('o:off , 1:on');
            $table->timestamps();
            $table->softDeletes();

            $table->index('store_products_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('store_product_variations');
    }
};
