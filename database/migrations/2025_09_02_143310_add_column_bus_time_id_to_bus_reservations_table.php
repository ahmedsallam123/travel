<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up()
    {                
        Schema::table('bus_reservations', function (Blueprint $table) {
            
            $table->unsignedBigInteger("bus_time_id")->nullable()->default(null)->after("is_departure");

            $table->foreign("bus_time_id")
                ->references("id")
                ->on("bus_times")
                ->onDelete("cascade")
                ->onUpdate("cascade");


        });
    }

    public function down()
    {
        Schema::table('bus_reservations', function (Blueprint $table) {
            $table->dropForeign(['bus_time_id']);
            $table->dropColumn('bus_time_id');
        });
    }
};
