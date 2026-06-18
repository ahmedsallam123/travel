<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
        Schema::create('rates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('module_id')->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->string('model_type');
            $table->integer('model_id');
            $table->string('comment')->nullable();
            $table->string('average')->nullable();
            $table->string('ratable_type')->nullable();
            $table->unsignedBigInteger('ratable_id')->nullable();
            $table->index(['ratable_type', 'ratable_id']);

            $table->timestamps();
        });
    }


    
    public function down(): void
    {
        Schema::dropIfExists('rates');;
    }
};
