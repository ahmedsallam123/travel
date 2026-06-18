<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up()
    {                  //تفاصيل حجوزات الحافلات
        Schema::create('bus_reservation_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bus_reservation_id')->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('bus_chair_id')->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('departure_bus_time_id')->nullable()->constrained('bus_times')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('return_bus_time_id')->nullable()->constrained('bus_times')->cascadeOnDelete()->cascadeOnUpdate();
            $table->timestamps();
        });
    }

   
    public function down()
    {
        Schema::dropIfExists('bus_reservation_details');
    }
};
