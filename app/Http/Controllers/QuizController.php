<?php

namespace App\Http\Controllers;

use App\Models\Attempt;
use App\Models\Module;
use App\Models\Question;
use App\Services\ChildBadges;
use App\Services\QuestionGrader;
use App\Services\StarRating;
use App\Support\ActiveChild;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class QuizController extends Controller
{
    public const MAX_QUESTIONS = 10;

    public function __construct(private QuestionGrader $grader) {}

    public function show(Request $request, Module $module): View
    {
        $questions = $this->pickQuestions($request, $module);

        abort_if($questions->isEmpty() && ! $request->boolean('ulang'), 404);

        $module->load('subject');

        return view('quiz.show', [
            'module' => $module,
            'questions' => $questions->map(fn (Question $q) => $this->forBrowser($q))->values()->all(),
            'child' => ActiveChild::from($request),
            'isRetry' => $request->boolean('ulang'),
        ]);
    }

    public function answer(Request $request, Module $module): JsonResponse
    {
        $data = $request->validate(['question_id' => ['required', 'integer'], 'response' => ['nullable']]);
        $question = $module->questions()->findOrFail($data['question_id']);

        return response()->json([
            'correct' => $this->grader->grade($question, $data['response'] ?? null),
            'explanation' => $question->explanation,
            'answer_text' => $question->answerText(),
        ]);
    }

    public function finish(Request $request, Module $module): JsonResponse
    {
        $data = $request->validate([
            'answers' => ['required', 'array', 'min:1', 'max:'.self::MAX_QUESTIONS],
            'answers.*.question_id' => ['required', 'integer', 'distinct'],
            'answers.*.response' => ['nullable'],
            'retry' => ['sometimes', 'boolean'],
        ]);

        $ids = collect($data['answers'])->pluck('question_id');
        $questions = $module->questions()->whereIn('id', $ids)->get()->keyBy('id');
        if ($questions->count() !== $ids->count()) {
            throw ValidationException::withMessages(['answers' => 'Ada soal yang bukan milik modul ini.']);
        }

        $results = collect($data['answers'])->map(fn ($a) => [
            'question_id' => (int) $a['question_id'],
            'correct' => $this->grader->grade($questions[$a['question_id']], $a['response'] ?? null),
        ]);

        $correct = $results->where('correct', true)->count();
        $total = $results->count();
        $stars = StarRating::stars($correct, $total);
        $child = ActiveChild::from($request);
        $newBadges = [];

        if ($child) {
            $before = ChildBadges::earnedKeys($child);
            $this->save($child->id, $module, $results, $correct, $total, $stars, (bool) ($data['retry'] ?? false));
            $newBadges = ChildBadges::for($child)
                ->filter(fn ($b) => $b->earned && ! in_array($b->key, $before, true))
                ->map(fn ($b) => ['key' => $b->key, 'name' => $b->name, 'description' => $b->description])
                ->values()->all();
        }

        return response()->json([
            'correct' => $correct,
            'total' => $total,
            'stars' => $stars,
            'saved' => (bool) $child,
            'new_badges' => $newBadges,
        ]);
    }

    /** Normal mode: random questions of the module. Retry (?ulang=1): the active child's wrong ones. */
    protected function pickQuestions(Request $request, Module $module): Collection
    {
        if ($request->boolean('ulang')) {
            $child = ActiveChild::from($request);

            return $child
                ? $child->wrongQuestions($module->id)->limit(self::MAX_QUESTIONS)->get()
                : collect();
        }

        return $module->questions()->inRandomOrder()->limit(self::MAX_QUESTIONS)->get();
    }

    private function save(int $childId, Module $module, Collection $results, int $correct, int $total, int $stars, bool $isRetry): void
    {
        DB::transaction(function () use ($childId, $module, $results, $correct, $total, $stars, $isRetry) {
            $attempt = Attempt::create([
                'child_id' => $childId,
                'module_id' => $module->id,
                'correct' => $correct,
                'total' => $total,
                'stars' => $isRetry ? 0 : $stars,
                'is_retry' => $isRetry,
            ]);

            $attempt->logs()->createMany($results->map(fn ($r) => $r + ['child_id' => $childId])->all());
        });
    }

    /** What the browser may know: never the answer, matching right side shuffled. */
    private function forBrowser(Question $q): array
    {
        $item = ['id' => $q->id, 'type' => $q->type, 'body' => $q->body];

        return match ($q->type) {
            'mcq' => $item + ['options' => $q->options],
            'matching' => $item + [
                'left' => collect($q->answer)->pluck('left')->all(),
                'right' => collect($q->answer)->pluck('right')->shuffle()->all(),
            ],
            default => $item,
        };
    }
}
