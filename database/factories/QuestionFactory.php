<?php

namespace Database\Factories;

use App\Models\Module;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\Question>
 */
class QuestionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'module_id' => Module::factory(),
            'type' => 'mcq',
            'body' => 'Berapa '.($a = fake()->numberBetween(1, 20)).' + 2?',
            'options' => [(string) ($a + 1), (string) ($a + 2), (string) ($a + 3)],
            'answer' => 1,
            'explanation' => null,
            'difficulty' => 'easy',
        ];
    }

    public function trueFalse(bool $answer = true): static
    {
        return $this->state(['type' => 'true_false', 'body' => 'Bumi itu bulat.', 'options' => null, 'answer' => $answer]);
    }

    public function shortAnswer(array $accepted = ['jakarta']): static
    {
        return $this->state(['type' => 'short_answer', 'body' => 'Ibu kota Indonesia adalah ...', 'options' => null, 'answer' => $accepted]);
    }

    public function matching(): static
    {
        return $this->state(['type' => 'matching', 'body' => 'Cocokkan hewan dengan suaranya.', 'options' => null, 'answer' => [
            ['left' => 'Kucing', 'right' => 'Mengeong'],
            ['left' => 'Ayam', 'right' => 'Berkokok'],
        ]]);
    }
}
