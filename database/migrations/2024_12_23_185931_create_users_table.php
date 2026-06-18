<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->uuid('auth_uuid')->unique();
            $table->string('name');
            $table->foreignId('phone_id')->nullable()->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('user_mail_id')->nullable()->constrained("user_mails")->cascadeOnDelete()->cascadeOnUpdate();
            $table->string('code')->unique();
            $table->string('email')->unique()->nullable();
            $table->string('image')->nullable();
            $table->string('google_id')->unique()->nullable();
            $table->string('email_verify')->unique()->nullable();
            $table->boolean('status')->default(1);
            $table->string('parent_code')->nullable();
            $table->string('password');
            $table->integer('points')->default(0);
            $table->timestamps();
        });
    }


    public function down(): void
    {
        Schema::dropIfExists('users');;
    }
};
