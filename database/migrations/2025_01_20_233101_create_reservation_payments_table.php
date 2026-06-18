<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   
    public function up()
    {                  //مدفوعات الحجوزات
        Schema::create('reservation_payments', function (Blueprint $table) {
            $table->id();
            $table->morphs('reservationable', 'reservationable_index');
            $table->string('reference_id')->unique();
            $table->enum('module',['residence','transportation','restaurant','entertainment','other','suitcase']);
            $table->string('transaction_id')->unique()->nullable();
            $table->boolean('payment_status')->comment('0 for failed 1 for success')->default(0);
            $table->longText('payment_response')->nullable();
            $table->string('total_price')->nullable();
            $table->timestamps();
        });
    }

    
    public function down()
    {
        Schema::dropIfExists('reservation_payments');
    }
};
