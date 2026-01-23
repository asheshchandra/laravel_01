<?php

use App\Http\Controllers\DemoController;
use Illuminate\Support\Facades\Route;



Route::put('/about', function () {
    return "hello about page";
});

Route::post('/demo/{name}/{age}', [DemoController::class, 'DemoAbout']);
Route::post('/form1', [DemoController::class, 'FromData']);
Route::get('/ip', [DemoController::class, 'IPAddress']);