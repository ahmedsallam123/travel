<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   
    public function up(): void
    {                 //ساعات عمل المطاعم
        Schema::create('restaurant_hours', function (Blueprint $table) {
            $table->id();
            $table->foreignId('restaurant_id')->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->time('from');
            $table->time('to');
            $table->string("fromDay")->nullable();
            $table->string("toDay")->nullable();
            $table->timestamps();
        });
    }

    
    public function down(): void
    {
        Schema::dropIfExists('restaurant_hours');;
    }
};
