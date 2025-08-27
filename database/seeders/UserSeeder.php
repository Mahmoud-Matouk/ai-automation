<?php

namespace Database\Seeders;

use App\Models\User;
use App\Enums\Gender;
use App\Enums\UserRole;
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
        $agent = 'agent';
        $author = 'author';

        User::create([
            'name' => ucfirst($super),
            'email' => "$super@$admin.com",
            'password' => Hash::make('Password123'),
            'country_id' => Country::where('iso2', 'EG')->first()->id,
            'mobile' => '01146263393',
            'username' => Str::slug($super),
            'avatar' => 'app/avatar/super-admin.png',
            'active' => true,
            'gender' => Gender::Male->value,
            'created_at' => now(),
            'updated_at' => now(),
            'deleted_at' => null,
        ])->assignRole(UserRole::SuperAdmin->value);

        User::create([
            'name' => ucfirst($admin),
            'email' => "$admin@$admin.com",
            'password' => Hash::make('Password123'),
            'country_id' => Country::where('iso2', 'EG')->first()->id,
            'mobile' => '01046263393',
            'username' => Str::slug($admin),
            'avatar' => "app/avatar/$admin.png",
            'active' => true,
            'gender' => Gender::Male->value,
            'created_at' => now(),
            'updated_at' => now(),
            'deleted_at' => null,
        ])->assignRole(UserRole::Admin->value);

        User::create([
            'name' => ucfirst($agent),
            'email' => "$agent@$agent.com",
            'password' => Hash::make('Password123'),
            'country_id' => Country::where('iso2', 'EG')->first()->id,
            'mobile' => '01212345678',
            'username' => Str::slug($agent),
            'avatar' => "app/avatar/$agent.png",
            'active' => true,
            'gender' => Gender::Male->value,
            'created_at' => now(),
            'updated_at' => now(),
            'deleted_at' => null,
        ])->assignRole(UserRole::Agent->value);

        User::create([
            'name' => ucfirst($user),
            'email' => "$user@$user.com",
            'password' => Hash::make('Password123'),
            'country_id' => Country::where('iso2', 'EG')->first()->id,
            'mobile' => '01512345678',
            'username' => Str::slug($user),
            'avatar' => "app/avatar/$user.png",
            'active' => true,
            'gender' => Gender::Male->value,
            'created_at' => now(),
            'updated_at' => now(),
            'deleted_at' => null,
        ])->assignRole([UserRole::SuperAdmin->value, UserRole::User->value]);
    }
}
