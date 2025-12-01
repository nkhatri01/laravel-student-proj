<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

// Home par jao to students ka list dikhao
Route::get('/', function () {
    return redirect()->route('students.index');
});

// Resource routes (sirf 1 baar)
Route::resource('students', StudentController::class);
