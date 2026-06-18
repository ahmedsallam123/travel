<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {              //جدول وسيط بين المرافق والأماكن
        Schema::create('model_facilities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('facility_id')->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->string('model_type');
            $table->string('model_id');
            $table->timestamps();
        });
    }

    
    public function down(): void
    {
        Schema::dropIfExists('model_facilities');;
    }
};
