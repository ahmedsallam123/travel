<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   
    public function up(): void
    {
        Schema::create('ways', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('image');
            $table->string('module_id')->default('4');
            $table->boolean('status')->default(1);

            $table->timestamps();
        });
    }

    
    public function down(): void
    {
        Schema::dropIfExists('ways');;
    }
};
