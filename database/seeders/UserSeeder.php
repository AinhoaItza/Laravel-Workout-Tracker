<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Usuario regular
        DB::table('users')->insert([
            'name' => 'Ana Garcia',
            'email' => 'ana@example.com',
            'password' => Hash::make('password'),
            'weight_kg' => 65.5,
            'height_cm' => 170,
        ]);

        // Usuario regular 2
        DB::table('users')->insert([
            'name' => 'Bob Smith',
            'email' => 'bob@example.com',
            'password' => Hash::make('password'),
            'weight_kg' => 80.0,
            'height_cm' => 180,
        ]);

        // Usuario admin (para después)
        DB::table('users')->insert([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('admin123'),
            'weight_kg' => null,
            'height_cm' => null,
        ]);
    }
}