<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  
    public function up(): void
    {                 //المطاعم
        Schema::create('restaurants', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('logo');
            $table->text('about');
            $table->string('location');
            $table->foreignId('restaurant_category_id')->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('vendor_id')->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->boolean('status')->default(1);
            $table->boolean('has_menu')->default(0);
            $table->string('vat')->default(0);
            $table->text('rule')->nullable();
            $table->string('client_count')->nullable();
            $table->timestamps();
        });
    }

    
    public function down(): void
    {
        Schema::dropIfExists('restaurants');;
    }
};
