<?php

use App\Models\Module;
use App\Models\Subject;
use App\Models\User;
use Database\Seeders\SubjectSeeder;
use Illuminate\Http\UploadedFile;

beforeEach(function () {
    $this->seed(SubjectSeeder::class);
    Storage::fake('public');
    $this->admin = User::factory()->create(['role' => 'admin']);
    $this->math = Subject::where('slug', 'matematika')->first();
});

function modulePayload(array $overrides = []): array
{
    return array_merge([
        'title' => 'Pecahan',
        'grade' => 3,
        'position' => 1,
        'pdf' => UploadedFile::fake()->create('pecahan.pdf', 200, 'application/pdf'),
    ], $overrides);
}

test('admin uploads a valid pdf module', function () {
    $this->actingAs($this->admin)
        ->post('/admin/modules', modulePayload(['subject_id' => $this->math->id]))
        ->assertRedirect('/admin/modules');

    $module = Module::firstOrFail();
    expect($module->title)->toBe('Pecahan');
    expect($module->pdf_path)->not->toBeEmpty();
    Storage::disk('public')->assertExists($module->pdf_path);
});

test('non pdf upload is rejected', function () {
    $this->actingAs($this->admin)
        ->post('/admin/modules', modulePayload([
            'subject_id' => $this->math->id,
            'pdf' => UploadedFile::fake()->create('catatan.txt', 10, 'text/plain'),
        ]))
        ->assertSessionHasErrors('pdf');

    expect(Module::count())->toBe(0);
});

test('oversized pdf is rejected', function () {
    config(['app.max_pdf_kb' => 100]);

    $this->actingAs($this->admin)
        ->post('/admin/modules', modulePayload([
            'subject_id' => $this->math->id,
            'pdf' => UploadedFile::fake()->create('besar.pdf', 101, 'application/pdf'),
        ]))
        ->assertSessionHasErrors('pdf');
});

test('ipas module for grade two is rejected', function () {
    $ipas = Subject::where('slug', 'ipas')->first();

    $this->actingAs($this->admin)
        ->post('/admin/modules', modulePayload(['subject_id' => $ipas->id, 'grade' => 2]))
        ->assertSessionHasErrors('grade');
});

test('admin updates module without replacing pdf and deletes it', function () {
    $this->actingAs($this->admin)->post('/admin/modules', modulePayload(['subject_id' => $this->math->id]));
    $module = Module::firstOrFail();
    $oldPath = $module->pdf_path;

    $this->actingAs($this->admin)
        ->put("/admin/modules/{$module->id}", ['title' => 'Pecahan sederhana', 'grade' => 3, 'position' => 2, 'subject_id' => $this->math->id])
        ->assertRedirect('/admin/modules');
    expect($module->fresh()->title)->toBe('Pecahan sederhana');
    expect($module->fresh()->pdf_path)->toBe($oldPath);

    $this->actingAs($this->admin)->delete("/admin/modules/{$module->id}")->assertRedirect('/admin/modules');
    expect(Module::count())->toBe(0);
    Storage::disk('public')->assertMissing($oldPath);
});

test('non admin cannot manage modules', function () {
    $parent = User::factory()->create(['role' => 'parent']);

    $this->actingAs($parent)->get('/admin/modules')->assertForbidden();
});

test('admin manages subjects', function () {
    $this->actingAs($this->admin)->get('/admin/subjects')->assertOk()->assertSee('Matematika');

    $this->actingAs($this->admin)
        ->put("/admin/subjects/{$this->math->id}", ['name' => 'Matematika', 'slug' => 'matematika', 'color' => '#2563eb', 'icon' => 'calc', 'min_grade' => 1])
        ->assertRedirect('/admin/subjects');
    expect($this->math->fresh()->color)->toBe('#2563eb');
});
