<?php

use App\Http\Controllers\ProgressReportController;
use App\Models\Attempt;
use App\Models\Child;
use App\Models\Module;
use App\Models\Subject;
use App\Models\User;
use Database\Seeders\SubjectSeeder;

beforeEach(function () {
    $this->seed(SubjectSeeder::class);
    $this->parent = User::factory()->create(['role' => 'parent']);
    $this->child = Child::factory()->for($this->parent)->create(['name' => 'Budi', 'grade' => 3]);
    $this->module = Module::factory()->for(Subject::where('slug', 'matematika')->first())->create(['grade' => 3, 'title' => 'Pecahan']);
    Attempt::create(['child_id' => $this->child->id, 'module_id' => $this->module->id, 'correct' => 8, 'total' => 10, 'stars' => 2]);
});

test('parent downloads a pdf progress report for own child', function () {
    $response = $this->actingAs($this->parent)->get("/anak/{$this->child->id}/laporan")->assertOk();

    expect($response->headers->get('content-type'))->toBe('application/pdf');
    expect($response->headers->get('content-disposition'))->toContain('laporan-budi');
    expect(substr($response->getContent(), 0, 4))->toBe('%PDF');
});

test('report content shows subjects results goal and badges', function () {
    $html = view('reports.child', app(ProgressReportController::class)->data($this->child->fresh()))->render();

    expect($html)->toContain('Budi')
        ->toContain('Matematika')
        ->toContain('80')
        ->toContain('Pecahan')
        ->toContain('Target minggu ini')
        ->toContain('Kuis pertama');
});

test('another parent teacher and guest cannot download the report', function () {
    $this->actingAs(User::factory()->create(['role' => 'parent']))->get("/anak/{$this->child->id}/laporan")->assertForbidden();
    $this->actingAs(User::factory()->create(['role' => 'teacher']))->get("/anak/{$this->child->id}/laporan")->assertForbidden();
    auth()->logout();
    $this->get("/anak/{$this->child->id}/laporan")->assertRedirect('/login');
});

test('dashboard links to the report of the active child', function () {
    $this->actingAs($this->parent)->withSession(['active_child_id' => $this->child->id])
        ->get('/dasbor')->assertOk()->assertSee(route('children.report', $this->child), false);
});
