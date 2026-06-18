<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   
    public function up()
    {                // نقاط المستخدمين
        Schema::create('point_histories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->string('points');
            $table->string('reference_table');

            $table->timestamps();
        });
    }

   
    public function down()
    {
        Schema::dropIfExists('point_histories');
    }
};
