<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Api\CourseController;
use App\Http\Controllers\Api\CountryController;
use App\Http\Controllers\Api\FacultyController;
use App\Http\Controllers\Api\DepartmentController;
use App\Http\Controllers\Api\UniversityController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
// Public routes
Route::middleware('auth:sanctum')->group(function () {

    Route::post('logout', [AuthController::class, 'logout']);
});
// Group routes with 'auth:sanctum' and 'isAdmin' middleware
Route::get('countries', [CountryController::class, 'index']);
Route::get('universities', [UniversityController::class, 'index']);
Route::get('faculties', [FacultyController::class, 'index']);
Route::get('departments', [DepartmentController::class, 'index']);
Route::get('courses', [CourseController::class, 'index']);

Route::middleware(['auth:sanctum', 'isAdmin'])->group(function () {
    // Route for countries controller
    Route::apiResource('countries', CountryController::class)->except('index');

    // Route for universities controller
    Route::apiResource('universities', UniversityController::class)->except('index');

    // Route for faculties controller
    Route::apiResource('faculties', FacultyController::class)->except('index');

    // Route for departments controller
    Route::apiResource('departments', DepartmentController::class)->except('index');

    // Route for courses controller
    Route::apiResource('courses', CourseController::class)->except('index');
});
Route::post('login', [AuthController::class,'login']);
Route::post('register', [AuthController::class, 'register']);
