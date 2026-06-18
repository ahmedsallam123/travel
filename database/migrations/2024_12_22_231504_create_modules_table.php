<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
        Schema::create('modules', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('image');
            $table->tinyInteger('type')->comment('0 for residence 1 for transportation  2  for restaurant  3 entertainment 4 car_reservation 5 other ');

            $table->timestamps();
        });
    }

   
    public function down(): void
    {
        Schema::dropIfExists('modules');
    }
};
