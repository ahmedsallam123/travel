<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up()
    {                 //حجوزات المؤسسات
        Schema::create('organization_reservations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('way_service_id')->constrained('way_services')->cascadeOnDelete();
            $table->date('date');
            $table->string('client_count');
            $table->string('user_name');
            $table->string('user_phone');
            $table->string('total_price')->nullable()->comment('total price of the reservation');
            $table->string('discount')->nullable();
            $table->string('total_price_after_vat')->nullable()->comment('total price of the reservation after adding vat');
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->tinyInteger('process')->default(0)->comment('0 for pending 1 for processed 2 for completed 3 for cancelled');
            $table->timestamp('cancelled_at')->nullable();

            $table->timestamps();
        });
    }

   
    public function down()
    {
        Schema::dropIfExists('organization_reservations');
    }
};
