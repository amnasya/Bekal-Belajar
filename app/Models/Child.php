<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Child extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'grade'];

    protected function casts(): array
    {
        return ['grade' => 'integer'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(Attempt::class);
    }

    public function answerLogs(): HasMany
    {
        return $this->hasMany(AnswerLog::class);
    }

    public function studiedModules(): BelongsToMany
    {
        return $this->belongsToMany(Module::class)->withTimestamps();
    }

    /** Questions whose most recent answer by this child was wrong. */
    public function wrongQuestions(?int $moduleId = null): Builder
    {
        $latest = AnswerLog::query()
            ->selectRaw('MAX(id)')
            ->where('child_id', $this->id)
            ->groupBy('question_id');

        return Question::query()
            ->whereIn('id', AnswerLog::query()
                ->select('question_id')
                ->whereIn('id', $latest)
                ->where('correct', false))
            ->when($moduleId, fn ($q) => $q->where('module_id', $moduleId))
            ->orderBy('id');
    }
}
