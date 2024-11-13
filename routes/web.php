<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\GamesController;
use App\Http\Controllers\HomeController;
use App\Http\Middleware\AllRoleMiddleware;
use App\Http\Middleware\isCommunityManagers;

// Home page
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/evaluation-profile', [HomeController::class, 'evaluationProfile'])->name('evaluation-profile');
Route::get('/information/{id}', [HomeController::class, 'informationPage'])->name('information-page');
Route::post('/information/{id}', [HomeController::class, 'submitInformationPage'])->name('information-page.submit');

// games
Route::get('/game', [GamesController::class, 'index'])->name('dashboard-game');
Route::get('/game/join', [GamesController::class, 'join'])->name('dashboard-game-join');
// users
Route::get('/user/profile', [UserController::class, 'profile'])->name('dashboard-user-profile');


// Authentication Routes (Guest only)
Route::middleware('guest')->group(function () {
    Route::get('/sign-in', [AuthController::class, 'sign_in'])->name('sign-in');
    Route::post('/sign-in', [AuthController::class, 'login'])->name('login');
    Route::get('/sign-up/sport-enthusiast', [AuthController::class, 'registSportEnthusiast'])->name('registSportEnthusiast');
    Route::post('/sign-up/sport-enthusiast', [AuthController::class, 'registerSportEnthusiast'])->name('registerSportEnthusiast');
    Route::get('/sign-up/sport-organization', [AuthController::class, 'registSportOrganization'])->name('registSportOrganization');
    Route::post('/sign-up/sport-organization', [AuthController::class, 'registerSportOrganization'])->name('registerSportOrganization');
});


// Logout (Accessible for logged-in users)
Route::get('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');


// Routes for authenticated users
Route::middleware('auth')->group(function () {

    // Access for Community Managers
    Route::middleware(isCommunityManagers::class)->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        // user
        Route::get('/user', [UserController::class, 'index'])->name('user');
        Route::get('/user/verify/{id}', [UserController::class, 'verifyUser'])->name('verify-user');
        Route::post('/user/verify/{userId}', [UserController::class, 'updateVerificationStatus'])->name('update-verification-status');

        // event
        Route::get('/event', [EventController::class, 'eventVerify'])->name('event-verify-view');
        Route::get('/event/verify/{id}', [EventController::class, 'eventVerifyDetail'])->name('event-verify-detail');
    });

<<<<<<< HEAD
=======
    Route::middleware(isSportOrganizers::class)->group(function () {
        Route::get('/dash/event', [EventController::class, 'index'])->name('dashboard-event');

        // Add Sport 
        Route::get('/dash/event/add/sport', [EventController::class, 'addSport'])->name('dashboard-event-add-sport');
        Route::post('/dash/event/add/sport', [EventController::class, 'addSport'])->name('dashboard-event-add-sport.post');

        // Add Map
        Route::get('/dash/event/add/map', [EventController::class, 'addMap'])->name('dashboard-event-add-map');
        Route::post('/dash/event/add/map', [EventController::class, 'addMap'])->name('dashboard-event-add-map.post');

        // Add Event
        Route::get('/dash/event/add', [EventController::class, 'addEvent'])->name('dashboard-event-add');
        Route::post('/dash/event/add', [EventController::class, 'storeEvent'])->name('dashboard-event-add.post');

        // Evaluation Event
        Route::get('/evaluation-event', [EventController::class, 'evaluationEvent'])->name('evaluation-event');


        Route::get('/dash/event/detail/{id}', [EventController::class, 'detail'])->name('dashboard-event-detail');
        Route::get('/dash/event/participant', [EventController::class, 'participants'])->name('dashboard-event-participant');
    });

>>>>>>> 2fcd3bbdcb3a34cc1eba3125162cc5aab175f047
    // Access for All Role
    Route::middleware(AllRoleMiddleware::class)->group(function () {
        Route::get('/dash/event', [EventController::class, 'index'])->name('dashboard-event');
        Route::get('/dash/event/detail/{id}', [EventController::class, 'detail'])->name('dashboard-event-detail');
        Route::get('/dash/event/participant', [EventController::class, 'participants'])->name('dashboard-event-participant');
        Route::get('/dash/event/add', [EventController::class, 'addEvent'])->name('dashboard-event-add');
        Route::get('/dash/event/add/sport', [EventController::class, 'addSport'])->name('dashboard-event-add-sport');
        Route::get('/dash/event/add/map', [EventController::class, 'addMap'])->name('dashboard-event-add-map');
    });

    // Routes accessible by all authenticated users
    Route::get('/home', [HomeController::class, 'index']);
});
