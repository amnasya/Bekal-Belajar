<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Attempt extends Model
{
    protected $fillable = ['child_id', 'module_id', 'correct', 'total', 'stars', 'is_retry'];

    protected function casts(): array
    {
        return ['correct' => 'integer', 'total' => 'integer', 'stars' => 'integer', 'is_retry' => 'boolean'];
    }

    public function child(): BelongsTo
    {
        return $this->belongsTo(Child::class);
    }

    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class);
    }

    public function logs(): HasMany
    {
        return $this->hasMany(AnswerLog::class);
    }

    public function percent(): int
    {
        return $this->total > 0 ? (int) round($this->correct / $this->total * 100) : 0;
    }
}
