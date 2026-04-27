<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Web API Routes
Route::post( '/user-registration', [UserController::class, 'UserRegistration'] );