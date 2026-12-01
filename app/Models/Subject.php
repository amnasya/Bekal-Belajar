<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Subject extends Model
{
    /** Grades the platform covers: all of SD, kelas 1-6. */
    public const GRADES = [1, 2, 3, 4, 5, 6];

    public const LAST_GRADE = 6;

    /** Icons the cover component can draw. */
    public const ICONS = ['book', 'calc', 'globe', 'leaf', 'star'];

    protected $fillable = ['name', 'slug', 'color', 'icon', 'min_grade', 'position'];

    protected function casts(): array
    {
        return ['min_grade' => 'integer', 'position' => 'integer'];
    }

    public function modules(): HasMany
    {
        return $this->hasMany(Module::class);
    }

    public function availableForGrade(int $grade): bool
    {
        return in_array($grade, self::GRADES, true) && $grade >= $this->min_grade;
    }

    public static function forGrade(int $grade)
    {
        return static::query()->where('min_grade', '<=', $grade)->orderBy('position')->orderBy('name')->get();
    }
}
