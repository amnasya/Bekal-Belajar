<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Child extends Model
{
    use HasFactory;

    public const DEFAULT_WEEKLY_GOAL = 3;

    public const MAX_WEEKLY_GOAL = 20;

    protected $fillable = ['name', 'grade', 'weekly_goal'];

    /** Mirrors the column default so a freshly created model knows its goal before it is reloaded. */
    protected $attributes = ['weekly_goal' => self::DEFAULT_WEEKLY_GOAL];

    protected function casts(): array
    {
        return ['grade' => 'integer', 'weekly_goal' => 'integer'];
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

    public function classrooms(): BelongsToMany
    {
        return $this->belongsToMany(Classroom::class)->withTimestamps()->orderBy('name');
    }

    /** Assignments of every classroom this child belongs to, soonest due first. */
    public function assignments(): Builder
    {
        return Assignment::query()
            ->whereIn('classroom_id', $this->classrooms()->select('classrooms.id'))
            ->orderBy('due_on')
            ->orderBy('id');
    }

    /** Normal (not retry) quizzes since Monday 00:00 of the current week. */
    public function quizzesThisWeek(): int
    {
        return $this->attempts()
            ->where('is_retry', false)
            ->where('created_at', '>=', now()->startOfWeek(CarbonInterface::MONDAY))
            ->count();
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
