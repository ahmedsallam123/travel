<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   
    public function up()
    {                  //باقات سياحية          
        Schema::create('suitcases', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->longText('description');
            $table->string('price');
            $table->string('image');
            $table->float('discount')->default(0);
            $table->integer('night_count');
            $table->longText('rule')->nullable();
            $table->tinyInteger('status')->default(0)->comment('0: pending, 1: approved, 2: rejected');
            $table->foreignId('vendor_id')->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->timestamps();
        });
    }

   
    public function down()
    {
        Schema::dropIfExists('suitcases');
    }
};
