<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::get('/users-with-nicknames', [UserController::class, 'indexWithNicknames']);