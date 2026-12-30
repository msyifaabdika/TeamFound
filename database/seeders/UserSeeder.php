<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Defiano Arya Putra',
                'email' => 'defiano@example.com',
            ],
            [
                'name' => 'Andi Pratama',
                'email' => 'andi@example.com',
            ],
            [
                'name' => 'Siti Rahma',
                'email' => 'siti@example.com',
            ],
            [
                'name' => 'Budi Santoso',
                'email' => 'budi@example.com',
            ],
            [
                'name' => 'Nadia Putri',
                'email' => 'nadia@example.com',
            ],
        ];

        foreach ($users as $user) {
            DB::table('users')->updateOrInsert(
                ['email' => $user['email']],
                [
                    'name' => $user['name'],
                    'password' => Hash::make('password123'),
                    'email_verified_at' => now(),
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }
    }
}