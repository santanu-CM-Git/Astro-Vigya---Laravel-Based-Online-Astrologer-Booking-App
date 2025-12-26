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
        Schema::create('carts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users','id')->onDelete('cascade');
            $table->foreignId('store_products_id')->constrained('store_products','id')->onDelete('cascade');
            $table->unsignedBigInteger('store_product_variations_id')->nullable();
            $table->foreign('store_product_variations_id')
                ->references('id')
                ->on('store_product_variations')
                ->onDelete('cascade');
            $table->double('price', 10, 2)->nullable();
            $table->integer('qty')->default(1);
            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('carts');
    }
};
