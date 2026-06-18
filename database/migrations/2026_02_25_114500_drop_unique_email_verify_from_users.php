<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            // Fix duplicate entry '1' for key 'users_email_verify_unique'
            // This allows multiple users to have verified status
            if (Schema::hasColumn('users', 'email_verify')) {
                try {
                    $table->dropUnique(['email_verify']);
                } catch (\Exception $e) {
                    // Ignore if unique key does not exist
                }
            }
        });
    }

    
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->unique('email_verify');
        });
    }
};
