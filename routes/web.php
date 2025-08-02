<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PhotoController;
use App\Http\Controllers\AlbumController;
use App\Http\Controllers\HomeController;

// Route::get('/', function () {
//     return view('index');
// });

// Route::get('/album', function () {
//     return view('album');
// });

// Route::get('/process', function () {
//     return view('process');
// });


Route::resources([
    '/'=> HomeController::class,
    'album'=> PhotoController::class,
    'create'=> AlbumController::class,
    
]);


// Route::get('/create', AlbumController::class);
