<?php
use App\Http\Controllers\{AuthController, AdminController, StudentController};
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('login'));
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/statistics', [AdminController::class, 'statistics'])->name('statistics');
    Route::get('/students', [AdminController::class, 'students'])->name('students');
    Route::get('/students/create', [AdminController::class, 'createStudent'])->name('students.create');
    Route::post('/students', [AdminController::class, 'storeStudent'])->name('students.store');
    Route::get('/students/{student}/edit', [AdminController::class, 'editStudent'])->name('students.edit');
    Route::put('/students/{student}', [AdminController::class, 'updateStudent'])->name('students.update');
    Route::delete('/students/{student}', [AdminController::class, 'deleteStudent'])->name('students.delete');
    Route::get('/students/{student}/grades', [AdminController::class, 'grades'])->name('grades');
    Route::post('/students/{student}/grades', [AdminController::class, 'storeGrade'])->name('grades.store');
    Route::delete('/grades/{grade}', [AdminController::class, 'deleteGrade'])->name('grades.delete');
    Route::get('/students/{student}/absences', [AdminController::class, 'absences'])->name('absences');
    Route::post('/students/{student}/absences', [AdminController::class, 'storeAbsence'])->name('absences.store');
    Route::get('/activities', [AdminController::class, 'activities'])->name('activities');
    Route::post('/activities', [AdminController::class, 'storeActivity'])->name('activities.store');
});

Route::prefix('student')->name('student.')->middleware(['auth', 'student'])->group(function () {
    Route::get('/dashboard', [StudentController::class, 'dashboard'])->name('dashboard');
    Route::get('/grades', [StudentController::class, 'grades'])->name('grades');
    Route::get('/absences', [StudentController::class, 'absences'])->name('absences');
    Route::get('/activities', [StudentController::class, 'activities'])->name('activities');
});