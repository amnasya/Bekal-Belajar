<?php

use App\Services\StarRating;

test('stars follow the 60 80 100 percent thresholds', function (int $correct, int $total, int $stars) {
    expect(StarRating::stars($correct, $total))->toBe($stars);
})->with([
    [5, 10, 0],
    [6, 10, 1],
    [7, 10, 1],
    [8, 10, 2],
    [9, 10, 2],
    [10, 10, 3],
    [0, 0, 0],
    [3, 5, 1],
    [4, 5, 2],
    [2, 3, 1],
]);
