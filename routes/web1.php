<?php

use Illuminate\Support\Facades\Route;
Use \App\Http\Controllers\CategorieController;




 use App\Http\Controllers\UserController;
 Route::get('/user', function () {
    return view('/user/index');
});

 Route::resource('users', UserController::class);
