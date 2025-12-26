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
        Schema::create('store_billings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('group_id')->comment('Group ID for logical grouping');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->double('subtotal', 10, 2)->default(0.00);
            $table->string('coupon')->nullable()->comment('Applied coupon code');
            $table->double('coupon_discount', 10, 2)->default(0.00);
            $table->double('gst_amount', 10, 2)->default(0.00);
            $table->foreignId('shipping_address_id')->constrained('store_addresses')->onDelete('cascade');
            $table->text('shipping_order_id')->nullable();
            $table->text('shipping_chanel_id')->nullable();
            $table->text('shipping_id')->nullable();
            $table->double('shipping_cost', 10, 2)->default(0.00);
            $table->enum('payment_method', ['cod','wallet','neft','rtgs','lazypay','whatsapp', 'emi', 'upi', 'cc', 'dc', 'nb', 'online'])->comment(
                'Payment methods: COD, EMI, UPI, wallet, neft, rtgs, lazypay, whatsapp, Credit/Debit Card, Net Banking, online');
            $table->double('total_amount', 10, 2)->default(0.00);
            $table->string('payment_gateway')->comment('Payment gateway used');
            $table->string('payment_gateway_order_id')->nullable();
            $table->string('transaction_id')->nullable();
            $table->enum('payment_status', ['pending', 'paid'])->default('paid');
            $table->string('shipping_track_link')->nullable()->comment('Tracking link for shipping');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('store_billings');
    }
};
