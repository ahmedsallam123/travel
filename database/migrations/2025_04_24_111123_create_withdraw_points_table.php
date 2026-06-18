<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up()
    {                 //سحب النقاط
        Schema::create('withdraw_points', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('points')->default(0);
            $table->foreignId('user_id')->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->string('number');
            $table->enum('type',
                [
                    "0" // pending
                    , "1" // accepted
                    , "2" // refused
                ])->default(0);

            $table->foreignId('payment_method_id')->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->timestamps();
        });
    }

    
    public function down()
    {
        Schema::dropIfExists('withdraw_points');
    }
};
