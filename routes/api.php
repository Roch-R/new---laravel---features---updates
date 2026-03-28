<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;


// HTTP METHODS
// POST CREATE
// GET READ
// PUT UPDATE
// DELETE DELETE

Route::get('/students', [StudentController::class, 'show']);
Route::post('/students', [StudentController::class, 'create']);
Route::delete('/students/{id}', [StudentController::class, 'delete']);
Route::apiResource('students', StudentController::class);
