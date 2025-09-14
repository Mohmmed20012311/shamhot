<?php

namespace Database\Seeders;

use App\enums\RolesEnum;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::factory()->create([
            'name'=>'User',
            'email'=>'user@example.com',

        ])->assignRole(RolesEnum::User->value);

        

        User::factory()->create([
            'name'=>'Admin',
            'email'=>'Admin@example.com',

        ])->assignRole(RolesEnum::Admin->value);
    }
}
