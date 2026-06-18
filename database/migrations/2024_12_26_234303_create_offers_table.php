<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {                //العروض
        Schema::create('offers', function (Blueprint $table) {
            $table->id();
            $table->string('image');
            $table->string('title');
            $table->longText('description');
            $table->date('from');
            $table->date('to');
            $table->foreignId('vendor_id')->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->integer('discount');
            $table->boolean('status')->default(1);
            $table->morphs('model');
            $table->foreignId('vendor_offer_package_id')->nullable()->constrained('vendor_offer_packages')->nullOnDelete()->cascadeOnUpdate();
            $table->timestamps();
        });
    }

    
    public function down(): void
    {
        Schema::dropIfExists('offers');;
    }
};
