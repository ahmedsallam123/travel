<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {               //المرافق والخدمات
        Schema::create('facilities', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('image');
            $table->boolean('status')->default(1);
            $table->boolean('type')->comment('0 for room 1 for lodge');
            $table->timestamps();
        });
    }

   
    public function down(): void
    {
        Schema::dropIfExists('facilities');;
    }
};
