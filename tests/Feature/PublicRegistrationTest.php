<?php

use App\Models\Event;
use App\Models\Registration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

function registrationEvent(array $attributes = []): Event
{
    return Event::query()->create(array_merge([
        'title' => 'Indonesia SaaS & Product Summit 2026',
        'slug' => 'summit-2026',
        'description' => 'Konferensi produk tahunan.',
        'location' => 'Jakarta Selatan',
        'event_date' => '2026-12-12 09:00:00',
        'quota' => 10,
        'price' => 150000,
        'payment_instructions' => "BCA 8830491205 a.n. EventHub\nQRIS ID102033491205",
        'is_active' => true,
    ], $attributes));
}

function registrationPayload(string $email, ?UploadedFile $proof = null): array
{
    return [
        'name' => 'Nadya Putri Pratama',
        'email' => $email,
        'phone' => '081234567890',
        'payment_proof' => $proof ?? UploadedFile::fake()->create('bukti.png', 120, 'image/png'),
    ];
}

it('menampilkan halaman sambutan sesuai referensi', function () {
    $this->get('/')
        ->assertOk()
        ->assertSeeText('Sistem Registrasi & Check-in Event')
        ->assertSeeText('/e/nama-event');
});

it('menampilkan detail event dan sisa kuota pada halaman registrasi', function () {
    $event = registrationEvent(['quota' => 2]);

    $this->get('/e/'.$event->slug)
        ->assertOk()
        ->assertSeeText($event->title)
        ->assertSeeText('Sisa 2 dari 2 Kuota')
        ->assertSeeText('BCA 8830491205 a.n. EventHub')
        ->assertSee('action="'.route('public.events.store', ['event' => $event->slug]).'"', false);
});

it('menyimpan pendaftaran pending ke disk privat dan mengarahkan ke konfirmasi', function () {
    Storage::fake('local');

    $event = registrationEvent();

    $response = $this->post('/e/'.$event->slug, registrationPayload('Nadya@Example.com'));

    $response->assertRedirect(route('public.events.confirmation', ['event' => $event->slug]));

    $registration = Registration::query()->firstOrFail();

    expect($registration->payment_proof)->toStartWith('payment_proofs/');
    expect(Storage::disk('local')->exists($registration->payment_proof))->toBeTrue();

    $this->assertDatabaseHas('registrations', [
        'id' => $registration->id,
        'event_id' => $event->id,
        'name' => 'Nadya Putri Pratama',
        'email' => 'nadya@example.com',
        'payment_status' => 'pending',
        'status' => 'pending',
        'ticket_code' => null,
    ]);

    $this->get(route('public.events.confirmation', ['event' => $event->slug]))
        ->assertOk()
        ->assertSeeText('Nadya Putri Pratama')
        ->assertSeeText('nadya@example.com');
});

it('mengizinkan pendaftaran ulang dengan email yang sebelumnya ditolak', function () {
    Storage::fake('local');

    $event = registrationEvent();

    Registration::query()->create([
        'event_id' => $event->id,
        'name' => 'Pendaftaran Lama',
        'email' => 'nadya@example.com',
        'phone' => '081234567890',
        'payment_proof' => 'payment_proofs/lama.png',
        'payment_status' => 'rejected',
        'status' => 'cancelled',
    ]);

    $this->post('/e/'.$event->slug, registrationPayload('nadya@example.com'))
        ->assertRedirect(route('public.events.confirmation', ['event' => $event->slug]));

    expect(Registration::query()->count())->toBe(2);
});

it('menolak email yang sudah memiliki pendaftaran aktif pada event yang sama', function () {
    Storage::fake('local');

    $event = registrationEvent();

    Registration::query()->create([
        'event_id' => $event->id,
        'name' => 'Pendaftaran Aktif',
        'email' => 'nadya@example.com',
        'phone' => '081234567890',
        'payment_proof' => 'payment_proofs/aktif.png',
        'payment_status' => 'pending',
        'status' => 'pending',
    ]);

    $this->post('/e/'.$event->slug, registrationPayload('NADYA@example.com'))
        ->assertSessionHasErrors('email');

    expect(Registration::query()->count())->toBe(1);
    expect(Storage::disk('local')->allFiles('payment_proofs'))->toBe([]);
});

it('menolak pendaftaran ketika kuota aktif sudah penuh', function () {
    Storage::fake('local');

    $event = registrationEvent(['quota' => 1]);

    Registration::query()->create([
        'event_id' => $event->id,
        'name' => 'Peserta Pertama',
        'email' => 'pertama@example.com',
        'phone' => '081234567890',
        'payment_proof' => 'payment_proofs/pertama.png',
        'payment_status' => 'approved',
        'status' => 'registered',
    ]);

    $this->post('/e/'.$event->slug, registrationPayload('kedua@example.com'))
        ->assertSessionHasErrors('quota');

    expect(Registration::query()->count())->toBe(1);
    expect(Storage::disk('local')->allFiles('payment_proofs'))->toBe([]);
});

it('memvalidasi format dan ukuran bukti pembayaran', function () {
    Storage::fake('local');

    $event = registrationEvent();

    $this->post('/e/'.$event->slug, registrationPayload(
        'nadya@example.com',
        UploadedFile::fake()->create('bukti.txt', 120, 'text/plain'),
    ))->assertSessionHasErrors('payment_proof');

    $this->post('/e/'.$event->slug, registrationPayload(
        'lain@example.com',
        UploadedFile::fake()->create('bukti.png', 3000, 'image/png'),
    ))->assertSessionHasErrors('payment_proof');

    expect(Registration::query()->count())->toBe(0);
});

it('menolak akses dan pendaftaran pada event nonaktif', function () {
    Storage::fake('local');

    $event = registrationEvent(['is_active' => false]);

    $this->get('/e/'.$event->slug)->assertNotFound();

    $this->post('/e/'.$event->slug, registrationPayload('nadya@example.com'))
        ->assertSessionHasErrors('event');

    expect(Registration::query()->count())->toBe(0);
});

it('membatasi jumlah percobaan registrasi per alamat IP', function () {
    Storage::fake('local');

    $event = registrationEvent(['quota' => 10]);

    foreach (range(1, 5) as $index) {
        $this->post('/e/'.$event->slug, registrationPayload('peserta'.$index.'@example.com'))
            ->assertRedirect();
    }

    $this->post('/e/'.$event->slug, registrationPayload('keenam@example.com'))
        ->assertStatus(429);
});
