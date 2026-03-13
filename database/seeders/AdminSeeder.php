<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'prenom' => '',
            'nom' => 'Princess Kiroga',
            'email' => 'princessekiroga@gmail.com',
            'phone' => '+237 659 508 230',
            'password' => Hash::make('ADMIN2025'),
            'role' => 'admin',
            'is_blocked' => false,
        ]);
    }
}
