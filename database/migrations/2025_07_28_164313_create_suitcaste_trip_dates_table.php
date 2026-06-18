<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   
    public function up()
    {                //تواريخ الرحلات 
        Schema::create('suitcaste_trip_dates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('suitcase_id')->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->date('from');
            $table->date('to');
            $table->integer('subscriber_count')->default(0);
            $table->integer('used')->default(0);
            $table->timestamps();
        });
    }

    
    public function down()
    {
        Schema::dropIfExists('suitcaste_trip_dates');
    }
};
