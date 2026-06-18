<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'phone_id')) {
                try {
                    $table->dropForeign('users_phone_id_foreign');
                } catch (\Exception $e) {
                }
                $table->dropColumn('phone_id');
            }
        });

        Schema::dropIfExists('phones');
    }

    
    public function down()
    {
        Schema::create('phones', function (Blueprint $table) {
            $table->id();
            $table->string('phone')->unique();
            $table->timestamps();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->unsignedBigInteger('phone_id')->nullable()->after('id');
            $table->foreign('phone_id')->references('id')->on('phones')->onDelete('cascade');
        });
    }
};
