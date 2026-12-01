<?php

namespace App\Services;

use App\Models\Attempt;
use App\Models\Child;
use App\Models\Module;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

/**
 * Badges are derived from a child's progress every time, never stored,
 * so they cannot drift from the attempts and checklist they describe.
 */
class ChildBadges
{
    public const DEFINITIONS = [
        'first_quiz' => ['name' => 'Kuis pertama', 'description' => 'Menyelesaikan kuis pertama.', 'mark' => '✎'],
        'three_stars' => ['name' => 'Bintang tiga', 'description' => 'Menjawab semua soal satu kuis dengan benar.', 'mark' => '★'],
        'ten_quizzes' => ['name' => 'Rajin berlatih', 'description' => 'Menyelesaikan 10 kuis.', 'mark' => '10'],
        'never_give_up' => ['name' => 'Pantang menyerah', 'description' => 'Mengulang soal yang pernah salah.', 'mark' => '↻'],
        'explorer' => ['name' => 'Penjelajah', 'description' => 'Mengerjakan kuis di 3 mata pelajaran.', 'mark' => '◎'],
        'subject_done' => ['name' => 'Tuntas satu mapel', 'description' => 'Mempelajari semua modul satu mata pelajaran.', 'mark' => '✓'],
        'goal_met' => ['name' => 'Target tercapai', 'description' => 'Memenuhi target kuis mingguan.', 'mark' => '◆'],
        'streak_week' => ['name' => 'Seminggu penuh', 'description' => 'Belajar 7 hari berturut-turut.', 'mark' => '7'],
    ];

    public const STREAK_WEEK_DAYS = 7;

    /** @return Collection<int, object{key: string, name: string, description: string, mark: string, earned: bool}> */
    public static function for(Child $child): Collection
    {
        $earned = array_flip(static::earnedKeys($child));

        return collect(self::DEFINITIONS)->map(fn ($def, $key) => (object) ($def + ['key' => $key, 'earned' => isset($earned[$key])]))->values();
    }

    /** @return list<string> */
    public static function earnedKeys(Child $child): array
    {
        $attempts = Attempt::where('child_id', $child->id)->with('module:id,subject_id')->get(['id', 'module_id', 'stars', 'is_retry', 'created_at']);
        $normal = $attempts->where('is_retry', false);

        $checks = [
            'first_quiz' => $normal->isNotEmpty(),
            'three_stars' => $normal->contains(fn (Attempt $a) => $a->stars === 3),
            'ten_quizzes' => $normal->count() >= 10,
            'never_give_up' => $attempts->contains('is_retry', true),
            'explorer' => $normal->map(fn (Attempt $a) => $a->module?->subject_id)->filter()->unique()->count() >= 3,
            'subject_done' => static::finishedASubject($child),
            'goal_met' => $normal->countBy(fn (Attempt $a) => $a->created_at->copy()->startOfWeek(CarbonInterface::MONDAY)->toDateString())
                ->contains(fn (int $n) => $n >= $child->weekly_goal),
            'streak_week' => ChildStreak::for($child)->longest >= self::STREAK_WEEK_DAYS,
        ];

        return array_keys(array_filter($checks));
    }

    private static function finishedASubject(Child $child): bool
    {
        $studied = $child->studiedModules()->pluck('modules.id')->flip();
        if ($studied->isEmpty()) {
            return false;
        }

        return Module::where('grade', $child->grade)->get(['id', 'subject_id'])->groupBy('subject_id')
            ->contains(fn ($modules) => $modules->every(fn (Module $m) => $studied->has($m->id)));
    }
}
