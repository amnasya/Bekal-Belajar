<?php

namespace Database\Seeders;

use App\Models\Subject;
use Illuminate\Database\Seeder;

class SubjectSeeder extends Seeder
{
    public function run(): void
    {
        $subjects = [
            ['name' => 'Bahasa Indonesia', 'slug' => 'bahasa-indonesia', 'color' => '#d4522a', 'icon' => 'book', 'min_grade' => 1],
            ['name' => 'Matematika', 'slug' => 'matematika', 'color' => '#1d6fd1', 'icon' => 'calc', 'min_grade' => 1],
            ['name' => 'Bahasa Inggris', 'slug' => 'bahasa-inggris', 'color' => '#be185d', 'icon' => 'globe', 'min_grade' => 1],
            ['name' => 'IPAS', 'slug' => 'ipas', 'color' => '#2f855a', 'icon' => 'leaf', 'min_grade' => 3],
            ['name' => 'Pendidikan Pancasila', 'slug' => 'pendidikan-pancasila', 'color' => '#b7791f', 'icon' => 'star', 'min_grade' => 1],
        ];

        foreach ($subjects as $position => $subject) {
            Subject::updateOrCreate(['slug' => $subject['slug']], $subject + ['position' => $position + 1]);
        }
    }
}
