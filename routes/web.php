<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\BaseController;
use App\Http\Controllers\CreatePostController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use Illuminate\Support\Facades\Route;

/*
Route::get("/register", [RegisterController::class, "render"])
    ->name("register");

Route::post("/register", [RegisterController::class, "register"]);

Route::get("/login", [LoginController::class, "render"])
    ->name("login");

Route::post("/login", [LoginController::class, "login"]);

Route::middleware("auth")->group(function () {

    Route::post('/logout', [LoginController::class, 'logout'])
        ->name('logout');

    Route::get("/", [ArticleController::class, "index"])
        ->name("index");
});
*/

Route::get("/fake", function () {
    $faker = fake("ru_RU");
    
    $result = [
        "name" => $faker->name,
        "phone" => $faker->phoneNumber,
        "email"=> $faker->safeEmail,
        "job" => $faker->jobTitle(),
        "city" => $faker->city,
        "street" => $faker->streetAddress()
    ];

    return dd($result);
});
