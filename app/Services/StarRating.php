<?php

namespace App\Services;

class StarRating
{
    /** Spec: >=60% = 1, >=80% = 2, 100% = 3, else 0. */
    public static function stars(int $correct, int $total): int
    {
        if ($total <= 0) {
            return 0;
        }

        $ratio = $correct / $total;

        return match (true) {
            $correct >= $total => 3,
            $ratio >= 0.8 => 2,
            $ratio >= 0.6 => 1,
            default => 0,
        };
    }
}
