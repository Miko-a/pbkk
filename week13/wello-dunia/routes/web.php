<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});



Route::get('/wello{namamu?}', function(string $namamu = kawan) {
    return 'Hallo bro, ' . $namamu. ' . Lagi belajar Laravel ya? ga rumit kok.';
});

Route::get('/wello{namamu?}', function(string $namamu = kawan) {
    return 'Hallo bro, ' . $namamu. ' . Lagi belajar Laravel ya? ga rumit kok.';
});

Route::get('/hello-keren/{namamu?}', function(string $namamu = kawan) {
    return view('nyariinyh', ['namamu' => $namamu]);
});