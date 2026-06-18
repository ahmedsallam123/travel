<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
        Schema::create('bus_chairs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bus_id')->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->integer('number');
            $table->boolean('status')->default(1)->comment('1 for available 0 for not available');
            $table->timestamps();
        });
    }

    
    public function down(): void
    {
        Schema::dropIfExists('bus_chairs');;
    }
};
