<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visitors', function (Blueprint $table) {
            $table->ulid('id')->primary();

            $table->foreignUlid('user_id')->nullable();

            $table->string('name')->nullable();
            $table->string('email')->nullable();
            $table->unsignedBigInteger('mobile')->nullable();

            $table->string('utm_source')->nullable()->index();
            $table->string('utm_medium')->nullable()->index();
            $table->string('utm_campaign')->nullable();
            $table->string('utm_term')->nullable();
            $table->string('utm_content')->nullable();
            $table->string('promo')->index()->nullable();

            $table->string('city')->index()->nullable();
            $table->string('region')->nullable();
            $table->string('country_code')->nullable();
            $table->string('country')->nullable();
            $table->string('timezone')->nullable();
            $table->string('currency')->nullable();
            $table->string('lat')->nullable();
            $table->string('lon')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('events', function (Blueprint $table) {
            $table->ulid('id')->primary();

            $table->foreignUlid('user_id')->nullable();
            $table->foreignUlid('visitor_id')->constrained()->cascadeOnDelete();

            $table->string('type')->index()->index();
            $table->string('path')->index();
            $table->string('action')->nullable();

            $table->string('name')->nullable();
            $table->string('email')->nullable();
            $table->unsignedBigInteger('mobile')->nullable();

            $table->string('utm_source')->nullable()->index();
            $table->string('utm_medium')->nullable()->index();
            $table->string('utm_campaign')->nullable();
            $table->string('utm_term')->nullable();
            $table->string('utm_content')->nullable();
            $table->string('promo')->index()->nullable();

            $table->string('user_agent')->nullable();
            $table->string('ip')->nullable();
            $table->string('device')->nullable();
            $table->string('platform')->nullable();
            $table->string('browser')->nullable();
            $table->boolean('is_mobile')->index()->nullable();

            $table->string('city')->index()->nullable();
            $table->string('region')->nullable();
            $table->string('country_code')->nullable();
            $table->string('country')->nullable();
            $table->string('timezone')->nullable();
            $table->string('currency')->nullable();
            $table->string('lat')->nullable();
            $table->string('lon')->nullable();

            $table->json('metadata')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('promos', function (Blueprint $table) {
            $table->ulid('id')->primary();

            $table->foreignUlid('creator_id')->constrained('users');

            $table->string('name');
            $table->string('code')->index()->unique();

            $table->timestamps();
            $table->softDeletes();
        });

        Schema::table('leads', function (Blueprint $table) {
            $table->ulid('event_id')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visitors');
        Schema::dropIfExists('events');
        Schema::dropIfExists('promos');
    }
};
