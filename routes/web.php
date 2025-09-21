<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\SchoolClassController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\ExamResultController;
use App\Http\Controllers\AttendanceController;

// ✅ Home route for students.index
Route::get('/', [StudentController::class, 'index'])->name('students.index');

// ✅ Full resource routes
Route::resource('students', StudentController::class)->except(['index']);
Route::resource('teachers', TeacherController::class);
Route::resource('classes', SchoolClassController::class);
Route::resource('exams', ExamController::class);
Route::resource('exam-results', ExamResultController::class);
Route::resource('attendances', AttendanceController::class);
