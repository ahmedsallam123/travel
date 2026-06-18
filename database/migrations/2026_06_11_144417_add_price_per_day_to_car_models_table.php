<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up()
    {
        Schema::create('cars', function (Blueprint $table) {
            $table->decimal('price_per_day', 10, 2)->comment('for_egyptians');
            $table->decimal('price_per_day_foreign', 10, 2)->comment('For foreigners');
        });
    }

    
    public function down()
    {
        Schema::dropIfExists('cars');
    }
};
