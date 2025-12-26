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
        Schema::create('astrologer_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users', 'id')->onDelete('cascade');
            $table->string('astrologer_id')->nullable();

            $table->string('specialization')->nullable();
            $table->string('language')->nullable();

            $table->foreignId('year_of_experience')->nullable()->constrained('year_of_expriences', 'id')->onDelete('cascade');
            $table->text('short_bio')->nullable();
            $table->foreignId('goverment_id')->nullable()->constrained('goverment_proofs', 'id')->onDelete('cascade');
            $table->string('goverment_id_proof_pic')->nullable();
            $table->foreignId('address_proof_id')->nullable()->constrained('address_proofs', 'id')->onDelete('cascade');
            $table->string('address_proof_pic')->nullable();
            $table->string('facebook_link')->nullable();
            $table->string('instragram_link')->nullable();
            $table->string('linkedin_link')->nullable();
            $table->string('youtube_link')->nullable();
            $table->enum('call_consultancy', [0,1])->default(1)->comment('0:inactive, 1:active,');
            $table->enum('chat_consultancy', [0,1])->default(1)->comment('0:inactive, 1:active,');
            $table->enum('session_for_free', [0,1])->default(1)->comment('0:reject, 1:accept (15 minutes for new user)');
            $table->enum('plateform_fees', [0,1])->default(1)->comment('0:reject, 1:accept (50% will be deducted as platform fees)');
            $table->enum('set_availability', [0,1])->default(0)->comment('0: Not available , 1:available (For online puja');
            $table->enum('show_status', [0,1])->default(0)->comment('0: inactive show , 1:available show (Show user page)');
            $table->double('rating',8,1)->default(0);
            $table->double('puja_rating',8,1)->default(0);

            $table->enum('active_status',[0,1])->default(0)->comment('0:offline , 1:online');
            $table->dateTime('active_time')->nullable();
            $table->enum('session_status',[0,1,2])->default(0)->comment('0:available , 1:ongoing');


            $table->timestamps();

            
        }); 
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('astrologer_details');
    }
};
