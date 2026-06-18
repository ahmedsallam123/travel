<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up()
     {                // حجوزات السيارات
        Schema::create('car_reservations', function (Blueprint $table) {
            $table->id();
            $table->string('reference_id')->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('car_id')->constrained('cars')->cascadeOnDelete();
            $table->foreignId('from_city_id')->constrained('cities')->cascadeOnDelete();
            $table->foreignId('to_city_id')->constrained('cities')->cascadeOnDelete();
            $table->foreignId('driver_id')->nullable()->constrained('car_drivers')->cascadeOnDelete();
            $table->date('pickup_date');
            $table->date('return_date');
            $table->string('pickup_location');
            $table->string('return_location');
            $table->unsignedBigInteger('passengers_count');
            $table->decimal('price', 10, 2);
            $table->decimal('discount', 10, 2)->nullable();
            $table->decimal('vat', 10, 2);
            $table->decimal('total_price', 10, 2)->comment('total price after  vat');
            $table->integer('days_count');
            $table->tinyInteger('status')->default(0)->comment('0 pending, 1 confirmed, 2 completed, 3 cancelled');

            $table->timestamps();
        });
    }

   
    public function down()
    {
        Schema::dropIfExists('car_reservations');
    }
};
