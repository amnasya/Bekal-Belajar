<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Classroom extends Model
{
    use HasFactory;

    /** No 0/O, 1/I/L: codes are read aloud and copied by hand. */
    public const CODE_ALPHABET = 'ABCDEFGHJKMNPQRSTUVWXYZ23456789';

    public const CODE_LENGTH = 6;

    protected $fillable = ['name', 'grade'];

    protected function casts(): array
    {
        return ['grade' => 'integer'];
    }

    protected static function booted(): void
    {
        static::creating(function (Classroom $room) {
            $room->code ??= static::freshCode();
        });
    }

    public static function freshCode(): string
    {
        do {
            $code = collect(range(1, self::CODE_LENGTH))
                ->map(fn () => self::CODE_ALPHABET[random_int(0, strlen(self::CODE_ALPHABET) - 1)])
                ->implode('');
        } while (static::where('code', $code)->exists());

        return $code;
    }

    public static function normalizeCode(?string $code): string
    {
        return Str::upper(preg_replace('/\s+/', '', (string) $code));
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function children(): BelongsToMany
    {
        return $this->belongsToMany(Child::class)->withTimestamps()->orderBy('name');
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(Assignment::class)->orderBy('due_on')->orderBy('id');
    }
}
