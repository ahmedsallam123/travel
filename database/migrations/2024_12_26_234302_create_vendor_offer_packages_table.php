<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up()
    {                //إدارة اشتراكات البائعين
        Schema::create('vendor_offer_packages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('package_id')->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('vendor_id')->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->tinyInteger('status')->default(0)->comment(' 0=pendding, 1=accepted, 2=rejected, 3=expired, 4=cancelled');
            $table->integer('price');
            $table->integer('used')->default(0)->comment('number of used offers that user has been added');
            $table->date('from');
            $table->date('to');
            $table->timestamps();
        });
    }

    
    public function down()
    {
        Schema::dropIfExists('vendor_offer_packages');
    }
};
