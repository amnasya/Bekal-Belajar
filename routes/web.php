<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ModuleController as AdminModuleController;
use App\Http\Controllers\Admin\QuestionController as AdminQuestionController;
use App\Http\Controllers\Admin\SubjectController as AdminSubjectController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\BrowseController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QuizController;
use Illuminate\Support\Facades\Route;

// Public browsing: kelas -> mata pelajaran -> daftar modul -> modul
Route::get('/', [BrowseController::class, 'grades'])->name('grades');
Route::get('/kelas/{grade}', [BrowseController::class, 'subjects'])->whereNumber('grade')->name('browse.subjects');
Route::get('/kelas/{grade}/{subject:slug}', [BrowseController::class, 'modules'])->whereNumber('grade')->name('browse.modules');
Route::get('/modul/{module}', [BrowseController::class, 'show'])->name('modules.show');
Route::get('/modul/{module}/pdf', [BrowseController::class, 'file'])->name('modules.file');
Route::get('/modul/{module}/unduh', [BrowseController::class, 'download'])->name('modules.download');

// Quiz: open to guests; results saved only for a parent's active child
Route::get('/modul/{module}/kuis', [QuizController::class, 'show'])->name('quiz.show');
Route::post('/modul/{module}/kuis/jawab', [QuizController::class, 'answer'])->middleware('throttle:120,1')->name('quiz.answer');
Route::post('/modul/{module}/kuis/selesai', [QuizController::class, 'finish'])->middleware('throttle:30,1')->name('quiz.finish');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', AdminDashboardController::class)->name('dashboard');
    Route::resource('users', AdminUserController::class)->except('show');
    Route::resource('subjects', AdminSubjectController::class)->except('show');
    Route::resource('modules', AdminModuleController::class)->except('show');
    Route::resource('questions', AdminQuestionController::class)->except('show');
});

require __DIR__.'/auth.php';
