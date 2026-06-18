<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   
    public function up()
    {                  //حجوزات الباقات
        Schema::create('suitcase_reservations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade')->onUpdate('cascade');
            $table->foreignId('suitcase_trip_date_id')->constrained('suitcaste_trip_dates')->onDelete('cascade')->onUpdate('cascade');
             $table->string('total_price_after_vat')->comment('total price after  vat');
            $table->string('total_price')->comment('total price after add discount if return');
            $table->string('discount')->nullable();
            $table->tinyInteger('process')->default(0)->comment('0 for pending 1 for processed 2 for completed 3 for cancelled');
            $table->timestamp('cancelled_at')->nullable();
            $table->integer('guests')->default(1)->comment('number of guests');
            $table->timestamps();
        });
    }

    
    public function down()
    {
        Schema::dropIfExists('suitcase_reservations');
    }
};
