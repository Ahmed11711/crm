<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();

            // Personal Info
            $table->string('name');
            $table->string('email')->unique();
            $table->string('phone')->unique()->nullable();
            $table->string('password')->nullable(); // nullable عشان يدعم Social Login
            $table->string('avatar')->nullable();

            // Role & Status (مطابق للـ enums في التوثيق)
            $table->enum('role', ['ADMIN', 'SALES'])->default('SALES');
            $table->enum('status', ['ACTIVE', 'INACTIVE'])->default('ACTIVE');

            // Social Login (مستخدمة في AuthService::handleSocialLogin)
            $table->string('social_id')->nullable();
            $table->string('social_type')->nullable();
            $table->index(['social_id', 'social_type']);

            // Auth
            $table->timestamp('email_verified_at')->nullable();
            $table->rememberToken();

            $table->timestamp('last_seen_at')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
