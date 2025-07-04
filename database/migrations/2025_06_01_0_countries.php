<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /*[
        'id'          => 63,
        'name'        => 'Egypt',
        'iso2'        => 'EG',
        'iso3'        => 'EGY',
        'tld'         => 'eg',
        'fips'        => 'EG',
        'iso'         => '818',
        'geo_name_id' => '357994',
        'e164'        => '20',
        'dial_code'   => '20',
        'continent'   => 'Africa',
        'capital'     => 'Cairo',
        'timezone'    => 'Africa/Cairo',
        'currency'    => 'Pound',
        'lang_codes'  => [
            'ar-EG',
            'en',
            'fr',
        ],
        'languages'   => 'Arabic (official), English and French widely understood by educated classes',
    ],*/
    public function up(): void
    {
        Schema::create(table: 'countries', callback: function (Blueprint $table) {
            $table->id(column: 'id');
            $table->string(column: 'name');
            $table->string(column: 'iso2');
            $table->string(column: 'iso3');
            $table->string(column: 'tld')->nullable();
            $table->string(column: 'fips')->nullable();
            $table->string(column: 'iso')->nullable();
            $table->string(column: 'geo_name_id')->nullable();
            $table->string(column: 'e164')->nullable();
            $table->string(column: 'dial_code');
            $table->string(column: 'continent')->nullable();
            $table->string(column: 'capital')->nullable();
            $table->string(column: 'timezone')->nullable();
            $table->string(column: 'currency')->nullable();
            $table->json(column: 'lang_codes')->nullable();
            $table->text(column: 'languages')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('countries');
    }
};
