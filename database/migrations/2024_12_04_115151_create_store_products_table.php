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
        Schema::create('store_products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('category_id')->constrained('store_categories','id')->onDelete('cascade');
            $table->string('origin')->nullable();
            $table->text('description')->nullable();
            $table->text('benefit')->nullable();
            $table->text('refund')->nullable();
            $table->decimal('max_price',10,2)->nullable();
            $table->decimal('price', 10, 2); // Base price
            $table->text('images')->nullable();
            $table->enum('is_varient', ['0', '1'])->default('1')->comment('1:yes 0:no');
            $table->enum('status', ['0', '1'])->default('1')->comment('1:Active 0:inactive');
            $table->text('sku')->nullable();
            $table->text('hsn')->nullable();
            $table->text('length')->nullable();
            $table->text('breadth')->nullable();
            $table->text('height')->nullable();
            $table->text('weight')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('store_products');
        // Schema::dropIfExists('store_product_variations');
        // Schema::dropIfExists('carts');
    }
};
