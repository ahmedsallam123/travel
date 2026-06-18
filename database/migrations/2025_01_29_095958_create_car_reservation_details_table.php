<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   
    public function up()
    {
        Schema::create('car_reservation_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('car_reservation_id')->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('departure_car_time_id')->nullable()->constrained('car_times')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('return_car_time_id')->nullable()->constrained('car_times')->cascadeOnDelete()->cascadeOnUpdate();
            $table->timestamps();
        });
    }

   
    public function down()
    {
        Schema::dropIfExists('car_reservation_details');
    }
};
