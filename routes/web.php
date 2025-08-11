<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index'); // ini akan cari resources/views/index.blade.php
});


