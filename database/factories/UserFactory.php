<?php

namespace Database\Factories;

use App\Enums\Gender;
use App\Models\Country;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Eloquent\Factories\Factory;

class UserFactory extends Factory
{
    // protected static ?string $password;
    public function definition(): array
    {
        $name = fake()->name();
        return [
            'name' => $name,
            'country_id' => fake()->randomElement(array_keys(Country::getCountriesDialCodes())),
            'mobile' => '010' . fake()->numberBetween(10000000, 99999999),
            'email' => Str::slug($name) . '@gmail.com',
            'password' => fake()->numberBetween(1000000, 9999999) . chr(rand(65, 90)) . chr(rand(97, 122)),
            'gender' => fake()->randomElement(Gender::class),
        ];
    }

    public function unverified(): static
    {
        return $this->state(fn(array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
