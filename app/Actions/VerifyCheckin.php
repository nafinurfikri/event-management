<?php

namespace App\Actions;

use App\Models\CheckinLog;
use App\Models\Registration;
use App\Models\ScannerLink;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class VerifyCheckin
{
    public function execute(ScannerLink $scannerLink, string $rawCode): array
    {
        $code = Str::upper(Str::trim($rawCode));

        $result = DB::transaction(function () use ($scannerLink, $rawCode, $code): array {
            if ($code === '') {
                return $this->logInvalid($scannerLink, $rawCode, $code);
            }

            $registration = Registration::query()
                ->where('event_id', $scannerLink->event_id)
                ->where('ticket_code', $code)
                ->where('payment_status', 'approved')
                ->lockForUpdate()
                ->first();

            if (! $registration) {
                return $this->logInvalid($scannerLink, $rawCode, $code);
            }

            if ($registration->status === 'checked_in') {
                $previous = $registration->latestSuccessfulCheckInLog()
                    ->with('scannerLink')
                    ->first();

                CheckinLog::query()->create([
                    'registration_id' => $registration->id,
                    'scanner_link_id' => $scannerLink->id,
                    'raw_code' => $rawCode,
                    'scanned_at' => now(),
                    'status' => 'duplicate',
                ]);

                return [
                    'status' => 'duplicate',
                    'message' => 'Tiket sudah digunakan.',
                    'name' => $registration->name,
                    'ticket_code' => $registration->ticket_code,
                    'raw_code' => $code,
                    'previous_check_in_at' => $this->formatTime($previous?->scanned_at),
                    'previous_scanner_label' => $previous?->scannerLink?->label,
                ];
            }

            if ($registration->status !== 'registered') {
                return $this->logInvalid($scannerLink, $rawCode, $code);
            }

            $scannedAt = now();

            $registration->forceFill(['status' => 'checked_in'])->save();

            CheckinLog::query()->create([
                'registration_id' => $registration->id,
                'scanner_link_id' => $scannerLink->id,
                'raw_code' => $rawCode,
                'scanned_at' => $scannedAt,
                'status' => 'success',
            ]);

            return [
                'status' => 'success',
                'message' => 'Check-in berhasil.',
                'name' => $registration->name,
                'ticket_code' => $registration->ticket_code,
                'raw_code' => $code,
                'checked_in_at' => $this->formatTime($scannedAt),
            ];
        });

        $result['attendance'] = $this->attendance((int) $scannerLink->event_id);

        return $result;
    }

    private function logInvalid(ScannerLink $scannerLink, string $rawCode, string $code): array
    {
        CheckinLog::query()->create([
            'registration_id' => null,
            'scanner_link_id' => $scannerLink->id,
            'raw_code' => $rawCode,
            'scanned_at' => now(),
            'status' => 'invalid',
        ]);

        return [
            'status' => 'invalid',
            'message' => 'Kode QR tidak ditemukan atau pembayaran belum di-approve.',
            'name' => null,
            'ticket_code' => null,
            'raw_code' => $code,
            'checked_in_at' => null,
            'previous_check_in_at' => null,
            'previous_scanner_label' => null,
        ];
    }

    private function formatTime(?Carbon $timestamp): ?string
    {
        return $timestamp?->copy()->setTimezone('Asia/Jakarta')->format('H:i');
    }

    private function attendance(int $eventId): array
    {
        $approved = Registration::query()
            ->where('event_id', $eventId)
            ->where('payment_status', 'approved')
            ->count();
        $checkedIn = Registration::query()
            ->where('event_id', $eventId)
            ->where('status', 'checked_in')
            ->count();

        return [
            'approved' => $approved,
            'checked_in' => $checkedIn,
            'label' => $checkedIn.' / '.$approved.' Hadir',
        ];
    }
}
