<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Answer formats by type:
 *  mcq          options: string[], answer: int (index into options)
 *  true_false   answer: bool
 *  short_answer answer: string[] (accepted answers)
 *  matching     answer: list<array{left: string, right: string}>
 */
class Question extends Model
{
    use HasFactory;

    public const TYPES = [
        'mcq' => 'Pilihan ganda',
        'true_false' => 'Benar/salah',
        'short_answer' => 'Isian singkat',
        'matching' => 'Mencocokkan',
    ];

    public const DIFFICULTIES = [
        'easy' => 'Mudah',
        'medium' => 'Sedang',
        'hard' => 'Sulit',
    ];

    protected $fillable = ['module_id', 'type', 'body', 'options', 'answer', 'explanation', 'difficulty'];

    protected function casts(): array
    {
        return ['options' => 'array', 'answer' => 'json'];
    }

    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class);
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->type] ?? $this->type;
    }

    public function difficultyLabel(): string
    {
        return self::DIFFICULTIES[$this->difficulty] ?? $this->difficulty;
    }

    /** The correct answer as readable text (answer keys, feedback). */
    public function answerText(): string
    {
        return match ($this->type) {
            'mcq' => chr(65 + (int) $this->answer).'. '.($this->options[(int) $this->answer] ?? ''),
            'true_false' => $this->answer ? 'Benar' : 'Salah',
            'short_answer' => implode(' / ', (array) $this->answer),
            'matching' => collect($this->answer)->map(fn ($p) => "{$p['left']} – {$p['right']}")->implode('; '),
            default => '',
        };
    }
}
