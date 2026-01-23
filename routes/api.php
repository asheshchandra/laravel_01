<?php

use App\Http\Controllers\DemoController;

Route::put('/hello', function (){
    return "hello api page";
});

Route::post('/hello/{name}/{age}', [DemoController::class, 'DemoAbout']);
Route::post('/from', [DemoController::class, 'FromData']);
Route::get('/ipaddress', [DemoController::class, 'IPAddress']);