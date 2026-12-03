
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\AuthController;

// Guest routes
Route::middleware('guest')->group(function () {

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login']);

});

// Protected routes
Route::middleware('auth')->group(function () {

    // Logout route
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Student CRUD routes
    Route::resource('students', StudentController::class);

    // Course CRUD routes
    Route::resource('courses', CourseController::class);

});

// Welcome page
Route::get('/', function () {
    return view('welcome');
});
