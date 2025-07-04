<?php

namespace Database\Factories;

use App\Models\Country;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

class LeadFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->name;
        return [
            'name' => $name,
            'country_id' => fake()->randomElement(array_keys(Country::getCountriesDialCodes())),
            'mobile' => '010' . fake()->numberBetween(10000000, 99999999),
            'email' => Str::slug($name) . '@gmail.com',
            'message' => fake()->text(300),
        ];
    }
}
