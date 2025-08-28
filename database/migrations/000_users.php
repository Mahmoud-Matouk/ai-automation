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
            $table->boolean(column: 'active')->default(value: true);
            $table->string(column: 'name');
            $table->string(column: 'gender')->nullable();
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

        Schema::create('jobs', function (Blueprint $table) {
            $table->id();
            $table->string('queue')->index();
            $table->longText('payload');
            $table->unsignedTinyInteger('attempts');
            $table->unsignedInteger('reserved_at')->nullable();
            $table->unsignedInteger('available_at');
            $table->unsignedInteger('created_at');
        });

        Schema::create('job_batches', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('name');
            $table->integer('total_jobs');
            $table->integer('pending_jobs');
            $table->integer('failed_jobs');
            $table->longText('failed_job_ids');
            $table->mediumText('options')->nullable();
            $table->integer('cancelled_at')->nullable();
            $table->integer('created_at');
            $table->integer('finished_at')->nullable();
        });

        Schema::create('failed_jobs', function (Blueprint $table) {
            $table->id();
            $table->string('uuid')->unique();
            $table->text('connection');
            $table->text('queue');
            $table->longText('payload');
            $table->longText('exception');
            $table->timestamp('failed_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists(table: 'users');
        Schema::dropIfExists(table: 'password_reset_tokens');
        Schema::dropIfExists(table: 'sessions');
        Schema::dropIfExists(table: 'jobs');
        Schema::dropIfExists(table: 'job_batches');
        Schema::dropIfExists(table: 'failed_jobs');
    }
};
