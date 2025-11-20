<?php

use App\Http\Controllers\HPController;

Route::get('/', [HPController::class, 'index'])->name('hp.index');
Route::get('/hp/{id}', [HPController::class, 'show'])->name('hp.show');
Route::get('/hp/casa/{house}', [HPController::class, 'house'])->name('hp.house');

