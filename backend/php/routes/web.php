<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


use Illuminate\Support\Facades\Mail;
use App\Mail\UserRegisteredMail;

Route::get('/test-mail', function () {
    $userName = "Test User";
    $userMobile = "9999999999";

    Mail::to('sonumewada250@gmail.com')->send(
        new UserRegisteredMail($userName, $userMobile)
    );

    return "✅ Test mail sent successfully!";
});
