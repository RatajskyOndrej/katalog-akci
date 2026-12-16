<?php

use App\Http\Controllers\EventController;
use App\Http\Controllers\RegistrationController;
use Illuminate\Support\Facades\Route;

// Veřejný katalog.
Route::redirect('/', '/events');

// Samostatný školní přehled pro správu všech akcí (i neveřejných).
Route::get('/admin/events', [EventController::class, 'manage'])->name('admin.events.index');

// Standardní resource routy: index, create, store, show, edit, update, destroy.
Route::resource('events', EventController::class);

// Z detailu akce je možné uložit registraci.
Route::post('/events/{event}/registrations', [RegistrationController::class, 'store'])
    ->name('registrations.store');
