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
        Schema::create('session_astrologers', function (Blueprint $table) {
            $table->id();
            $table->string('uuid')->nullable();
            $table->foreignId('user_id')->constrained('users', 'id')->onDelete('cascade');
            $table->foreignId('astrologer_id')->constrained('users', 'id')->onDelete('cascade');
            $table->enum('chat',[0,1])->default(0)->comment('0:not selected , 1:selected');
            $table->enum('call',[0,1])->default(0)->comment('0:not selected , 1:selected');
            $table->integer('free_minute')->default(15)->comment('in minute');
            $table->double('user_available_balance')->nullable()->comment('user wallet balance');
            $table->double('service_rate')->nullable()->comment('astrologer service rate');
            $table->integer('available_min')->default(0)->comment('in munute');

            $table->foreignId('share_birth_id')->constrained('share_birth_details', 'id')->onDelete('cascade');
            $table->date('session_date');
            // $table->date('session_start_date')->nullable();
            // $table->time('session_start_time')->nullable();
            // $table->date('session_end_date')->nullable();
            // $table->time('session_end_time')->nullable();
            $table->datetime('session_request_dt')->nullable();
            $table->datetime('session_start_dt')->nullable();
            $table->datetime('session_end_dt')->nullable();

            $table->enum('session_status',[0,1,2,3])->default(0)->comment('0:pending, 1:ongoing, 2:completed, 3:cancelled');
            $table->enum('user_active',[0,1])->default(0)->comment('0:not-active , 1:active');
            $table->enum('astrologer_active',[0,1])->default(0)->comment('0:not-active , 1:active');

            $table->string('agora_channel_id')->nullable();
            $table->text('agora_token')->nullable();

            $table->double('total_session_time')->nullable()->comment('in minute');
            $table->double('cost')->nullable();
            $table->double('platform_fees')->nullable();
            $table->double('platform_commision')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('session_astrologers');
    }
};
