<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    

    public function up(): void
    {                  //حجوزات الباصات
        Schema::create('bus_reservations', function (Blueprint $table) {
            $table->id();
            $table->string('reference_id')->unique();
            $table->foreignId('departure_bus_time_id')->constrained('bus_times')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('return_bus_time_id')->nullable()->constrained('bus_times')->cascadeOnDelete()->cascadeOnUpdate()->nullable();
            $table->boolean('is_departure')->default(1)->comment('0 for departure 1 for return');
            $table->date('departure_date');
            $table->string('departure_guests');
            $table->string('return_guests')->nullable();
            $table->date('return_date')->nullable();
            $table->string('total_price_after_vat')->comment('total price after  vat');
            $table->string('total_price')->comment('total price after add discount if return');
            $table->string('discount')->nullable();
            $table->tinyInteger('process')->default(0)->comment('0 for pending 1 for processed 2 for completed 3 for cancelled');
            $table->foreignId('user_id')->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamps();
        });
    }

    
    
    public function down(): void
    {
        Schema::dropIfExists('bus_reservations');;
    }
};
