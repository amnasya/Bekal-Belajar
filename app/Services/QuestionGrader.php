<?php

namespace App\Services;

use App\Models\Question;

class QuestionGrader
{
    public function grade(Question $question, mixed $response): bool
    {
        return match ($question->type) {
            'mcq' => $this->gradeChoice($question->answer, $response),
            'true_false' => $this->gradeBool($question->answer, $response),
            'short_answer' => $this->gradeShort((array) $question->answer, $response),
            'matching' => $this->gradeMatching((array) $question->answer, $response),
            default => false,
        };
    }

    public static function normalize(string $text): string
    {
        return mb_strtolower(preg_replace('/\s+/u', ' ', trim($text)));
    }

    private function gradeChoice(mixed $answer, mixed $response): bool
    {
        if (! is_int($response) && ! (is_string($response) && ctype_digit($response))) {
            return false;
        }

        return (int) $response === (int) $answer;
    }

    private function gradeBool(mixed $answer, mixed $response): bool
    {
        $value = filter_var($response, FILTER_VALIDATE_BOOL, FILTER_NULL_ON_FAILURE);

        return $value !== null && $value === (bool) $answer;
    }

    private function gradeShort(array $accepted, mixed $response): bool
    {
        if (! is_string($response) && ! is_numeric($response)) {
            return false;
        }

        $given = self::normalize((string) $response);
        if ($given === '') {
            return false;
        }

        foreach ($accepted as $option) {
            if (self::normalize((string) $option) === $given) {
                return true;
            }
        }

        return false;
    }

    private function gradeMatching(array $pairs, mixed $response): bool
    {
        if (! is_array($response) || count($response) !== count($pairs)) {
            return false;
        }

        foreach ($pairs as $pair) {
            if (! array_key_exists($pair['left'], $response) || $response[$pair['left']] !== $pair['right']) {
                return false;
            }
        }

        return true;
    }
}
