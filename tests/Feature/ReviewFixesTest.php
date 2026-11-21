<?php

use App\Models\Child;
use App\Models\Subject;
use App\Models\User;
use Database\Seeders\SubjectSeeder;

// I-4: the create form leaves "Urutan tampil" empty by default
test('subject with empty position is created with position zero', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($admin)->post('/admin/subjects', [
        'name' => 'Seni Budaya', 'slug' => 'seni-budaya', 'color' => '#2563eb', 'icon' => 'star', 'min_grade' => 1, 'position' => '',
    ])->assertRedirect('/admin/subjects');

    expect(Subject::where('slug', 'seni-budaya')->value('position'))->toBe(0);
});

// I-5: an apostrophe in a child's name must not break the delete confirmation
test('delete confirmation survives an apostrophe in the name', function () {
    $parent = User::factory()->create(['role' => 'parent']);
    Child::factory()->for($parent)->create(['name' => "Nur'aini"]);

    $html = $this->actingAs($parent)->get('/anak')->assertOk()->getContent();

    expect($html)->not->toContain("confirm('Hapus Nur&#039;aini");
    expect($html)->toContain('Nur'.chr(92).'u0027aini'); // @js escapes the apostrophe as '
});

// I-3: the upload limit must fit what PHP accepts, and a too-large post gets a form error
test('pdf limit never exceeds what php accepts', function () {
    $toKb = function (string $v): int {
        $n = (int) $v;
        return match (strtolower(substr(trim($v), -1))) { 'g' => $n * 1048576, 'm' => $n * 1024, 'k' => $n, default => intdiv($n, 1024) };
    };
    $phpLimit = min($toKb(ini_get('upload_max_filesize')), $toKb(ini_get('post_max_size')));

    expect(config('app.max_pdf_kb'))->toBeLessThanOrEqual($phpLimit);
});

test('post larger than php allows gets a friendly page instead of a crash', function () {
    // debug pages print stack-trace source, including this test's own strings: test the real page
    config(['app.debug' => false]);
    $this->seed(SubjectSeeder::class);
    $admin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($admin)
        ->from('/admin/modules/create')
        ->call('POST', '/admin/modules', [], [], [], ['CONTENT_LENGTH' => 1024 * 1024 * 1024])
        ->assertStatus(413)
        ->assertSee('File terlalu besar')
        ->assertSee('/admin/modules/create', false);
});
