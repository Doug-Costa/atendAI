<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Dashboard Professional Routes
    Route::prefix('dashboard')->name('dashboard.')->group(function () {
        Route::get('/profile', [\App\Http\Controllers\Dashboard\ProfileController::class, 'edit'])->name('profile');
        Route::post('/profile', [\App\Http\Controllers\Dashboard\ProfileController::class, 'update'])->name('profile.update');
        
        Route::get('/personality', [\App\Http\Controllers\Dashboard\PersonalityController::class, 'edit'])->name('personality');
        Route::post('/personality', [\App\Http\Controllers\Dashboard\PersonalityController::class, 'update'])->name('personality.update');
        
        Route::get('/agenda', [\App\Http\Controllers\Dashboard\AgendaController::class, 'index'])->name('agenda');
        Route::post('/agenda/{id}/status', [\App\Http\Controllers\Dashboard\AgendaController::class, 'updateStatus'])->name('agenda.status');
        
        Route::get('/availability', [\App\Http\Controllers\Dashboard\AvailabilitySlotsController::class, 'index'])->name('availability');
        Route::post('/availability', [\App\Http\Controllers\Dashboard\AvailabilitySlotsController::class, 'store'])->name('availability.store');
        Route::put('/availability/{id}', [\App\Http\Controllers\Dashboard\AvailabilitySlotsController::class, 'update'])->name('availability.update');
        Route::delete('/availability/{id}', [\App\Http\Controllers\Dashboard\AvailabilitySlotsController::class, 'destroy'])->name('availability.destroy');
        
        Route::get('/contacts', [\App\Http\Controllers\Dashboard\ContactsController::class, 'index'])->name('contacts');
        Route::get('/contacts/{id}', [\App\Http\Controllers\Dashboard\ContactsController::class, 'show'])->name('contacts.show');
        
        Route::get('/financial', [\App\Http\Controllers\Dashboard\FinancialController::class, 'index'])->name('financial');
    });
});

use App\Http\Controllers\Webhook\WhatsAppController;

Route::post('/webhook/whatsapp', [WhatsAppController::class, 'handle']);

require __DIR__.'/auth.php';
