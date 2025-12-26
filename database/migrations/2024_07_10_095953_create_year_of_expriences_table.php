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
        Schema::create('year_of_expriences', function (Blueprint $table) {
            $table->id();
            $table->string('expriences_years');
           $table->enum('status',[0,1,2])->default(1)->comment('0:inactive , 1:active , 2:deleted');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('year_of_expriences');
    }
};
