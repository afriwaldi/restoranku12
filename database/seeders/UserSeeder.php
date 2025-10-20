<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create 10 users
        // User::factory(10)->create();
        User::create([
            'username' => 'admin',
            'password' => Hash::make('password'),
            'fullname' => 'Admin',
            'email' => 'admin@mail.com',
            'phone' => '0822958888888',
            'role_id' => 1,
        ]);
    }
}
