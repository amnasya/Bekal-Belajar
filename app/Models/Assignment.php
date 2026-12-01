<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Collection;

class Assignment extends Model
{
    use HasFactory;

    public const DONE = 'done';

    public const DONE_LATE = 'late';

    public const PENDING = 'pending';

    public const OVERDUE = 'overdue';

    public const STATUS_LABELS = [
        self::DONE => 'Selesai',
        self::DONE_LATE => 'Selesai terlambat',
        self::PENDING => 'Belum',
        self::OVERDUE => 'Lewat tenggat',
    ];

    protected $fillable = ['module_id', 'due_on', 'note'];

    protected function casts(): array
    {
        return ['due_on' => 'date'];
    }

    public function classroom(): BelongsTo
    {
        return $this->belongsTo(Classroom::class);
    }

    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class);
    }

    /**
     * Status per child: done when the child took a normal (not retry) quiz of the module
     * after the assignment was given; late when the first such quiz came after the due day.
     *
     * @param  iterable<int>  $childIds
     * @return Collection<int, object{status: string, percent: ?int, stars: ?int}> keyed by child id
     */
    public function resultsFor(iterable $childIds): Collection
    {
        $childIds = collect($childIds)->values();
        $attempts = Attempt::where('module_id', $this->module_id)
            ->where('is_retry', false)
            ->whereIn('child_id', $childIds)
            ->where('created_at', '>=', $this->created_at)
            ->orderBy('created_at')
            ->get()
            ->groupBy('child_id');
        $deadline = $this->due_on->copy()->endOfDay();

        return $childIds->mapWithKeys(function ($id) use ($attempts, $deadline) {
            $mine = $attempts->get($id);

            if (! $mine) {
                return [$id => (object) [
                    'status' => now()->greaterThan($deadline) ? self::OVERDUE : self::PENDING,
                    'percent' => null,
                    'stars' => null,
                ]];
            }

            return [$id => (object) [
                'status' => $mine->first()->created_at->greaterThan($deadline) ? self::DONE_LATE : self::DONE,
                'percent' => $mine->max(fn (Attempt $a) => $a->percent()),
                'stars' => (int) $mine->max('stars'),
            ]];
        });
    }

    public static function isDone(string $status): bool
    {
        return in_array($status, [self::DONE, self::DONE_LATE], true);
    }
}
