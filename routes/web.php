<?php

use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\RegistrationController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\ScannerLinkController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\PublicEventController;
use App\Http\Controllers\ScannerController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('public.welcome');
})->name('home');

Route::get('/e/{event:slug}', [PublicEventController::class, 'show'])
    ->name('public.events.show');

Route::post('/e/{event:slug}', [PublicEventController::class, 'store'])
    ->middleware('throttle:registration')
    ->name('public.events.store');

Route::get('/e/{event:slug}/confirmation', [PublicEventController::class, 'confirmation'])
    ->name('public.events.confirmation');

Route::get('/scan/{token_hash}', [ScannerController::class, 'show'])
    ->name('scan.show');

Route::post('/scan/{token_hash}/verify', [ScannerController::class, 'verify'])
    ->middleware('throttle:scan')
    ->name('scan.verify');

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

    Route::get('registrations', [RegistrationController::class, 'index'])
        ->name('admin.registrations.index');
    Route::get('registrations/{registration}/proof', [RegistrationController::class, 'proof'])
        ->name('admin.registrations.proof');
    Route::post('registrations/{registration}/approve', [RegistrationController::class, 'approve'])
        ->name('admin.registrations.approve');
    Route::post('registrations/{registration}/reject', [RegistrationController::class, 'reject'])
        ->name('admin.registrations.reject');

    Route::get('scanner-links', [ScannerLinkController::class, 'index'])
        ->name('admin.scanner-links.index');
    Route::post('scanner-links', [ScannerLinkController::class, 'store'])
        ->name('admin.scanner-links.store');
    Route::patch('scanner-links/{scannerLink}/toggle', [ScannerLinkController::class, 'toggle'])
        ->name('admin.scanner-links.toggle');
    Route::delete('scanner-links/{scannerLink}', [ScannerLinkController::class, 'destroy'])
        ->name('admin.scanner-links.destroy');

    Route::get('reports', [ReportController::class, 'index'])
        ->name('admin.reports.index');
    Route::get('reports/export', [ReportController::class, 'export'])
        ->name('admin.reports.export');
});
