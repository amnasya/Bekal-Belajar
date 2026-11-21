<?php

use App\Models\Module;
use App\Models\Question;
use App\Models\Subject;
use App\Models\User;
use App\Models\Worksheet;
use Database\Seeders\SubjectSeeder;

beforeEach(function () {
    $this->seed(SubjectSeeder::class);
    $this->teacher = User::factory()->create(['role' => 'teacher']);
    $this->math = Subject::where('slug', 'matematika')->first();
    $this->module = Module::factory()->for($this->math)->create(['grade' => 3]);
    $this->q1 = Question::factory()->for($this->module)->create(['body' => 'Soal pertama']);
    $this->q2 = Question::factory()->for($this->module)->create(['body' => 'Soal kedua']);
});

test('teacher creates a worksheet keeping the chosen order', function () {
    $this->actingAs($this->teacher)->post('/lembar-kerja', [
        'title' => 'Latihan bilangan',
        'show_key' => '1',
        'question_ids' => [$this->q2->id, $this->q1->id],
    ])->assertRedirect();

    $sheet = Worksheet::sole();
    expect($sheet->user_id)->toBe($this->teacher->id);
    expect($sheet->show_key)->toBeTrue();
    expect($sheet->questions()->pluck('questions.id')->all())->toBe([$this->q2->id, $this->q1->id]);
});

test('teacher updates and deletes own worksheet', function () {
    $sheet = Worksheet::factory()->for($this->teacher)->create(['title' => 'Lama']);
    $sheet->questions()->attach($this->q1->id, ['position' => 1]);

    $this->actingAs($this->teacher)->put("/lembar-kerja/{$sheet->id}", [
        'title' => 'Baru', 'question_ids' => [$this->q2->id],
    ])->assertRedirect();
    expect($sheet->fresh()->title)->toBe('Baru');
    expect($sheet->fresh()->show_key)->toBeFalse();
    expect($sheet->questions()->pluck('questions.id')->all())->toBe([$this->q2->id]);

    $this->actingAs($this->teacher)->get('/lembar-kerja')->assertOk()->assertSee('Baru');

    $this->actingAs($this->teacher)->delete("/lembar-kerja/{$sheet->id}")->assertRedirect('/lembar-kerja');
    expect(Worksheet::count())->toBe(0);
});

test('worksheet without questions is rejected', function () {
    $this->actingAs($this->teacher)->post('/lembar-kerja', ['title' => 'Kosong', 'question_ids' => []])
        ->assertSessionHasErrors('question_ids');
    expect(Worksheet::count())->toBe(0);
});

test('unknown question ids are rejected', function () {
    $this->actingAs($this->teacher)->post('/lembar-kerja', ['title' => 'X', 'question_ids' => [999999]])
        ->assertSessionHasErrors('question_ids.0');
});

test('other teacher and parent are forbidden', function () {
    $sheet = Worksheet::factory()->for($this->teacher)->create();
    $sheet->questions()->attach($this->q1->id, ['position' => 1]);
    $other = User::factory()->create(['role' => 'teacher']);
    $parent = User::factory()->create(['role' => 'parent']);

    $this->actingAs($other)->get("/lembar-kerja/{$sheet->id}/edit")->assertForbidden();
    $this->actingAs($other)->put("/lembar-kerja/{$sheet->id}", ['title' => 'Y', 'question_ids' => [$this->q1->id]])->assertForbidden();
    $this->actingAs($other)->delete("/lembar-kerja/{$sheet->id}")->assertForbidden();
    $this->actingAs($other)->get("/lembar-kerja/{$sheet->id}/cetak")->assertForbidden();
    $this->actingAs($other)->get("/lembar-kerja/{$sheet->id}/pdf")->assertForbidden();
    $this->actingAs($parent)->get('/lembar-kerja')->assertForbidden();
});

test('question picker filters by grade subject module and difficulty', function () {
    $ipas = Subject::where('slug', 'ipas')->first();
    $ipasModule = Module::factory()->for($ipas)->create(['grade' => 4]);
    Question::factory()->for($ipasModule)->create(['body' => 'Soal IPAS kelas empat', 'difficulty' => 'hard']);
    Question::factory()->for($this->module)->create(['body' => 'Soal matematika sulit', 'difficulty' => 'hard']);

    $this->actingAs($this->teacher)->get('/lembar-kerja/create?grade=4')
        ->assertOk()->assertSee('Soal IPAS kelas empat')->assertDontSee('Soal pertama');

    $this->actingAs($this->teacher)->get("/lembar-kerja/create?subject_id={$this->math->id}&difficulty=hard")
        ->assertSee('Soal matematika sulit')->assertDontSee('Soal IPAS kelas empat')->assertDontSee('Soal pertama');

    $this->actingAs($this->teacher)->get("/lembar-kerja/create?module_id={$ipasModule->id}")
        ->assertSee('Soal IPAS kelas empat')->assertDontSee('Soal matematika sulit');
});

test('print view formats each question type', function () {
    $mcq = Question::factory()->for($this->module)->create(['body' => 'Berapa 2 + 2?', 'options' => ['3', '4', '5'], 'answer' => 1]);
    $tf = Question::factory()->trueFalse(false)->for($this->module)->create(['body' => 'Matahari terbit dari barat.']);
    $short = Question::factory()->shortAnswer(['jakarta'])->for($this->module)->create();
    $match = Question::factory()->matching()->for($this->module)->create();
    $sheet = Worksheet::factory()->for($this->teacher)->create(['title' => 'Campuran', 'show_key' => false]);
    foreach ([$mcq, $tf, $short, $match] as $i => $q) {
        $sheet->questions()->attach($q->id, ['position' => $i + 1]);
    }

    $html = $this->actingAs($this->teacher)->get("/lembar-kerja/{$sheet->id}/cetak")->assertOk()
        ->assertSeeInOrder(['Berapa 2 + 2?', 'A.', '3', 'B.', '4', 'C.', '5'])
        ->assertSee('Benar / Salah')
        ->assertSee('class="answer-line"', false)
        ->assertSeeInOrder(['1.', 'Kucing', '2.', 'Ayam'])
        ->assertDontSee('Kunci jawaban')
        ->getContent();

    // matching: one lettered right cell per pair (a., b.), holding both right-hand answers
    expect(substr_count($html, 'class="match-right"'))->toBe(2);
    expect($html)->toMatch('/class="match-right">a\. (Mengeong|Berkokok)</')
        ->toMatch('/class="match-right">b\. (Mengeong|Berkokok)</');
});

test('answer key appears only when enabled', function () {
    $sheet = Worksheet::factory()->for($this->teacher)->create(['show_key' => true]);
    $sheet->questions()->attach($this->q1->id, ['position' => 1]);

    $this->actingAs($this->teacher)->get("/lembar-kerja/{$sheet->id}/cetak")
        ->assertSee('Kunci jawaban')->assertSee($this->q1->answerText());
});

test('pdf download returns a pdf', function () {
    $sheet = Worksheet::factory()->for($this->teacher)->create(['title' => 'Latihan PDF']);
    $sheet->questions()->attach($this->q1->id, ['position' => 1]);

    $response = $this->actingAs($this->teacher)->get("/lembar-kerja/{$sheet->id}/pdf")->assertOk();
    expect($response->headers->get('content-type'))->toBe('application/pdf');
    expect(substr($response->getContent(), 0, 4))->toBe('%PDF');
});
