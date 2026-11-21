<?php

use App\Models\Question;
use App\Services\QuestionGrader;

function q(string $type, mixed $answer, ?array $options = null): Question
{
    return new Question(['type' => $type, 'answer' => $answer, 'options' => $options, 'body' => 'Soal']);
}

beforeEach(fn () => $this->grader = new QuestionGrader);

test('mcq is correct only for the right index', function () {
    $question = q('mcq', 1, ['21', '22', '23']);

    expect($this->grader->grade($question, 1))->toBeTrue();
    expect($this->grader->grade($question, '1'))->toBeTrue();
    expect($this->grader->grade($question, 0))->toBeFalse();
    expect($this->grader->grade($question, null))->toBeFalse();
});

test('true false compares booleans', function () {
    $question = q('true_false', true);

    expect($this->grader->grade($question, true))->toBeTrue();
    expect($this->grader->grade($question, 'true'))->toBeTrue();
    expect($this->grader->grade($question, false))->toBeFalse();
    expect($this->grader->grade($question, null))->toBeFalse();
});

test('short answer ignores case and outer spaces', function () {
    $question = q('short_answer', ['jakarta']);

    expect($this->grader->grade($question, '  JAKARTA '))->toBeTrue();
    expect($this->grader->grade($question, 'Jakarta'))->toBeTrue();
});

test('short answer collapses inner double spaces but not inner gaps', function () {
    $question = q('short_answer', ['ibu kota']);

    expect($this->grader->grade($question, 'Ibu   Kota'))->toBeTrue();
    expect($this->grader->grade(q('short_answer', ['jakarta']), 'ja  karta'))->toBeFalse();
});

test('short answer rejects empty and null', function () {
    $question = q('short_answer', ['jakarta']);

    expect($this->grader->grade($question, ''))->toBeFalse();
    expect($this->grader->grade($question, '   '))->toBeFalse();
    expect($this->grader->grade($question, null))->toBeFalse();
});

test('short answer accepts any listed answer', function () {
    $question = q('short_answer', ['4', 'empat']);

    expect($this->grader->grade($question, 'Empat'))->toBeTrue();
    expect($this->grader->grade($question, '4'))->toBeTrue();
    expect($this->grader->grade($question, 'lima'))->toBeFalse();
});

test('matching is correct only when every pair matches', function () {
    $question = q('matching', [
        ['left' => 'Kucing', 'right' => 'Mengeong'],
        ['left' => 'Anjing', 'right' => 'Menggonggong'],
        ['left' => 'Ayam', 'right' => 'Berkokok'],
    ]);

    expect($this->grader->grade($question, ['Kucing' => 'Mengeong', 'Anjing' => 'Menggonggong', 'Ayam' => 'Berkokok']))->toBeTrue();
    expect($this->grader->grade($question, ['Ayam' => 'Berkokok', 'Kucing' => 'Mengeong', 'Anjing' => 'Menggonggong']))->toBeTrue();
    expect($this->grader->grade($question, ['Kucing' => 'Menggonggong', 'Anjing' => 'Mengeong', 'Ayam' => 'Berkokok']))->toBeFalse();
    expect($this->grader->grade($question, ['Kucing' => 'Mengeong', 'Anjing' => 'Menggonggong']))->toBeFalse();
    expect($this->grader->grade($question, 'Kucing'))->toBeFalse();
    expect($this->grader->grade($question, null))->toBeFalse();
});
