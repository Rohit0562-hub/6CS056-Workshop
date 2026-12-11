<?php

use App\Models\Student;
use App\Models\Course;
use App\Enums\Difficulty;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('courses.index')
        : redirect()->route('login');
});

Route::middleware('auth')->group(function() {
    Route::get('/students/data', [StudentController::class, "data"])->name('students.data');
    
    Route::get('/courses/search', [CourseController::class, "search"])->name('courses.search');

    Route::resource('students', StudentController::class);

    Route::resource('courses', CourseController::class);

    Route::post('/logout', [AuthController::class, 'logout'])->name('users.logout');

});

Route::middleware('guest')->group(function() {
    
    Route::get('/register', [AuthController::class, 'showRegister'])->name('users.register');

    Route::post('/register', [AuthController::class, 'register'])->name('users.register.submit');

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');

    Route::post('/login', [AuthController::class, 'login'])->name('users.login.submit');

});
