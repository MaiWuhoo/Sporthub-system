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
use App\Http\Middleware\isSportOrganizers;
use Laravel\Socialite\Facades\Socialite;

// Home page
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/evaluation-profile', [HomeController::class, 'evaluationProfile'])->name('evaluation-profile');
Route::get('/information/{id}', [HomeController::class, 'informationPage'])->name('information-page');
Route::post('/information/{id}', [HomeController::class, 'submitInformationPage'])->name('information-page.submit');

Route::get('/about-us', [HomeController::class, 'aboutPage'])->name('about-us');
Route::get('/contact-us', [HomeController::class, 'contactPage'])->name('contact-us');
Route::get('/faq', [HomeController::class, 'faqPage'])->name('faq');
Route::get('/help-center', [HomeController::class, 'helpPage'])->name('help-center');
Route::get('/terms', [HomeController::class, 'termsPage'])->name('terms');
Route::get('/privacy', [HomeController::class, 'privacyPage'])->name('privacy');

// Authentication Routes (Guest only)
Route::middleware('guest')->group(function () {
    // manager login
    Route::get('/manager/sign-in', [AuthController::class, 'sign_in_manager'])->name('sign-in-manager');
    Route::post('/manager/sign-in', [AuthController::class, 'login_manager'])->name('login-manager');

    Route::get('/sign-in', [AuthController::class, 'sign_in'])->name('sign-in');
    Route::post('/sign-in', [AuthController::class, 'login'])->name('login');
    Route::get('/sign-up/sport-enthusiast', [AuthController::class, 'registSportEnthusiast'])->name('registSportEnthusiast');
    Route::post('/sign-up/sport-enthusiast', [AuthController::class, 'registerSportEnthusiast'])->name('registerSportEnthusiast');
    Route::get('/sign-up/sport-organization', [AuthController::class, 'registSportOrganization'])->name('registSportOrganization');
    Route::post('/sign-up/sport-organization', [AuthController::class, 'registerSportOrganization'])->name('registerSportOrganization');
});


// Logout (Accessible for logged-in users)
Route::get('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// auth google
Route::get('/auth/google', [AuthController::class, 'googleAuth'])->name('google.login');
Route::get('/auth/google/callback', [AuthController::class, 'googleAuthCallBack'])->name('google.callback');

// facebook google
Route::get('/auth/facebook', [AuthController::class, 'facebookAuth'])->name('facebook.login');
Route::get('/auth/facebook/callback', [AuthController::class, 'facebookAuthCallBack'])->name('facebook.callback');

// forgot password
Route::post('/send-email/forgot-password', [AuthController::class, 'sendEmailForgotPass'])->name('email.forgotpass');
Route::get('/forgot-password', [AuthController::class, 'forgot_pass'])->name('forgotpass');
Route::get('/reset-password/{code}', [AuthController::class, 'resetPassword'])->name('resetpass');
Route::post('/reset-password', [AuthController::class, 'resetPasswordHandler'])->name('reset-pass');


// Routes for authenticated users
Route::middleware('auth')->group(function () {

    // Access for Community Managers
    Route::middleware(isCommunityManagers::class)->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        // user
        Route::get('/user', [UserController::class, 'index'])->name('user');
        Route::get('/user/verify/{id}', [UserController::class, 'verifyUser'])->name('verify-user');
        Route::post('/user/verify/{userId}', [UserController::class, 'updateVerificationStatus'])->name('update-verification-status');

        // event verify
        Route::get('/event', [EventController::class, 'eventVerify'])->name('event-verify-view');
        Route::get('/event/verify/{id}', [EventController::class, 'eventVerifyDetail'])->name('event-verify-detail');
        Route::post('/event/verify/{id}', [EventController::class, 'updateEventVerifyStatus'])->name('event-verify-update');

        Route::get('/dashboard/chart-data', [DashboardController::class, 'getChartData']);

        // comunity profile
        Route::get('/manager/profile', [UserController::class, 'profileManager'])->name('manager-profile');
        Route::post('/manager/save-profile-manager/{id}', [UserController::class, 'saveProfileManager'])->name('save-profile-manager');

        Route::get('/manager/edit-password', [UserController::class, 'editPasswordManager'])->name('manager-edit-password');
        // Route::post('/manager/update-password/{id}', [UserController::class, 'updatePasswordManager'])->name('manager-update-password');
    });


    // Access for sport_oraganizer
    Route::middleware(isSportOrganizers::class)->group(function () {
        Route::get('/dash/event', [EventController::class, 'index'])->name('view-event');

        // Add Sport
        Route::get('/dash/event/add/sport', [EventController::class, 'addSport'])->name('dashboard-event-add-sport');
        Route::post('/dash/event/add/sport', [EventController::class, 'addSport'])->name('dashboard-event-add-sport.post');

        // Add Map
        Route::get('/dash/event/add/map', [EventController::class, 'addMap'])->name('dashboard-event-add-map');
        Route::post('/dash/event/add/map', [EventController::class, 'addMap'])->name('dashboard-event-add-map.post');

        // Add Event
        Route::get('/dash/event/add', [EventController::class, 'addEvent'])->name('event-add');
        Route::post('/dash/event/add', [EventController::class, 'storeEvent'])->name('dashboard-event-add.post');

        // Evaluation Event
        Route::get('/evaluation-event', [EventController::class, 'evaluationEvent'])->name('evaluation-event');

        // View edit Event 
        Route::get('/dash/event/edit/{id}', [EventController::class, 'editEvent'])->name('dashboard-event-edit');
        Route::post('/dash/event/edit/{id}', [EventController::class, 'updateEvent'])->name('dashboard-event-edit.post');

        // Participants Event
        Route::get('/dash/event/participant/{id}', [EventController::class, 'participants'])->name('dashboard-event-participant');

        // Check verify event
        Route::get('/dash/event/status', [EventController::class, 'checkEventVerificationStatus'])->name('check-event-status');

        // Soft delete
        Route::post('/event/soft-delete/{id}', [EventController::class, 'softDeleteEvent'])->name('soft.delete');
    });

    // Access for All Role
    Route::middleware(AllRoleMiddleware::class)->group(function () {
        Route::get('/dash', [HomeController::class, 'homeDash'])->name('homeDash');
        // users
        Route::get('/user/profile', [UserController::class, 'profile'])->name('dashboard-user-profile');
        Route::get('/user/myprofile', [UserController::class, 'myProfile'])->name('dashboard-user-myprofile');
        Route::get('/user/edit-password', [UserController::class, 'editPassword'])->name('dashboard-user-edit-password');
        Route::post('/user/edit-password/{id}', [UserController::class, 'updatePassword'])->name('update-password');

        Route::post('/user/save-profile-enthusiast/{id}', [UserController::class, 'saveProfileEnthusiast'])->name('save-profile-enthusiast');

        Route::post('/user/save-profile/{id}', [UserController::class, 'saveProfileOrganizer'])->name('save-profile-organizer');

        // View detail Event 
        Route::get('/dash/event/detail/{id}', [EventController::class, 'detail'])->name('dashboard-event-detail');

        // games
        Route::get('/game', [GamesController::class, 'index'])->name('dashboard-game');

        // join games/events
        Route::post('/game/join/participant/{eventId}', [GamesController::class, 'joinGame'])->name('join-game.post');

        // Success page join game
        // Route::get('/game/success-join', [GamesController::class, 'successJoin'])->name('success-join');
        Route::get('/game/success-join', [EventController::class, 'success'])->name('success-join');

        Route::post('/checkout/{event}', [EventController::class, 'checkout'])->name('checkout');

        // Load More
        // Route::get('/events/load-more', [EventController::class, 'loadMoreEvents'])->name('events.load-more');

    });

    // Routes accessible by all authenticated users
    //--

});
