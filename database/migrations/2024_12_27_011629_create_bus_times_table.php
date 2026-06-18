<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   
    public function up(): void
    {                 //مواعيد الباصات
        Schema::create('bus_times', function (Blueprint $table) {
            $table->id();
            $table->time('from_time');
            $table->time('to_time');
            $table->string('from_day');
            $table->string('to_day');
            $table->string('price');
            $table->foreignId('bus_id')->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('from_company_situation_id')->constrained('company_situations')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('to_company_situation_id')->constrained('company_situations')->cascadeOnDelete()->cascadeOnUpdate();
            $table->timestamps();
        });
    }

    
    public function down(): void
    {
        Schema::dropIfExists('bus_times');;
    }
};
