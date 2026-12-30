<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UniversitySeeder extends Seeder
{
    public function run(): void
    {
        $universities = [
            [
                'name' => 'Telkom University',
                'location' => 'Bandung, Jawa Barat',
            ],
            [
                'name' => 'Universitas Indonesia',
                'location' => 'Depok, Jawa Barat',
            ],
            [
                'name' => 'Institut Teknologi Bandung',
                'location' => 'Bandung, Jawa Barat',
            ],
            [
                'name' => 'Universitas Gadjah Mada',
                'location' => 'Yogyakarta',
            ],
            [
                'name' => 'Institut Teknologi Sepuluh Nopember',
                'location' => 'Surabaya, Jawa Timur',
            ],
        ];

        foreach ($universities as $university) {
            DB::table('universities')->updateOrInsert(
                ['name' => $university['name']],
                [
                    'location' => $university['location'],
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }
    }
}