<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TimetableController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [TimetableController::class, 'index']);
Route::post('/timetable/store', [TimetableController::class, 'store'])->name('timetable.store');
