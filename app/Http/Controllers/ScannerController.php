<?php

namespace App\Http\Controllers;

use App\Actions\VerifyCheckin;
use App\Http\Requests\VerifyCheckinRequest;
use App\Models\Registration;
use App\Models\ScannerLink;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\View\View;

class ScannerController extends Controller
{
    public function show(string $token_hash): View|Response
    {
        $scannerLink = ScannerLink::query()
            ->with('event')
            ->usable()
            ->where('token_hash', $token_hash)
            ->first();

        if (! $scannerLink) {
            return response()->view('scanner.invalid', [], 403);
        }

        $event = $scannerLink->event;
        $approved = Registration::query()
            ->where('event_id', $event->id)
            ->where('payment_status', 'approved')
            ->count();
        $checkedIn = Registration::query()
            ->where('event_id', $event->id)
            ->where('status', 'checked_in')
            ->count();

        return view('scanner.index', [
            'scannerLink' => $scannerLink,
            'eventTitle' => $event->title,
            'scannerLabel' => $scannerLink->label,
            'attendanceCounter' => $checkedIn.' / '.$approved.' Hadir',
            'verifyUrl' => route('scan.verify', $scannerLink->token_hash),
        ]);
    }

    public function verify(VerifyCheckinRequest $request, string $token_hash, VerifyCheckin $action): JsonResponse
    {
        $scannerLink = ScannerLink::query()
            ->usable()
            ->where('token_hash', $token_hash)
            ->first();

        if (! $scannerLink) {
            return response()->json([
                'status' => 'invalid',
                'message' => 'Tautan scanner tidak valid atau sudah kedaluwarsa.',
            ], 403);
        }

        return response()->json($action->execute($scannerLink, $request->validated('code')));
    }
}
