<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VolunteerController;

Route::post('/volunteers', [VolunteerController::class, 'store']);
Route::get('/volunteers', [VolunteerController::class, 'index']);
