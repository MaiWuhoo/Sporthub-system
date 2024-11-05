<?php

use PharIo\Manifest\Author;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\HomeController;
use App\Http\Middleware\isAdmin;


// home page
Route::get('/', [HomeController::class, 'index'])->name('home');

// auth
Route::get('/sign-in', [AuthController::class, 'signIn'])->name('login');
Route::post('/sign-in', [AuthController::class, 'login'])->name('sign.in');

Route::get('/sign-up/sport-enthusiast', [HomeController::class, 'registSportEnthusiast'])->name('registSportEnthusiast');
Route::post('/sign-up/sport-enthusiast', [AuthController::class, 'registerSportEnthusiast'])->name('registerSportEnthusiast');

Route::get('/sign-up/sport-organization', [HomeController::class, 'registSportOrganization'])->name('registSportOrganization');
Route::post('/sign-up/sport-organization', [AuthController::class, 'registerSportOrganization'])->name('registerSportOrganization');

// Route::get('/register', [AuthController::class, 'register'])->name('register');
// Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// events sementara untuk slicing ui
Route::get('/dash/events/detail/{id}', [EventController::class, 'detail'])->name('dashboard-event-detail');
Route::get('/dash/events/participant', [EventController::class, 'participants'])->name('dashboard-event-participant');
Route::get('/dash/events/add/sport', [EventController::class, 'addSport'])->name('dashboard-event-add-sport');

// Akses untuk yang sudah login
Route::middleware('auth')->group(function () {

    // Akses untuk Admin
    Route::middleware(isAdmin::class)->group(function () {});

    Route::middleware('auth')->get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::get('/user', [UserController::class, 'index'])->name('user');

    // events
    Route::get('/dash/events', [EventController::class, 'index'])->name('dashboard-event');
});
