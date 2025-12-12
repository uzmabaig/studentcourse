<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\StudentController;

Route::controller(StudentController::class)->group(function () {

    Route::get('students', 'index');
    Route::post('add', 'add')->name('add.student');
    Route::get('edit-student/{id}', 'edit');
    Route::put('update.student', 'update')->name('update.student');
});
