<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EditorialController;
use App\Http\Controllers\RevistaController;

Route::get('/', function () {
    return redirect()->route('revistas.index');
});

Route::resource('editoriales', EditorialController::class);
Route::resource('revistas', RevistaController::class);