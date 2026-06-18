<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {                //تخزين الشركات المقدمة للخدمات
        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('image');
            $table->string('vat')->default(0);
            $table->boolean('status')->default(1);
            $table->foreignId('module_id')->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('vendor_id')->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->string('location');

            $table->longText('rule');

            $table->timestamps();
        });
    }

    
    public function down(): void
    {
        Schema::dropIfExists('companies');;
    }
};
