<?php

namespace Database\Factories;

use App\Models\Classroom;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Classroom>
 */
class ClassroomFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->state(['role' => 'teacher']),
            'name' => 'Kelas '.fake()->numberBetween(1, 4).fake()->randomElement(['A', 'B', 'C']),
            'grade' => 3,
        ];
    }
}
