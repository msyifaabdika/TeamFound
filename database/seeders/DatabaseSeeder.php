<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UniversitySeeder::class,
            SkillSeeder::class,
            UserSeeder::class,
            StudentProfileSeeder::class,
        ]);
    }
}