<?php

use App\Models\CheckinLog;
use App\Models\Event;
use App\Models\Registration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->event = Event::query()->create([
        'title' => 'Seminar Check-in',
        'location' => 'Bandung',
        'event_date' => now()->addDay(),
        'quota' => 50,
    ]);
    $this->scannerLink = $this->event->scannerLinks()->create([
        'label' => 'Gate A',
        'token_hash' => Str::random(40),
    ]);
});

function scannerRegistration(Event $event, string $name, string $ticketCode, string $status = 'registered'): Registration
{
    return $event->registrations()->create([
        'name' => $name,
        'email' => Str::lower(Str::replace(' ', '.', $name)).'@example.com',
        'phone' => '0800000000',
        'payment_proof' => 'payment_proofs/proof.png',
        'payment_status' => 'approved',
        'status' => $status,
        'ticket_code' => $ticketCode,
    ]);
}

test('valid scanner link opens the mobile scanner page', function () {
    $this->get(route('scan.show', $this->scannerLink->token_hash))
        ->assertOk()
        ->assertSee('Seminar Check-in')
        ->assertSee('Gate A')
        ->assertSee('Arahkan kamera ke QR Code tiket peserta')
        ->assertSee('resources/js/scanner.js', false);
});

test('unknown inactive and expired scanner links are rejected', function () {
    $this->get('/scan/unknown-token')->assertForbidden()->assertSee('TAUTAN SCANNER TIDAK VALID');

    $this->scannerLink->update(['is_active' => false]);
    $this->get(route('scan.show', $this->scannerLink->token_hash))->assertForbidden();

    $this->scannerLink->update(['is_active' => true, 'expires_at' => now()->subMinute()]);
    $this->postJson(route('scan.verify', $this->scannerLink->token_hash), ['code' => 'ANYCODE'])
        ->assertForbidden()
        ->assertJsonPath('status', 'invalid');
});

test('invalid ticket is logged and returns a red result', function () {
    $this->postJson(route('scan.verify', $this->scannerLink->token_hash), ['code' => 'NOTFOUND'])
        ->assertOk()
        ->assertJsonPath('status', 'invalid')
        ->assertJsonPath('raw_code', 'NOTFOUND');

    expect(CheckinLog::query()->where('status', 'invalid')->where('raw_code', 'NOTFOUND')->count())->toBe(1);
});

test('valid ticket is checked in and returns a green result', function () {
    $registration = scannerRegistration($this->event, 'Nafi Fikri', 'A8F9K2M10PQR');

    $this->postJson(route('scan.verify', $this->scannerLink->token_hash), ['code' => 'a8f9k2m10pqr'])
        ->assertOk()
        ->assertJsonPath('status', 'success')
        ->assertJsonPath('name', 'Nafi Fikri')
        ->assertJsonPath('ticket_code', 'A8F9K2M10PQR')
        ->assertJsonPath('attendance.checked_in', 1);

    expect($registration->refresh()->status)->toBe('checked_in')
        ->and(CheckinLog::query()->where('status', 'success')->where('registration_id', $registration->id)->count())->toBe(1);
});

test('already used ticket returns a yellow result with the previous check-in time', function () {
    $this->freezeTime();
    $registration = scannerRegistration($this->event, 'Nafi Fikri', 'A8F9K2M10PQR', 'checked_in');
    CheckinLog::query()->create([
        'registration_id' => $registration->id,
        'scanner_link_id' => $this->scannerLink->id,
        'raw_code' => 'A8F9K2M10PQR',
        'scanned_at' => now()->subHour(),
        'status' => 'success',
    ]);

    $this->postJson(route('scan.verify', $this->scannerLink->token_hash), ['code' => 'A8F9K2M10PQR'])
        ->assertOk()
        ->assertJsonPath('status', 'duplicate')
        ->assertJsonPath('name', 'Nafi Fikri')
        ->assertJsonPath('previous_scanner_label', 'Gate A')
        ->assertJsonPath('previous_check_in_at', now()->subHour()->setTimezone('Asia/Jakarta')->format('H:i'));

    expect(CheckinLog::query()->where('registration_id', $registration->id)->where('status', 'duplicate')->count())->toBe(1)
        ->and(CheckinLog::query()->where('registration_id', $registration->id)->where('status', 'success')->count())->toBe(1);
});

test('verify endpoint requires a ticket code', function () {
    $this->postJson(route('scan.verify', $this->scannerLink->token_hash), [])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('code');
});
