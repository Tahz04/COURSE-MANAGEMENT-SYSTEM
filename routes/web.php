<?php

use App\Http\Controllers\CourseController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\DashboardController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Course resource
Route::resource('courses', CourseController::class)->except(['show']);
Route::get('courses/trash', [CourseController::class, 'trash'])->name('courses.trash');
Route::post('courses/{id}/restore', [CourseController::class, 'restore'])->name('courses.restore');

// Lessons nested
Route::prefix('courses/{course}')->group(function () {
    Route::get('/lessons', [LessonController::class, 'index'])->name('courses.lessons.index');
    Route::get('/lessons/create', [LessonController::class, 'create'])->name('courses.lessons.create');
    Route::post('/lessons', [LessonController::class, 'store'])->name('courses.lessons.store');
    Route::get('/lessons/{lesson}/edit', [LessonController::class, 'edit'])->name('courses.lessons.edit');
    Route::put('/lessons/{lesson}', [LessonController::class, 'update'])->name('courses.lessons.update');
    Route::delete('/lessons/{lesson}', [LessonController::class, 'destroy'])->name('courses.lessons.destroy');
});

// Enrollment
Route::get('courses/{course}/enroll', [EnrollmentController::class, 'create'])->name('courses.enroll.create');
Route::post('courses/{course}/enroll', [EnrollmentController::class, 'store'])->name('courses.enroll.store');