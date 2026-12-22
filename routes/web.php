<?php

use Illuminate\Support\Facades\Route;

//use App\Http\Controllers\TaskController;

use App\Http\Controllers\StudentController;

Route::resource('students', StudentController::class)->except(['show']);

//Route::resource('tasks', TaskController::class)->except(['show', 'create']);

Route::get('/', function () {
    return view('welcome');
});
Route::get('/hello', function () {
    return 'Vanakkam Lavanya!';
});
Route::get('/hello', function () {
    return view('hello', ['name' => 'Lavanya']);
});


