<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    
    public function up(): void
    {                 //الخدمات الفرعية
        Schema::create('sub_services', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('logo');
            $table->foreignId('service_id')->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->boolean('status')->default(1);
            $table->string('location');
            $table->string('whatsapp');
            $table->string('phone');
            $table->text('about')->nullable();
            
            $table->timestamps();
        });
    }

    
    public function down(): void
    {
        Schema::dropIfExists('sub_services');;
    }
};
