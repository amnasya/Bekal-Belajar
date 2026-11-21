<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Worksheet extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'show_key'];

    protected function casts(): array
    {
        return ['show_key' => 'boolean'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function questions(): BelongsToMany
    {
        return $this->belongsToMany(Question::class, 'worksheet_question')->withPivot('position')->orderByPivot('position');
    }

    /** Replace the question list; array order becomes the printed order. */
    public function syncQuestions(array $ids): void
    {
        $this->questions()->sync(collect($ids)->values()->mapWithKeys(fn ($id, $i) => [$id => ['position' => $i + 1]])->all());
    }
}
