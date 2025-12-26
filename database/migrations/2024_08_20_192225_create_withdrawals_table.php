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
        Schema::create('withdrawals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users', 'id')->onDelete('cascade');
            $table->date('withdrawl_date');
            $table->decimal('withdrawal_amount', 10, 2)->default(0);
            $table->string('description')->default('release request');
            $table->string('razorpay_payment_id')->nullable();
            $table->string('order_id')->nullable();
            $table->string('trasnsaction_id')->nullable();
            $table->enum('status', [0, 1, 2, 3])->default(0)->comment('0: pending, 1: approved, 2: released, 3: rejected');
            $table->longText('payment_response')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('withdrawals');
    }
};
