<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\SurveyController;
use Illuminate\Support\Facades\Route;

// Guest routes (Student Registration & Shared Login)
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});

// Authenticated routes (both Student & Admin)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Student Dashboard & Google Form style Survey
    Route::get('/', [SurveyController::class, 'studentDashboard'])->name('student.dashboard');
    Route::get('/student/dashboard', [SurveyController::class, 'studentDashboard'])->name('student.dashboard.alt');
    Route::get('/survey', [SurveyController::class, 'create'])->name('survey.create');
    Route::post('/survey', [SurveyController::class, 'store'])->name('survey.store');

    // Admin Dashboard, Student Approval, CSV Export & Delete
    Route::get('/survey-results', [SurveyController::class, 'index'])->name('survey.index');
    Route::get('/survey-results/export', [SurveyController::class, 'export'])->name('survey.export');
    Route::delete('/survey-results/{survey}', [SurveyController::class, 'destroy'])->name('survey.destroy');

    Route::post('/admin/students/{user}/approve', [SurveyController::class, 'approveStudent'])->name('admin.students.approve');
    Route::post('/admin/students/{user}/reject', [SurveyController::class, 'rejectStudent'])->name('admin.students.reject');
});
