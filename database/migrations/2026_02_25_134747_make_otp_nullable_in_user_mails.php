<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {


    public function up(): void
    {    
        // Using raw SQL to avoid dependency on doctrine/dbal which can be missing or problematic with timestamp types
        DB::statement('ALTER TABLE user_mails MODIFY otp_expire_at TIMESTAMP NULL');
        DB::statement('ALTER TABLE user_mails MODIFY otp VARCHAR(255) NULL');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE user_mails MODIFY otp_expire_at TIMESTAMP NOT NULL');
        DB::statement('ALTER TABLE user_mails MODIFY otp VARCHAR(255) NOT NULL');
    }
};
