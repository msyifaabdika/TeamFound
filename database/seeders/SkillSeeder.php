<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SkillSeeder extends Seeder
{
    public function run(): void
    {
        $skills = [
            [
                'name' => 'UI/UX Design',
                'description' => 'Merancang tampilan dan pengalaman pengguna aplikasi.',
            ],
            [
                'name' => 'Frontend Development',
                'description' => 'Mengembangkan tampilan antarmuka website atau aplikasi.',
            ],
            [
                'name' => 'Backend Development',
                'description' => 'Mengembangkan logika dan sistem sisi server.',
            ],
            [
                'name' => 'Laravel',
                'description' => 'Pengembangan aplikasi web menggunakan framework Laravel.',
            ],
            [
                'name' => 'Python',
                'description' => 'Pemrograman menggunakan bahasa Python.',
            ],
            [
                'name' => 'Java',
                'description' => 'Pemrograman menggunakan bahasa Java.',
            ],
            [
                'name' => 'JavaScript',
                'description' => 'Pemrograman interaktif untuk website dan aplikasi.',
            ],
            [
                'name' => 'Database Management',
                'description' => 'Perancangan dan pengelolaan basis data.',
            ],
            [
                'name' => 'Graphic Design',
                'description' => 'Pembuatan desain grafis dan konten visual.',
            ],
            [
                'name' => 'Project Management',
                'description' => 'Perencanaan dan pengelolaan proyek.',
            ],
            [
                'name' => 'Data Analysis',
                'description' => 'Pengolahan dan analisis data.',
            ],
            [
                'name' => 'Mobile Development',
                'description' => 'Pengembangan aplikasi perangkat mobile.',
            ],
        ];

        foreach ($skills as $skill) {
            DB::table('skills')->updateOrInsert(
                ['name' => $skill['name']],
                [
                    'description' => $skill['description'],
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }
    }
}