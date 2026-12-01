<?php

namespace App\Services;

use App\Models\AnswerLog;
use App\Models\Classroom;
use App\Models\Question;
use Illuminate\Support\Collection;

/** What a teacher learns from the quiz answers of the children in one classroom. */
class ClassroomInsights
{
    public const HARD_QUESTION_LIMIT = 5;

    private const WRONG = 'SUM(CASE WHEN answer_logs.correct = 0 THEN 1 ELSE 0 END)';

    /**
     * Questions of the classroom's grade that members answered wrong most often in normal quizzes
     * (retries only replay wrong questions, so they would skew the rate).
     *
     * @return Collection<int, object{question: Question, wrong: int, answers: int, childrenWrong: int, percent: int}>
     */
    public static function hardQuestions(Classroom $classroom): Collection
    {
        $memberIds = $classroom->children()->pluck('children.id');
        if ($memberIds->isEmpty()) {
            return collect();
        }

        $stats = AnswerLog::query()
            ->join('attempts', 'attempts.id', '=', 'answer_logs.attempt_id')
            ->join('questions', 'questions.id', '=', 'answer_logs.question_id')
            ->join('modules', 'modules.id', '=', 'questions.module_id')
            ->whereIn('answer_logs.child_id', $memberIds)
            ->where('attempts.is_retry', false)
            ->where('modules.grade', $classroom->grade)
            ->groupBy('answer_logs.question_id')
            ->havingRaw(self::WRONG.' > 0')
            ->selectRaw('answer_logs.question_id, COUNT(*) AS answers, '.self::WRONG.' AS wrong, '
                .'COUNT(DISTINCT CASE WHEN answer_logs.correct = 0 THEN answer_logs.child_id END) AS children_wrong')
            ->toBase()->get()
            ->sortBy([
                fn ($a, $b) => $b->wrong / $b->answers <=> $a->wrong / $a->answers,
                fn ($a, $b) => $b->wrong <=> $a->wrong,
                fn ($a, $b) => $a->question_id <=> $b->question_id,
            ])
            ->take(self::HARD_QUESTION_LIMIT);

        $questions = Question::with('module.subject')->findMany($stats->pluck('question_id'))->keyBy('id');

        return $stats->map(fn ($row) => (object) [
            'question' => $questions[$row->question_id],
            'wrong' => (int) $row->wrong,
            'answers' => (int) $row->answers,
            'childrenWrong' => (int) $row->children_wrong,
            'percent' => (int) round($row->wrong / $row->answers * 100),
        ])->values();
    }
}
