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
        
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->enum('language', ['en', 'hi'])->nullable()->default('en')->comment('en:english, hi:hindi');
            $table->enum('role', ['user','astrologer'])->comment('astrologer, user');
            $table->string('mobile')->nullable();
            $table->string('email')->nullable();
            $table->string('password')->nullable();
            $table->enum('login_via',['mobile','email','google','facebook','apple'])->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('full_name')->nullable();
            $table->string('display_name')->nullable();
            $table->string('gender')->nullable();
            $table->string('dob')->nullable();
            $table->string('dot')->nullable();
            $table->string('pob')->nullable();
            $table->string('profile_pic')->nullable();
            $table->enum('merital_status',['Married','Single','Divorced','Widowed'])->nullable();
            $table->enum('status', [0,1,2,3,4])->default(1)->comment('0:pending, 1:approved, 2:hold, 3:reject, 4:blocked');
            $table->text('comment')->nullable();
            $table->string('firebase_token')->nullable();
            $table->string('device_id')->nullable();
            $table->string('token')->nullable();
            $table->string('open_app')->default('first')->nullable();
            $table->enum('blocked_by_admin', [0,1])->default(0)->comment('0:nob-blocked, 1:blocked');
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
