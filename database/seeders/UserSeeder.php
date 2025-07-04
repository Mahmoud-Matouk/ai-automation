<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use App\Models\Country;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $super = 'matouk';
        $admin = 'admin';
        $user = 'user';

        User::create([
            'name' => ucfirst($super),
            'email' => "$super@$admin.com",
            'password' => Hash::make('Password123'),
            'country_id' => Country::where('iso2', 'EG')->first()->id,
            'mobile' => '01146263393',
            'username' => Str::slug($super),
            'avatar' => "app/fallback/super_admin.png",
            'active' => true,
            'gender' => 1,
            'order' => 1,
            'created_at' => now(),
            'updated_at' => now(),
            'deleted_at' => null,
        ])->assignRole(UserRole::SuperAdmin->value);

        User::create([
            'name' => ucfirst($admin),
            'email' => "$admin@$admin.com",
            'password' => Hash::make('Password123'),
            'country_id' => Country::where('iso2', 'EG')->first()->id,
            'mobile' => '01012345678',
            'username' => Str::slug($admin),
            'avatar' => "app/fallback/$admin.png",
            'active' => true,
            'gender' => 1,
            'order' => 2,
            'created_at' => now(),
            'updated_at' => now(),
            'deleted_at' => null,
        ])->assignRole(UserRole::Admin->value);

        User::create([
            'name' => ucfirst($user),
            'email' => "$user@$user.com",
            'password' => Hash::make('Password123'),
            'country_id' => Country::where('iso2', 'EG')->first()->id,
            'mobile' => '01212345678',
            'username' => Str::slug($user),
            'avatar' => "app/fallback/$user.png",
            'active' => true,
            'gender' => 1,
            'order' => 3,
            'created_at' => now(),
            'updated_at' => now(),
            'deleted_at' => null,
        ])->assignRole(UserRole::User->value);
    }
}
