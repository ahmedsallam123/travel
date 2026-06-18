<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {                //قوانين وسياسات مكان الإقامة
        Schema::create('lodge_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lodge_id')->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->time('check_in_from')->nullable();
            $table->time('check_in_to')->nullable();
            $table->time('check_out_from')->nullable();
            $table->time('check_out_to')->nullable();
            $table->longText('rule')->nullable();
            $table->timestamps();
        });
    }

    
    public function down(): void
    {
        Schema::dropIfExists('lodge_rules');;
    }
};
