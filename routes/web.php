<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;

Route::get('{any}', function () {
    return view('layouts.app');
})->where('any', '.*');;


