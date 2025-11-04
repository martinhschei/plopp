<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\PloppController;

Route::post('/plopp', [PloppController::class, 'store'])->name('plopp.store');

Route::get('/plopp/create', function () {
    return view('plopp.create');
})->name('plopp.create');

Route::get('/', function () {
    return view('plopp.index', ['plops' => \App\Models\Plopp::all()->sortByDesc('created_at')]);
})->name('plopp.index');

Route::get('/plopp/{plopp}', [PloppController::class, 'show'])->name('plopp.show');
