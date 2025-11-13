<?php
use App\Http\Controlers\UserController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('');
// });


Route::get('/user', [UserController::class, 'index']);
Route::get('/user/create', [UserController::class, 'create'])->name('users.create');