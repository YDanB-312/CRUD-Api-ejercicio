<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AreaController;
use App\Http\Controllers\Api\TrainingCenterController;
use App\Http\Controllers\Api\ComputerController;
use App\Http\Controllers\Api\TeacherController;
use App\Http\Controllers\Api\CourseController;
use App\Http\Controllers\Api\CourseTeacherController;
use App\Http\Controllers\Api\ApprenticeController;

Route::get('areas', [AreaController::class, 'index'])->name('api.v1.areas.index');
Route::post('areas', [AreaController::class, 'store'])->name('api.v1.areas.store');
Route::get('areas/{area}', [AreaController::class, 'show'])->name('api.v1.areas.show');
Route::put('areas/{area}', [AreaController::class, 'update'])->name('api.v1.areas.update');
Route::delete('areas/{area}', [AreaController::class, 'destroy'])->name('api.v1.areas.destroy');

Route::get('training-centers', [TrainingCenterController::class, 'index'])->name('api.v1.training-centers.index');
Route::post('training-centers', [TrainingCenterController::class, 'store'])->name('api.v1.training-centers.store');
Route::get('training-centers/{training_center}', [TrainingCenterController::class, 'show'])->name('api.v1.training-centers.show');
Route::put('training-centers/{training_center}', [TrainingCenterController::class, 'update'])->name('api.v1.training-centers.update');
Route::delete('training-centers/{training_center}', [TrainingCenterController::class, 'destroy'])->name('api.v1.training-centers.destroy');

Route::get('computers', [ComputerController::class, 'index'])->name('api.v1.computers.index');
Route::post('computers', [ComputerController::class, 'store'])->name('api.v1.computers.store');
Route::get('computers/{computer}', [ComputerController::class, 'show'])->name('api.v1.computers.show');
Route::put('computers/{computer}', [ComputerController::class, 'update'])->name('api.v1.computers.update');
Route::delete('computers/{computer}', [ComputerController::class, 'destroy'])->name('api.v1.computers.destroy');

Route::get('teachers', [TeacherController::class, 'index'])->name('api.v1.teachers.index');
Route::post('teachers', [TeacherController::class, 'store'])->name('api.v1.teachers.store');
Route::get('teachers/{teacher}', [TeacherController::class, 'show'])->name('api.v1.teachers.show');
Route::put('teachers/{teacher}', [TeacherController::class, 'update'])->name('api.v1.teachers.update');
Route::delete('teachers/{teacher}', [TeacherController::class, 'destroy'])->name('api.v1.teachers.destroy');

Route::get('courses', [CourseController::class, 'index'])->name('api.v1.courses.index');
Route::post('courses', [CourseController::class, 'store'])->name('api.v1.courses.store');
Route::get('courses/{course}', [CourseController::class, 'show'])->name('api.v1.courses.show');
Route::put('courses/{course}', [CourseController::class, 'update'])->name('api.v1.courses.update');
Route::delete('courses/{course}', [CourseController::class, 'destroy'])->name('api.v1.courses.destroy');

Route::get('course-teachers', [CourseTeacherController::class, 'index'])->name('api.v1.course-teachers.index');
Route::post('course-teachers', [CourseTeacherController::class, 'store'])->name('api.v1.course-teachers.store');
Route::get('course-teachers/{course_teacher}', [CourseTeacherController::class, 'show'])->name('api.v1.course-teachers.show');
Route::put('course-teachers/{course_teacher}', [CourseTeacherController::class, 'update'])->name('api.v1.course-teachers.update');
Route::delete('course-teachers/{course_teacher}', [CourseTeacherController::class, 'destroy'])->name('api.v1.course-teachers.destroy');

Route::get('apprentices', [ApprenticeController::class, 'index'])->name('api.v1.apprentices.index');
Route::post('apprentices', [ApprenticeController::class, 'store'])->name('api.v1.apprentices.store');
Route::get('apprentices/{apprentice}', [ApprenticeController::class, 'show'])->name('api.v1.apprentices.show');
Route::put('apprentices/{apprentice}', [ApprenticeController::class, 'update'])->name('api.v1.apprentices.update');
Route::delete('apprentices/{apprentice}', [ApprenticeController::class, 'destroy'])->name('api.v1.apprentices.destroy');
