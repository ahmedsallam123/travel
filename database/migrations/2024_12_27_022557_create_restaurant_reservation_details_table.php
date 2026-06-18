<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   
    public function up(): void
    {                 //تفاصيل حجوزات المطاعم
        Schema::create('restaurant_reservation_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('restaurant_menu_id')
                ->constrained()
                ->cascadeOnDelete()
                ->cascadeOnUpdate();


            $table->integer('count')->comment('count of meals');

            $table->foreignId('restaurant_reservation_id')
                ->constrained()
                ->cascadeOnDelete()
                ->cascadeOnUpdate();


            $table->timestamps();
        });
    }

    
    public function down(): void
    {
        Schema::dropIfExists('restaurant_reservation_details');;
    }
};
