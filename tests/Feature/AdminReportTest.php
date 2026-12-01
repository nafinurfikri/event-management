<?php

use App\Models\Admin;
use App\Models\CheckinLog;
use App\Models\Event;
use App\Models\Registration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->admin = Admin::query()->create([
        'name' => 'Admin Test',
        'email' => 'report-admin@example.com',
        'password' => bcrypt('password'),
    ]);
    $this->event = Event::query()->create([
        'title' => 'Laporan Workshop',
        'location' => 'Bandung',
        'event_date' => now()->addDay(),
        'quota' => 100,
    ]);
    $this->scannerLink = $this->event->scannerLinks()->create([
        'label' => 'Gate A - Utama',
        'token_hash' => Str::random(40),
    ]);
});

function reportRegistration(Event $event, string $name, string $email, string $paymentStatus, string $status, ?string $ticketCode): Registration
{
    return $event->registrations()->create([
        'name' => $name,
        'email' => $email,
        'phone' => '081234567890',
        'payment_proof' => 'payment_proofs/proof.png',
        'payment_status' => $paymentStatus,
        'status' => $status,
        'ticket_code' => $ticketCode,
    ]);
}

beforeEach(function () {
    $this->checkedIn = reportRegistration($this->event, 'Nafi Fikri', 'nafi@example.com', 'approved', 'checked_in', 'A8F9K2M10PQR');
    CheckinLog::query()->create([
        'registration_id' => $this->checkedIn->id,
        'scanner_link_id' => $this->scannerLink->id,
        'raw_code' => 'A8F9K2M10PQR',
        'scanned_at' => now()->setTime(8, 45),
        'status' => 'success',
    ]);

    $this->absent = reportRegistration($this->event, 'Alya Putri', 'alya@example.com', 'approved', 'registered', 'B3N8V5C2L9RT');
    $this->pending = reportRegistration($this->event, 'Tari Wulan', 'tari@example.com', 'pending', 'pending', null);
    $this->rejected = reportRegistration($this->event, 'Dimas Wijaya', 'dimas@example.com', 'rejected', 'cancelled', null);
});

test('guests are redirected from the attendance report', function () {
    $this->get(route('admin.reports.index'))->assertRedirect(route('login'));
});

test('admin report shows attendance KPI cards and participant rows', function () {
    $this->actingAs($this->admin, 'web')
        ->get(route('admin.reports.index', ['event_id' => $this->event->id]))
        ->assertOk()
        ->assertSee('Monitoring &amp; Laporan Kehadiran', false)
        ->assertSee('Approved Peserta')
        ->assertSee('Belum Hadir')
        ->assertSee('Nafi Fikri')
        ->assertSee('Gate A - Utama');
});

test('admin report shows successful check-in details even after a duplicate scan', function () {
    $successfulScanAt = now()->setTime(8, 45);
    $duplicateScannerLink = $this->event->scannerLinks()->create([
        'label' => 'Gate B - Duplicate',
        'token_hash' => Str::random(40),
    ]);

    CheckinLog::query()->create([
        'registration_id' => $this->checkedIn->id,
        'scanner_link_id' => $duplicateScannerLink->id,
        'raw_code' => $this->checkedIn->ticket_code,
        'scanned_at' => $successfulScanAt->copy()->addHour(),
        'status' => 'duplicate',
    ]);

    $this->actingAs($this->admin, 'web')
        ->get(route('admin.reports.index', ['event_id' => $this->event->id]))
        ->assertOk()
        ->assertSee('Gate A - Utama')
        ->assertSee($successfulScanAt->copy()->setTimezone('Asia/Jakarta')->format('H:i').' WIB')
        ->assertDontSee('Gate B - Duplicate');
});

test('admin report filters participants by attendance status', function () {
    $this->actingAs($this->admin, 'web')
        ->get(route('admin.reports.index', ['event_id' => $this->event->id, 'status' => 'rejected']))
        ->assertOk()
        ->assertSee('Dimas Wijaya')
        ->assertDontSee('Nafi Fikri');
});

test('admin can export filtered attendance data as csv with fputcsv', function () {
    $response = $this->actingAs($this->admin, 'web')
        ->get(route('admin.reports.export', ['event_id' => $this->event->id, 'search' => 'A8F9']));

    $response->assertOk()
        ->assertHeader('Content-Type', 'text/csv; charset=UTF-8')
        ->assertDownload();

    $csv = $response->streamedContent();

    expect($csv)->toContain('"Nama Peserta",Email,"No HP","Status Pembayaran","Kode Tiket","Status Kehadiran","Waktu Scan",Scanner/Pintu')
        ->toContain('"Nafi Fikri",nafi@example.com,081234567890,approved,A8F9K2M10PQR,checked_in')
        ->toContain('Gate A - Utama')
        ->not->toContain('Alya Putri');
});
