<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {                //حجوزات الغرف
        Schema::create('room_reservations', function (Blueprint $table) {
            $table->id();
            $table->string('from');
            $table->string('to');
            $table->foreignId('user_id')->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->tinyInteger('process')->default(0)->comment('0 for pending 1 for processed 2 for completed 3 for cancelled');
            $table->string('total_price');
            $table->string('total_price_after_vat')->comment('total price after  vat');
            $table->integer('total_nights');
            $table->string('discount')->nullable();
            $table->string('guest');
            $table->boolean('is_offered')->default(false);
            $table->unsignedBigInteger('offer_id')->nullable();
            $table->foreign('offer_id')->references('id')->on('offers')->cascadeOnDelete()->cascadeOnUpdate();
            $table->string('offer_percentage')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamps();
        });
    }

    
    public function down(): void
    {
        Schema::dropIfExists('room_reservations');;
    }
};
