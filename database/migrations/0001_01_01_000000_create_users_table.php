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

    // Basic info
    $table->string('name');

    // Login credentials
    $table->string('email')->nullable()->unique();   // admin uses this
    $table->string('phone')->unique();              // teachers + parents use this
    $table->string('password');

    // Role system
    $table->enum('role', [
        'admin',
        'male_teacher',
        'female_teacher',
        'parent'
    ])->index();

    // OTP system for parents (first login only)
    $table->boolean('is_first_login')->default(true);
    $table->string('otp_code')->nullable();
    $table->timestamp('otp_expires_at')->nullable();

    // Verification (optional but useful)
    $table->timestamp('phone_verified_at')->nullable();

    $table->timestamps();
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
