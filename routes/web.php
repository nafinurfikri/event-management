<?php

use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\ScannerLinkController;
use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/login', [LoginController::class, 'create'])
    ->middleware('guest')
    ->name('login');

Route::post('/login', [LoginController::class, 'store'])
    ->middleware('guest')
    ->name('login.store');

Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

Route::middleware('auth')->prefix('admin')->group(function (): void {
    Route::redirect('/', '/admin/events');

    Route::patch('events/{event}/toggle', [EventController::class, 'toggle'])
        ->name('admin.events.toggle');

    Route::resource('events', EventController::class)
        ->except('show')
        ->names('admin.events');

    Route::get('scanner-links', [ScannerLinkController::class, 'index'])
        ->name('admin.scanner-links.index');
    Route::post('scanner-links', [ScannerLinkController::class, 'store'])
        ->name('admin.scanner-links.store');
    Route::patch('scanner-links/{scannerLink}/toggle', [ScannerLinkController::class, 'toggle'])
        ->name('admin.scanner-links.toggle');
    Route::delete('scanner-links/{scannerLink}', [ScannerLinkController::class, 'destroy'])
        ->name('admin.scanner-links.destroy');
});
