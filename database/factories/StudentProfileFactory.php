<?php

namespace Database\Factories;

use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\DB;

/**
 * @extends Factory<StudentProfile>
 */
class StudentProfileFactory extends Factory
{
    public function definition(): array
    {
        $universityId = DB::table('universities')->inRandomOrder()->value('id');

        return [
            'user_id' => User::factory(),
            'university_id' => $universityId,
            'student_id' => fake()->unique()->numerify('STU-#####'),
            'major' => fake()->randomElement([
                'Sistem Informasi',
                'Teknik Informatika',
                'Manajemen',
                'Desain Komunikasi Visual',
                'Ilmu Komputer',
            ]),
            'bio' => fake()->paragraph(),
            'photo' => null,
        ];
    }
}
