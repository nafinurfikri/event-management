<?php

namespace App\Actions;

use App\Models\Event;
use App\Models\Registration;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

class RegisterParticipant
{
    public function execute(Event $event, array $data, UploadedFile $proof): Registration
    {
        $path = $proof->storeAs('payment_proofs', $proof->hashName(), 'local');

        try {
            return DB::transaction(function () use ($event, $data, $path): Registration {
                $lockedEvent = Event::query()
                    ->whereKey($event->getKey())
                    ->lockForUpdate()
                    ->firstOrFail();

                if (! $lockedEvent->is_active) {
                    throw ValidationException::withMessages([
                        'event' => 'Pendaftaran untuk event ini sedang ditutup.',
                    ]);
                }

                $activeCount = $lockedEvent->activeRegistrations()->lockForUpdate()->count();

                if ($activeCount >= $lockedEvent->quota) {
                    throw ValidationException::withMessages([
                        'quota' => 'Maaf, kuota pendaftaran event ini sudah penuh.',
                    ]);
                }

                $email = Str::lower(trim($data['email']));

                $duplicate = $lockedEvent->activeRegistrations()
                    ->whereRaw('LOWER(email) = ?', [$email])
                    ->exists();

                if ($duplicate) {
                    throw ValidationException::withMessages([
                        'email' => 'Email ini sudah memiliki pendaftaran aktif pada event ini.',
                    ]);
                }

                return $lockedEvent->registrations()->create([
                    'name' => trim($data['name']),
                    'email' => $email,
                    'phone' => trim($data['phone']),
                    'payment_proof' => $path,
                    'payment_status' => 'pending',
                    'status' => 'pending',
                    'ticket_code' => null,
                ]);
            });
        } catch (Throwable $exception) {
            Storage::disk('local')->delete($path);

            throw $exception;
        }
    }
}
