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
// Hanya user yang belum login yang dapat mengakses halaman login
Route::middleware('guest')->group(function () {
    Route::get('/sign-in', [AuthController::class, 'sign_in'])->name('sign-in');
    Route::post('/sign-in', [AuthController::class, 'login'])->name('login');
});

Route::get('/sign-up/sport-enthusiast', [HomeController::class, 'registSportEnthusiast'])->name('registSportEnthusiast');
Route::post('/sign-up/sport-enthusiast', [AuthController::class, 'registerSportEnthusiast'])->name('registerSportEnthusiast');
Route::get('/sign-up/sport-organization', [HomeController::class, 'registSportOrganization'])->name('registSportOrganization');
Route::post('/sign-up/sport-organization', [AuthController::class, 'registerSportOrganization'])->name('registerSportOrganization');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// events sementara untuk slicing ui
Route::get('/dash/events/detail/{id}', [EventController::class, 'detail'])->name('dashboard-event-detail');
Route::get('/dash/events/participant', [EventController::class, 'participants'])->name('dashboard-event-participant');
Route::get('/dash/events/add', [EventController::class, 'addEvent'])->name('dashboard-event-add');
Route::get('/dash/events/add/sport', [EventController::class, 'addSport'])->name('dashboard-event-add-sport');
Route::get('/dash/events/add/map', [EventController::class, 'addMap'])->name('dashboard-event-add-map');


// Akses untuk yang sudah login
Route::middleware('auth')->group(function () {

    // Akses untuk Admin
    // Route::middleware(isAdmin::class)->group(function () {});

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::get('/user', [UserController::class, 'index'])->name('user');

    // events
    Route::get('/dash/events', [EventController::class, 'index'])->name('dashboard-event');
});
