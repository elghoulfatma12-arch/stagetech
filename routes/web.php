<?php

use App\Http\Controllers\DashboardController;

use App\Http\Controllers\EventController;
use App\Http\Controllers\OrganisateurController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\ReservationController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');


Route::middleware(['auth'])->group(function(){
    Route::get('/dashboard', [DashboardController::class,'index'])->name('dashboard');
    Route::get('/participant/dashboard', [DashboardController::class, 'index'])->name('participant.dashboard');
});



Route::get('/', [EventController::class,'index'])->name('events.index');

Route::middleware(['auth','role:organisateur'])->group(function(){
    Route::resource('events', EventController::class);
    Route::get('/events/{event}/reservations', [ReservationController::class,'manage'])->name('events.reservations');
    Route::patch('/reservations/{reservation}', [ReservationController::class,'updateStatus'])->name('reservations.update');
});

Route::middleware(['auth','role:participant'])->group(function(){
    // Explorer
    Route::get('/participant/events', [EventController::class,'participantIndex'])->name('participant.events');

    // Voir (الحجوزات)
    Route::get('/participant/reservations', [ReservationController::class,'participantReservations'])->name('participant.reservations');

    // Réserver
    Route::post('/participant/events/{event}/reserve', [ReservationController::class,'store'])->name('participant.events.reserve');

    // Annuler التسجيل
    Route::delete('/participant/events/{event}/unregister', [RegistrationController::class,'destroy'])->name('participant.events.unregister');

    // تفاصيل الحدث للمشارك
    Route::get('/participant/events/{event}', [EventController::class, 'showParticipant'])->name('participant.events.show');
});




    // Events CRUD (Organisateur)
    Route::resource('events', EventController::class);

    // Participant events list + search
    Route::get('/participant/events', [EventController::class,'participantIndex'])->name('participant.events');

    // Participant reservations
    Route::post('/events/{event}/reserve', [ReservationController::class,'store'])->name('events.reserve');
        Route::delete('/participant/events/{event}/unregister', [RegistrationController::class,'destroy'])->name('participant.events.unregister');

    Route::get('/participant/events/{event}', [EventController::class, 'showParticipant'])->name('participant.events.show');

    // Organisateur gestion des demandes
    Route::get('/events/{event}/reservations', [ReservationController::class,'manage'])->name('events.reservations');
    Route::patch('/reservations/{reservation}', [ReservationController::class,'updateStatus'])->name('reservations.update');

    // عرض صفحة المنظم مع أحداثه
Route::get('/organisateur/{organisateur}', [OrganisateurController::class, 'show'])->name('organisateur.show');

// إنشاء حدث
Route::post('/events', [EventController::class, 'store'])->name('events.store');




