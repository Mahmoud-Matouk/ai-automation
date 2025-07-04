<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create(table: 'users', callback: function (Blueprint $table) {
            $table->ulid(column: 'id')->primary();
            $table->unsignedBigInteger(column: 'order')->index()->nullable();
            $table->boolean(column: 'active')->default(value: true);
            $table->string(column: 'name');
            $table->unsignedTinyInteger(column: 'gender')->nullable();
            $table->string(column: 'email')->nullable()->unique();
            $table->foreignId(column: 'country_id')->nullable()->constrained(table: 'countries')->nullOnDelete();
            $table->unsignedBigInteger(column: 'mobile')->unique();

            $table->string(column: 'username')->nullable()->unique();
            $table->string(column: 'password')->nullable();
            $table->string(column: 'avatar')->nullable();

            $table->timestamp(column: 'email_verified_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->rememberToken();
        });

        Schema::create(table: 'password_reset_tokens', callback: function (Blueprint $table) {
            $table->string(column: 'email')->primary();
            $table->string(column: 'token');
            $table->timestamp(column: 'created_at')->nullable();
        });

        Schema::create(table: 'sessions', callback: function (Blueprint $table) {
            $table->string(column: 'id')->primary();
            $table->foreignId(column: 'user_id')->nullable()->index();
            $table->string(column: 'ip_address', length: 45)->nullable();
            $table->text(column: 'user_agent')->nullable();
            $table->longText(column: 'payload');
            $table->integer(column: 'last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists(table: 'users');
        Schema::dropIfExists(table: 'password_reset_tokens');
        Schema::dropIfExists(table: 'sessions');
    }
};
