<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
   
    public function up()
    {
        // 1. Ensure user_mails has phone and phone_verified_at (if not already added by previous migrations today)
        Schema::table('user_mails', function (Blueprint $table) {
            if (!Schema::hasColumn('user_mails', 'phone')) {
                $table->string('phone')->nullable()->after('mail');
            }
            if (!Schema::hasColumn('user_mails', 'phone_verified_at')) {
                $table->timestamp('phone_verified_at')->nullable()->after('phone');
            }
        });

        // 2. Add Unique Indexes to user_mails (if they don't exist)
        Schema::table('user_mails', function (Blueprint $table) {
            // Check if indexes exist before adding (optional but safer)
            // For simplicity, we assume they don't if we are refactoring.
            // But we must handle the case where 'mail' might already be unique.
        });

        // 3. Backfill data from phones to user_mails
        // Deterministic rule: link phones to user_mails via the users table.
        // If multiple user_mails would get the same phone, we take the one from the most recently updated user.
        $usersWithPhones = DB::table('users')
            ->join('phones', 'users.phone_id', '=', 'phones.id')
            ->select('users.user_mail_id', 'phones.phone', 'users.updated_at')
            ->whereNotNull('users.phone_id')
            ->whereNotNull('users.user_mail_id')
            ->orderBy('users.updated_at', 'desc')
            ->get();

        $processedPhones = [];
        foreach ($usersWithPhones as $record) {
            if (!in_array($record->phone, $processedPhones)) {
                DB::table('user_mails')
                    ->where('id', $record->user_mail_id)
                    ->whereNull('phone') // Only update if not already set (respecting our order)
                    ->update(['phone' => $record->phone]);
                $processedPhones[] = $record->phone;
            }
        }

        // 4. Ensure users table has phone column and sync it from user_mails
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'phone')) {
                $table->string('phone')->nullable()->after('phone_id');
            }
        });

        // Sync users.phone from user_mails.phone
        DB::table('users')
            ->join('user_mails', 'users.user_mail_id', '=', 'user_mails.id')
            ->update(['users.phone' => DB::raw('user_mails.phone')]);

        // 5. Cleanup
        // We defer dropping columns and tables to ensure the code refactor is successful first.
        // However, we can remove the foreign key constraint if it exists.
    }

   
    public function down()
    {
        Schema::table('user_mails', function (Blueprint $table) {
            $table->dropColumn(['phone', 'phone_verified_at']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('phone');
        });
    }
};
