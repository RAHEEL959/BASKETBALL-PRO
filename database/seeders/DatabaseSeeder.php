<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'nba@gmail.com'],
            ['name' => 'NBA Admin', 'password' => Hash::make('nba1138')]
        );
    }
}
