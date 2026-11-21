<?php

namespace Database\Factories;

use App\Models\Subject;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\Module>
 */
class ModuleFactory extends Factory
{
    public function definition(): array
    {
        return [
            'subject_id' => fn () => Subject::where('slug', 'matematika')->value('id')
                ?? Subject::create(['name' => 'Matematika', 'slug' => 'matematika', 'color' => '#1d6fd1', 'icon' => 'calc'])->id,
            'grade' => 3,
            'title' => fake()->sentence(3),
            'pdf_path' => 'modules/'.fake()->uuid().'.pdf',
            'position' => 1,
        ];
    }
}
