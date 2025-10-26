<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PlopController;

Route::post('/plop', [PlopController::class, 'store']);
Route::get('/plop/{id}', [PlopController::class, 'show']);
Route::get('/plop/nearby/{lat}/{lng}', [PlopController::class, 'nearby']);