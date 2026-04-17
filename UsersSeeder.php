<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    use Illuminate\Support\Facades\Hash;

public function run(): void
{
    DB::table('users')->insert([
        'npm' => 12345678,
        'username' => 'admin',
        'first_name' => 'Admin',
        'last_name' => 'Perpus',
        'email' => 'admin@gmail.com',
        'password' => Hash::make('admin123'),
        'created_at' => now(),
        'updated_at' => now(),
    ]);
  }
}
