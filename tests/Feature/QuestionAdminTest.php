<?php

use App\Models\Module;
use App\Models\Question;
use App\Models\User;
use Database\Seeders\SubjectSeeder;

beforeEach(function () {
    $this->seed(SubjectSeeder::class);
    $this->admin = User::factory()->create(['role' => 'admin']);
    $this->module = Module::factory()->create();
});

function questionPayload(int $moduleId, array $overrides): array
{
    return array_merge([
        'module_id' => $moduleId,
        'body' => 'Berapa 14 + 8?',
        'difficulty' => 'easy',
        'explanation' => '14 + 8 = 22.',
    ], $overrides);
}

test('admin creates a multiple choice question', function () {
    $this->actingAs($this->admin)->post('/admin/questions', questionPayload($this->module->id, [
        'type' => 'mcq', 'options' => ['21', '22', '23', ''], 'answer_index' => 1,
    ]))->assertRedirect();

    $question = Question::firstOrFail();
    expect($question->options)->toBe(['21', '22', '23']);
    expect($question->answer)->toBe(1);
});

test('admin creates a true false question', function () {
    $this->actingAs($this->admin)->post('/admin/questions', questionPayload($this->module->id, [
        'type' => 'true_false', 'answer_bool' => '0', 'body' => 'Matahari terbit dari barat.',
    ]))->assertRedirect();

    expect(Question::firstOrFail()->answer)->toBeFalse();
});

test('admin creates a short answer question with several accepted answers', function () {
    $this->actingAs($this->admin)->post('/admin/questions', questionPayload($this->module->id, [
        'type' => 'short_answer', 'accepted' => "22\n dua puluh dua \n\n",
    ]))->assertRedirect();

    expect(Question::firstOrFail()->answer)->toBe(['22', 'dua puluh dua']);
});

test('admin creates a matching question', function () {
    $this->actingAs($this->admin)->post('/admin/questions', questionPayload($this->module->id, [
        'type' => 'matching',
        'pairs' => [
            ['left' => 'Kucing', 'right' => 'Mengeong'],
            ['left' => 'Ayam', 'right' => 'Berkokok'],
            ['left' => '', 'right' => ''],
        ],
    ]))->assertRedirect();

    expect(Question::firstOrFail()->answer)->toBe([
        ['left' => 'Kucing', 'right' => 'Mengeong'],
        ['left' => 'Ayam', 'right' => 'Berkokok'],
    ]);
});

test('question without explanation is allowed', function () {
    $this->actingAs($this->admin)->post('/admin/questions', questionPayload($this->module->id, [
        'type' => 'true_false', 'answer_bool' => '1', 'explanation' => '',
    ]))->assertSessionHasNoErrors();

    expect(Question::firstOrFail()->explanation)->toBeNull();
});

test('mcq without answer is rejected', function () {
    $this->actingAs($this->admin)->post('/admin/questions', questionPayload($this->module->id, [
        'type' => 'mcq', 'options' => ['21', '22'],
    ]))->assertSessionHasErrors('answer_index');

    expect(Question::count())->toBe(0);
});

test('mcq answer must point at a filled option', function () {
    $this->actingAs($this->admin)->post('/admin/questions', questionPayload($this->module->id, [
        'type' => 'mcq', 'options' => ['21', '22', '', ''], 'answer_index' => 3,
    ]))->assertSessionHasErrors('answer_index');
});

test('matching needs at least two pairs', function () {
    $this->actingAs($this->admin)->post('/admin/questions', questionPayload($this->module->id, [
        'type' => 'matching', 'pairs' => [['left' => 'Kucing', 'right' => 'Mengeong']],
    ]))->assertSessionHasErrors('pairs');
});

test('admin updates and deletes a question', function () {
    $question = Question::factory()->for($this->module)->create();

    $this->actingAs($this->admin)->put("/admin/questions/{$question->id}", questionPayload($this->module->id, [
        'type' => 'true_false', 'answer_bool' => '1', 'body' => 'Bumi itu bulat.',
    ]))->assertRedirect();
    expect($question->fresh()->body)->toBe('Bumi itu bulat.');

    $this->actingAs($this->admin)->delete("/admin/questions/{$question->id}")->assertRedirect();
    expect(Question::count())->toBe(0);
});

test('admin question list filters by module', function () {
    Question::factory()->for($this->module)->create(['body' => 'Soal modul ini']);
    Question::factory()->for(Module::factory()->create())->create(['body' => 'Soal modul lain']);

    $this->actingAs($this->admin)->get('/admin/questions?module_id='.$this->module->id)
        ->assertOk()->assertSee('Soal modul ini')->assertDontSee('Soal modul lain');
});

test('admin opens create and edit forms for every type', function () {
    $this->actingAs($this->admin)->get('/admin/questions/create')->assertOk()->assertSee('Tipe soal');

    foreach ([Question::factory(), Question::factory()->trueFalse(), Question::factory()->shortAnswer(), Question::factory()->matching()] as $factory) {
        $question = $factory->for($this->module)->create();
        $this->actingAs($this->admin)->get("/admin/questions/{$question->id}/edit")->assertOk()->assertSee($question->body);
    }
});

test('teacher cannot manage questions', function () {
    $teacher = User::factory()->create(['role' => 'teacher']);
    $this->actingAs($teacher)->get('/admin/questions')->assertForbidden();
});
