<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AnswerLog extends Model
{
    protected $fillable = ['child_id', 'question_id', 'attempt_id', 'correct'];

    protected function casts(): array
    {
        return ['correct' => 'boolean'];
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }
}
