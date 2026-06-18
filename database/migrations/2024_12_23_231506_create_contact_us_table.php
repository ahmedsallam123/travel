<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contact_us', function (Blueprint $table) {
            $table->id();
            $table->string('subject');
            $table->foreignId('module_id')->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->text('message');
            $table->enum('type',
                [
                    "0" // pending
                    , "1" // accepted
                    , "2" // refused
                ])->default(0);
            
            $table->timestamps();
        });
    }

   
    public function down(): void
    {
        Schema::dropIfExists('contact_us');;
    }
};
