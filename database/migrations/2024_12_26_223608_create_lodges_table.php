<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    

    public function up(): void
    {           // أماكن الإقامة
        Schema::create('lodges', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->longText('about');
            $table->tinyInteger('stars')->comment('from 1 to 5')->default('1');
            $table->string('location');
            $table->boolean('status')->default(0);
            $table->foreignId('place_id')->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->string('vat')->default(0);
            $table->foreignId('city_id')->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('vendor_id')->constrained()->cascadeOnDelete()->cascadeOnUpdate();

            $table->timestamps();
        });
    }

    
    public function down(): void
    {
        Schema::dropIfExists('lodges');;
    }
};
