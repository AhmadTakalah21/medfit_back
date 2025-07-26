<?php

use App\Services\FirebaseService;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
});
