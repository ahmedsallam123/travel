<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
   
    public function up()
    {
        Schema::create('media', function (Blueprint $table) {
            $table->id();
            $table->string('image');
            $table->string('modelable_type');
            $table->unsignedBigInteger('modelable_id');
            $table->index(['modelable_type', 'modelable_id']);
            $table->timestamps();
        });
    }

   
    public function down()
    {
        Schema::dropIfExists('media');;
    }
};
