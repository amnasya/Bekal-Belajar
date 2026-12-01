<?php

use App\Models\Module;
use App\Models\Subject;
use Database\Seeders\SubjectSeeder;

beforeEach(function () {
    $this->seed(SubjectSeeder::class);
});

test('home lists grades one to six', function () {
    $response = $this->get('/')->assertOk();

    foreach ([1, 2, 3, 4, 5, 6] as $grade) {
        $response->assertSee(route('browse.subjects', $grade), false);
    }
    $response->assertDontSee(route('browse.subjects', 7), false);
});

test('grade three shows all five subjects', function () {
    $response = $this->get('/kelas/3')->assertOk();

    foreach (['Bahasa Indonesia', 'Matematika', 'Bahasa Inggris', 'IPAS', 'Pendidikan Pancasila'] as $name) {
        $response->assertSee($name);
    }
});

test('grades five and six show all five subjects including ipas', function () {
    foreach ([5, 6] as $grade) {
        $this->get("/kelas/{$grade}")->assertOk()->assertSee('IPAS')->assertSee('Pendidikan Pancasila');
        $this->get("/kelas/{$grade}/ipas")->assertOk();
    }
});

test('grade two hides ipas', function () {
    $this->get('/kelas/2')->assertOk()->assertSee('Matematika')->assertDontSee('IPAS');
});

test('ipas in grade two is not found', function () {
    $this->get('/kelas/2/ipas')->assertNotFound();
});

test('grade outside one to six is not found', function () {
    $this->get('/kelas/7')->assertNotFound();
    $this->get('/kelas/0')->assertNotFound();
    $this->get('/kelas/7/matematika')->assertNotFound();
});

test('module list is ordered by position and limited to grade', function () {
    $math = Subject::where('slug', 'matematika')->first();
    Module::factory()->for($math)->create(['grade' => 3, 'title' => 'Pecahan', 'position' => 2]);
    Module::factory()->for($math)->create(['grade' => 3, 'title' => 'Bilangan sampai 1.000', 'position' => 1]);
    Module::factory()->for($math)->create(['grade' => 4, 'title' => 'Modul kelas empat', 'position' => 1]);

    $this->get('/kelas/3/matematika')
        ->assertOk()
        ->assertSeeInOrder(['Bilangan sampai 1.000', 'Pecahan'])
        ->assertDontSee('Modul kelas empat');
});

test('module page embeds pdf and offers download for guests', function () {
    $module = Module::factory()->create(['title' => 'Pecahan']);

    $this->get("/modul/{$module->id}")
        ->assertOk()
        ->assertSee('Pecahan')
        ->assertSee(route('modules.file', $module), false)
        ->assertSee(route('modules.download', $module), false);
});

test('module pdf streams inline and downloads as attachment', function () {
    Storage::fake('public');
    Storage::disk('public')->put('modules/pecahan.pdf', '%PDF-1.4 test');
    $module = Module::factory()->create(['title' => 'Pecahan', 'pdf_path' => 'modules/pecahan.pdf']);

    $inline = $this->get(route('modules.file', $module))->assertOk();
    expect($inline->headers->get('content-type'))->toContain('application/pdf');
    expect($inline->headers->get('content-disposition'))->toContain('inline');

    $download = $this->get(route('modules.download', $module))->assertOk();
    expect($download->headers->get('content-disposition'))->toContain('attachment');
});

test('missing pdf file returns not found instead of error', function () {
    Storage::fake('public');
    $module = Module::factory()->create(['pdf_path' => 'modules/hilang.pdf']);

    $this->get(route('modules.file', $module))->assertNotFound();
});
