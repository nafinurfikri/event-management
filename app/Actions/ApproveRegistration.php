<?php

namespace App\Actions;

use App\Mail\RegistrationApprovedMail;
use App\Models\Registration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class ApproveRegistration
{
    public function execute(Registration $registration, int $adminId): Registration
    {
        $registration = DB::transaction(function () use ($registration, $adminId): Registration {
            $locked = Registration::query()
                ->with('event')
                ->whereKey($registration->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($locked->payment_status === 'approved') {
                throw ValidationException::withMessages([
                    'registration' => 'Pendaftaran ini sudah disetujui.',
                ]);
            }

            $locked->forceFill([
                'payment_status' => 'approved',
                'status' => 'registered',
                'verified_by' => $adminId,
                'verified_at' => now(),
                'ticket_code' => $this->generateTicketCode(),
                'rejection_reason' => null,
            ])->save();

            return $locked;
        });

        $qrCode = (string) QrCode::format('png')->size(320)->margin(1)->generate($registration->ticket_code);

        Mail::to($registration->email)->send(
            new RegistrationApprovedMail($registration->loadMissing('event'), $qrCode)
        );

        $registration->forceFill(['email_sent_at' => now()])->save();

        return $registration;
    }

    private function generateTicketCode(): string
    {
        do {
            $code = Str::upper(Str::random(12));
        } while (Registration::query()->where('ticket_code', $code)->exists());

        return $code;
    }
}
