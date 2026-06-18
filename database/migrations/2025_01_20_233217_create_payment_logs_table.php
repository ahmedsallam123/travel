<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   
    public function up()
    {                 //سجلات المدفوعات
        Schema::create('payment_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payment_reservation_id')->nullable()->constrained('reservation_payments')->cascadeOnDelete();
            $table->longText('log')->nullable();
            $table->boolean('status')->comment('0 for failed 1 for success')->default(0);
            $table->timestamps();
        });
    }

    
    public function down()
    {
        Schema::dropIfExists('payment_logs');
    }
};
