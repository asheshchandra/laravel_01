<?php

use App\Http\Controllers\BinaryController;
use App\Http\Controllers\DemoController;
use App\Http\Controllers\FormatController;
use App\Http\Controllers\IpaddressController;
use App\Http\Controllers\ResponseController;
use App\Http\Controllers\CookieController;
use App\Http\Controllers\HeaderController;
use Illuminate\Support\Facades\Route;



Route::put('/about', function () {
    return "hello about page";
});

// Route::post('/demo/{name}/{age}', [DemoController::class, 'DemoAbout']);
// Route::post('/form1', [DemoController::class, 'FromData']);
// Route::post('/id', [IpaddressController::class, 'IPAddress']);
// Route::post('/content', [IpaddressController::class, 'ContentNegotiation']);
// Route::post('/cookie', [IpaddressController::class, 'Cookies']);
// Route::post('/for', [FormatController::class, 'Format']);
// Route::post('/for', [FormatController::class, 'Response']);
// Route::post('/res1', [ResponseController::class, 'Response1']);
// Route::get('/res2', [ResponseController::class, 'Response2']);
// Route::get('/file', [BinaryController::class, 'FileBinary']);
// Route::get('/download', [BinaryController::class, 'DownloadFile']);
// Route::get('/hello', [CookieController::class, 'Cookies']);
Route::get('/header', [HeaderController::class, 'Headers']);