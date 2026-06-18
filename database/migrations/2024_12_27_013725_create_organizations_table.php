<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   
    public function up(): void
    {                 //الجهات أو المؤسسات التي تقدم أنشطة أو خدمات معينة
        Schema::create('organizations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('location');
            $table->string('phone')->unique();
            $table->string('whatsapp')->unique();
            $table->longText('about');
            $table->string('logo');
            $table->string('vat')->nullable();
            $table->string('rule');
            $table->foreignId('vendor_id')->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('way_id')->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->boolean('status')->default(1);

            $table->timestamps();
        });
    }

    
    public function down(): void
    {
        Schema::dropIfExists('organizations');
    }
};
