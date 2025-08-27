<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Country extends Model
{
    protected $casts = [
        'lang_codes' => 'array',
    ];

    public function scopeCountriesDialCodes(Builder $builder): Builder
    {
        return $builder->whereIn('iso2', config('app.countries'));
    }

    public static function getCountriesDialCodes(): array
    {
        return static::countriesDialCodes()->select(['id', 'dial_code', 'iso2', 'name'])->get()->
        pluck('dial_code', 'id')->all();
    }

    // public function cities()
    // {
    //     return $this->hasMany(City::class, 'country_code', 'iso2');
    // }
}
