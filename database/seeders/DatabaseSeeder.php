<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Item;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
       // Create test user
        User::create([
            'name' => 'Ridho',
            'email' => 'innosenk@gmail.com',
            'password' => Hash::make('pass545454'),
            'role' => 'user'
        ]);

        // Create admin user
        User::create([
            'name' => 'Maftuh Ainur Ridho',
            'email' => 'maftuuh@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'admin'
        ]);
    }
}