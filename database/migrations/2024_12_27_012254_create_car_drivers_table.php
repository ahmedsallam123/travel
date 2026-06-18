<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up()
    {
        Schema::create('car_drivers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('car_id')->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->string('driver_name');
            $table->string('driver_phone')->unique()->nullable();
            $table->string('national_id')->unique()->nullable();
            $table->boolean('status')->default(1);
            $table->timestamps();
        });
    }

   
    public function down()
    {
        Schema::dropIfExists('car_drivers');
    }
};
