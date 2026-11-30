<?php

namespace App\Actions;

use App\Mail\RegistrationRejectedMail;
use App\Models\Registration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

class RejectRegistration
{
    public function execute(Registration $registration, int $adminId, ?string $reason = null): Registration
    {
        $registration = DB::transaction(function () use ($registration, $adminId, $reason): Registration {
            $locked = Registration::query()
                ->with('event')
                ->whereKey($registration->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($locked->payment_status === 'approved') {
                throw ValidationException::withMessages([
                    'registration' => 'Pendaftaran yang sudah disetujui tidak dapat ditolak.',
                ]);
            }

            $locked->forceFill([
                'payment_status' => 'rejected',
                'status' => 'cancelled',
                'rejection_reason' => filled($reason) ? trim($reason) : null,
                'verified_by' => $adminId,
                'verified_at' => now(),
            ])->save();

            return $locked;
        });

        Mail::to($registration->email)->send(new RegistrationRejectedMail($registration));

        $registration->forceFill(['email_sent_at' => now()])->save();

        return $registration;
    }
}
