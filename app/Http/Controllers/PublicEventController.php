<?php

namespace App\Http\Controllers;

use App\Actions\RegisterParticipant;
use App\Http\Requests\StoreRegistrationRequest;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PublicEventController extends Controller
{
    public function show(Event $event): View
    {
        abort_unless($event->is_active, 404);

        $event->loadCount('activeRegistrations');

        return view('public.events.show', compact('event'));
    }

    public function store(
        StoreRegistrationRequest $request,
        Event $event,
        RegisterParticipant $action,
    ): RedirectResponse {
        $registration = $action->execute(
            $event,
            $request->validated(),
            $request->file('payment_proof'),
        );

        return redirect()->route('public.events.confirmation', ['event' => $event->slug])
            ->with('registration', [
                'event_slug' => $event->slug,
                'event_title' => $event->title,
                'name' => $registration->name,
                'email' => $registration->email,
            ]);
    }

    public function confirmation(Event $event): View|RedirectResponse
    {
        $registration = session('registration');

        if (! is_array($registration) || ($registration['event_slug'] ?? null) !== $event->slug) {
            return redirect()->route('public.events.show', ['event' => $event->slug]);
        }

        return view('public.events.confirmation', compact('event', 'registration'));
    }
}
