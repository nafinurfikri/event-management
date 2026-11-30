<?php

namespace App\Http\Controllers\Admin;

use App\Actions\ApproveRegistration;
use App\Actions\RejectRegistration;
use App\Http\Controllers\Controller;
use App\Http\Requests\ApproveRegistrationRequest;
use App\Http\Requests\RejectRegistrationRequest;
use App\Models\Event;
use App\Models\Registration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RegistrationController extends Controller
{
    public function index(Request $request): View
    {
        $events = Event::query()->orderByDesc('event_date')->get(['id', 'title', 'quota']);
        $selectedEvent = $events->firstWhere('id', $request->integer('event_id')) ?? $events->first();

        $status = $request->string('status')->toString();
        if (! in_array($status, ['pending', 'approved', 'rejected'], true)) {
            $status = 'all';
        }

        $query = Registration::query()
            ->with('event')
            ->when($selectedEvent, fn ($q) => $q->where('event_id', $selectedEvent->id))
            ->orderByDesc('created_at');

        if ($status !== 'all') {
            $query->where('payment_status', $status);
        }

        if ($request->filled('search')) {
            $search = trim($request->string('search')->toString());
            $query->where(function ($q) use ($search): void {
                $q->where('name', 'like', '%'.$search.'%')
                    ->orWhere('email', 'like', '%'.$search.'%')
                    ->orWhere('phone', 'like', '%'.$search.'%')
                    ->orWhere('ticket_code', 'like', '%'.$search.'%');
            });
        }

        $registrations = $query->paginate(15)->withQueryString();

        $countsQuery = Registration::query()
            ->when($selectedEvent, fn ($q) => $q->where('event_id', $selectedEvent->id));
        $counts = [
            'pending' => (clone $countsQuery)->where('payment_status', 'pending')->count(),
            'approved' => (clone $countsQuery)->where('payment_status', 'approved')->count(),
            'rejected' => (clone $countsQuery)->where('payment_status', 'rejected')->count(),
        ];

        return view('admin.registrations.index', [
            'events' => $events,
            'selectedEvent' => $selectedEvent,
            'registrations' => $registrations,
            'status' => $status,
            'counts' => $counts,
        ]);
    }

    public function proof(Registration $registration): StreamedResponse
    {
        $path = $registration->payment_proof;

        if (! $path || ! Storage::disk('local')->exists($path)) {
            abort(404);
        }

        $name = basename($path);

        return Storage::disk('local')->response($path, $name, [
            'Cache-Control' => 'no-store, no-cache, must-revalidate',
        ], 'inline');
    }

    public function approve(ApproveRegistrationRequest $request, Registration $registration, ApproveRegistration $action): RedirectResponse
    {
        $action->execute($registration, (int) $request->user()->id);

        return back()->with('status', 'Pembayaran disetujui dan tiket QR telah dikirim via email.');
    }

    public function reject(RejectRegistrationRequest $request, Registration $registration, RejectRegistration $action): RedirectResponse
    {
        $action->execute($registration, (int) $request->user()->id, $request->validated('rejection_reason'));

        return back()->with('status', 'Pembayaran ditolak dan email pemberitahuan telah dikirim.');
    }
}
