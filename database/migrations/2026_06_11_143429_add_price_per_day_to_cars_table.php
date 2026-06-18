<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up()
    {
        Schema::table('car_models', function (Blueprint $table) {
            $table->decimal('price_per_day', 10, 2)->comment('for_egyptians');
            $table->decimal('price_per_day_foreign', 10, 2)->comment('For foreigners');
        });
    }

    
    public function down()
    {
        Schema::dropIfExists('car_models');
    }
};
