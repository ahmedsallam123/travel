<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up()
    {                // التطبيقات الأخرى
        Schema::create('other_apps', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('android_url');
            $table->string('ios_url');
            $table->string('icon');
            $table->boolean('status')->default(1);
            $table->timestamps();
        });
    }

    
    public function down()
    {
        Schema::dropIfExists('other_apps');
    }
};
