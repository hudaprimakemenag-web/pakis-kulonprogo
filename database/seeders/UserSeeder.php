<?php

namespace Database\Seeders;

use App\Models\User;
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
        User::create([
            'name' => 'admin',
            'nip' => 'admin',
            'password' => Hash::make('password123'), // aman, di-hash
            'status' => true
        ]);

        User::create([
            'name' => 'Huda Prima Hartyanto',
            'nip' => '199205312025051002',
            'password' => Hash::make('password123'), // aman, di-hash
            'status' => true
        ]);
    }
}
