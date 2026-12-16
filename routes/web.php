<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

foreach (glob(__DIR__.'/modules/*.php') ?: [] as $moduleRouteFile) {
    require $moduleRouteFile;
}
