<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClientController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ClientController::class, "home"])->name("home");
Route::get('/majors', [ClientController::class, "majors"])->name("majors");
Route::get('/doctors', [ClientController::class, "doctors"])->name("doctors");
Route::get('/contacts', [ClientController::class, "contacts"])->name("contacts");
Route::get('/doctors/book_appointment/{doctor}', [ClientController::class, "bookAppointment"])->name("book_appointment");

Route::prefix("/auth")->name("auth.")->group(function () {
    Route::get('/login', [AuthController::class, "login"])->name("login");
    Route::post('/login', [AuthController::class, "submitLogin"])->name("submit.login");
    Route::get('/register', [AuthController::class, "register"])->name("register");
    Route::get('/logout', [AuthController::class, "logout"])->name("logout");
    Route::post('/register', [AuthController::class, "submitRegister"])->name("submit.register");
});

Route::prefix("/admin")->name("admin.")->group(function () {
    // هنا الاسم سيكون تلقائياً admin.home
    Route::view('/home', 'admin.pages.dashboard')->name("home");
});
// Route::get('/majors', function () {
//     return view('client.pages.majors');
// })->name("majors");
// Route::get('/doctors', function () {
//     return view('client.pages.doctors');
// })->name("doctors");
// Route::get('/book_appointment/{doctor_id?}', function () {
//     return view('client.pages.book_appointment');
// })->name("book_appointment");
// Route::prefix("/auth")->name("auth.")->group(function () {
//     Route::get('/login', function () {
//         return view("client.pages.auth.login");
//     })->name("login");
//     Route::get('/register', function () {
//         return view("client.pages.auth.register");
//     })->name("register");
// });
