<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    

    public function up(): void
    {
        // Modify ENUM column directly via raw SQL (Laravel Blueprint doesn't support modifying ENUMs cleanly)
        DB::statement("ALTER TABLE `device_tokens` MODIFY `device_type` ENUM('android', 'ios', 'web') NULL");
    }

   
    public function down(): void
    {
        DB::statement("ALTER TABLE `device_tokens` MODIFY `device_type` ENUM('android', 'ios') NULL");
    }
};
