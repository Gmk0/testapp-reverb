<?php

use App\Events\TestMessage;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
});



Route::get('/fire', function () {
    broadcast(new TestMessage("Hello depuis Reverb 🚀"));
    return "Event broadcasted!";
});