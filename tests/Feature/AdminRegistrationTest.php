<?php

use App\Mail\RegistrationApprovedMail;
use App\Mail\RegistrationRejectedMail;
use App\Models\Admin;
use App\Models\Event;
use App\Models\Registration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    Storage::fake('local');
    $this->admin = Admin::query()->create([
        'name' => 'Admin Test',
        'email' => 'admin-test@example.com',
        'password' => bcrypt('password'),
    ]);
    $this->event = Event::query()->create([
        'title' => 'Workshop Laravel',
        'location' => 'Bandung',
        'event_date' => now()->addDays(7),
        'quota' => 50,
        'price' => 150000,
    ]);
});

function pendingRegistration(Event $event): Registration
{
    Storage::disk('local')->put('payment_proofs/proof.png', 'dummy');

    return $event->registrations()->create([
        'name' => 'Nadya Putri',
        'email' => 'nadya@example.com',
        'phone' => '081234567890',
        'payment_proof' => 'payment_proofs/proof.png',
        'payment_status' => 'pending',
        'status' => 'pending',
    ]);
}

test('admin can view the proof from private storage', function () {
    $registration = pendingRegistration($this->event);

    $this->actingAs($this->admin, 'web')
        ->get(route('admin.registrations.proof', $registration))
        ->assertOk();
});

test('guests cannot view the proof', function () {
    $registration = pendingRegistration($this->event);

    $this->get(route('admin.registrations.proof', $registration))
        ->assertRedirect(route('login'));
});

test('approving generates a ticket, sends a QR email, and prevents a second approval', function () {
    Mail::fake();
    $registration = pendingRegistration($this->event);

    $this->actingAs($this->admin, 'web')
        ->post(route('admin.registrations.approve', $registration))
        ->assertRedirect();

    $registration->refresh();

    expect($registration->payment_status)->toBe('approved')
        ->and($registration->status)->toBe('registered')
        ->and($registration->ticket_code)->toHaveLength(12)
        ->and($registration->verified_by)->toBe($this->admin->id)
        ->and($registration->email_sent_at)->not->toBeNull();

    Mail::assertSent(RegistrationApprovedMail::class, 1);
    Mail::assertSent(RegistrationApprovedMail::class, function (RegistrationApprovedMail $mail): bool {
        return str_starts_with($mail->qrCode, "\x89PNG");
    });

    $mail = new RegistrationApprovedMail($registration, 'fake-qr-png');
    expect($mail->render())->toContain('data:image/png;base64,');

    $this->actingAs($this->admin, 'web')
        ->from(route('admin.registrations.index'))
        ->post(route('admin.registrations.approve', $registration))
        ->assertSessionHasErrors('registration');
});

test('rejecting stores the reason and sends a rejection email without a QR code', function () {
    Mail::fake();
    $registration = pendingRegistration($this->event);

    $this->actingAs($this->admin, 'web')
        ->post(route('admin.registrations.reject', $registration), [
            'rejection_reason' => 'Nominal transfer kurang.',
        ])
        ->assertRedirect();

    $registration->refresh();

    expect($registration->payment_status)->toBe('rejected')
        ->and($registration->status)->toBe('cancelled')
        ->and($registration->rejection_reason)->toBe('Nominal transfer kurang.')
        ->and($registration->email_sent_at)->not->toBeNull();

    Mail::assertSent(RegistrationRejectedMail::class, 1);

    $mail = new RegistrationRejectedMail($registration);
    expect($mail->render())->not->toContain('data:image/png;base64,');
});

test('registration index shows the scoped KPI counts', function () {
    pendingRegistration($this->event);

    $this->actingAs($this->admin, 'web')
        ->get(route('admin.registrations.index', ['event_id' => $this->event->id]))
        ->assertOk()
        ->assertSee('Menunggu Verifikasi')
        ->assertSee('Nadya Putri');
});
