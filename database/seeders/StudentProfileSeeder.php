<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StudentProfileSeeder extends Seeder
{
    public function run(): void
    {
        $profiles = [
            [
                'email' => 'defiano@example.com',
                'university' => 'Telkom University',
                'student_id' => 'DEMO-001',
                'major' => 'Sistem Informasi',
                'bio' => 'Mahasiswa Sistem Informasi yang tertarik pada pengembangan aplikasi.',
            ],
            [
                'email' => 'andi@example.com',
                'university' => 'Institut Teknologi Bandung',
                'student_id' => 'DEMO-002',
                'major' => 'Teknik Informatika',
                'bio' => 'Tertarik pada backend development dan teknologi web.',
            ],
            [
                'email' => 'siti@example.com',
                'university' => 'Universitas Indonesia',
                'student_id' => 'DEMO-003',
                'major' => 'Sistem Informasi',
                'bio' => 'Tertarik pada UI/UX Design dan analisis data.',
            ],
            [
                'email' => 'budi@example.com',
                'university' => 'Universitas Gadjah Mada',
                'student_id' => 'DEMO-004',
                'major' => 'Ilmu Komputer',
                'bio' => 'Tertarik pada pemrograman dan pengembangan aplikasi.',
            ],
            [
                'email' => 'nadia@example.com',
                'university' => 'Institut Teknologi Sepuluh Nopember',
                'student_id' => 'DEMO-005',
                'major' => 'Desain Komunikasi Visual',
                'bio' => 'Tertarik pada desain grafis dan pengalaman pengguna.',
            ],
        ];

        foreach ($profiles as $profile) {
            $userId = DB::table('users')
                ->where('email', $profile['email'])
                ->value('id');

            $universityId = DB::table('universities')
                ->where('name', $profile['university'])
                ->value('id');

            if (!$userId || !$universityId) {
                throw new \RuntimeException(
                    'User atau universitas tidak ditemukan untuk ' . $profile['email']
                );
            }

            DB::table('student_profiles')->updateOrInsert(
                ['user_id' => $userId],
                [
                    'university_id' => $universityId,
                    'student_id' => $profile['student_id'],
                    'major' => $profile['major'],
                    'bio' => $profile['bio'],
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }
    }
}