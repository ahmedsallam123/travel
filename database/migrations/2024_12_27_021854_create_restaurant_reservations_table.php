<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    
    public function up(): void
    {                 //حجوزات المطاعم
        Schema::create('restaurant_reservations', function (Blueprint $table) {
            $table->id();
            $table->string('user_name');
            $table->string('user_phone');
            $table->string('client_count');
            $table->date('date');
            $table->foreignId('restaurant_id')
                ->constrained()
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
            $table->string('total_price')->nullable()->comment('total price of the reservation');
            $table->string('discount')->nullable();
            $table->string('total_price_after_vat')->nullable()->comment('total price of the reservation after adding vat');
            $table->tinyInteger('process')->default(0)->comment('0 for pending 1 for processed 2 for completed 3 for cancelled');
            $table->timestamp('cancelled_at')->nullable();
            $table->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete()->cascadeOnUpdate();

            $table->timestamps();
        });
    }

    
    public function down(): void
    {
        Schema::dropIfExists('restaurant_reservations');;
    }
};
