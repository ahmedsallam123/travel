<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   
    public function up(): void
    {                 //الغرف
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('beds');
            $table->string('price');
            $table->boolean('status')->default(1);
            $table->foreignId('lodge_id')->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->tinyInteger('type')->comment('0 single 1 double 2 triple');
            $table->foreignId('recommend_id')->nullable()->constrained('rooms')->cascadeOnDelete()->cascadeOnUpdate();

            $table->timestamps();
        });
    }

    
    public function down(): void
    {
        Schema::dropIfExists('rooms');;
    }
};
