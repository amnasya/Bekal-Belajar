<?php

namespace App\Services;

use App\Models\Child;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Days in a row with some learning: any quiz (retries included) or a module marked studied.
 * Derived on every call, like the badges, so it always matches the attempts and checklist.
 */
class ChildStreak
{
    public const WEEK_DAYS = 7;

    /**
     * @return object{current: int, longest: int, activeToday: bool, week: Collection<int, object{date: CarbonImmutable, active: bool, isToday: bool}>}
     */
    public static function for(Child $child): object
    {
        $days = static::activeDays($child);
        $today = CarbonImmutable::today();
        $activeToday = isset($days[$today->toDateString()]);

        // a streak that reached yesterday is still alive until today is over
        $current = 0;
        for ($day = $activeToday ? $today : $today->subDay(); isset($days[$day->toDateString()]); $day = $day->subDay()) {
            $current++;
        }

        $longest = 0;
        $run = 0;
        $previous = null;
        foreach (array_keys($days) as $date) {
            $day = CarbonImmutable::parse($date);
            $run = $previous && $previous->addDay()->isSameDay($day) ? $run + 1 : 1;
            $longest = max($longest, $run);
            $previous = $day;
        }

        $week = collect(range(self::WEEK_DAYS - 1, 0))->map(function (int $ago) use ($today, $days) {
            $date = $today->subDays($ago);

            return (object) ['date' => $date, 'active' => isset($days[$date->toDateString()]), 'isToday' => $ago === 0];
        });

        return (object) compact('current', 'longest', 'activeToday', 'week');
    }

    /**
     * Timestamps are stored in the app timezone, so their first ten characters are the local date.
     *
     * @return array<string, true> sorted Y-m-d => true
     */
    private static function activeDays(Child $child): array
    {
        $quizzes = DB::table('attempts')->where('child_id', $child->id)->pluck('created_at');
        $studied = DB::table('child_module')->where('child_id', $child->id)->pluck('created_at');

        return $quizzes->merge($studied)->filter()
            ->map(fn ($at) => substr((string) $at, 0, 10))
            ->unique()->sort()->mapWithKeys(fn ($date) => [$date => true])->all();
    }
}
