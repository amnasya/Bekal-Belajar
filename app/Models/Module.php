<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Module extends Model
{
    use HasFactory;

    protected $fillable = ['subject_id', 'grade', 'title', 'pdf_path', 'position'];

    protected function casts(): array
    {
        return ['grade' => 'integer', 'position' => 'integer'];
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    public function questions(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Question::class);
    }

    public function scopeForGrade(Builder $query, int $grade, Subject $subject): Builder
    {
        return $query->where('grade', $grade)->where('subject_id', $subject->id)->orderBy('position')->orderBy('id');
    }

    public function downloadName(): string
    {
        return str($this->title)->slug()->append('.pdf')->toString();
    }
}
