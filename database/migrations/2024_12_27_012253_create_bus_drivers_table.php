<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   
    public function up(): void
    {
        Schema::create('bus_drivers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bus_id')->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->string('driver_name');
            $table->string('driver_phone')->unique()->nullable();
            $table->string('national_id')->unique()->nullable();
            $table->boolean('status')->default(1);
            $table->timestamps();
        });
    }

    
    public function down(): void
    {
        Schema::dropIfExists('bus_drivers');;
    }
};
