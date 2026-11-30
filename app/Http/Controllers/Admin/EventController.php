<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEventRequest;
use App\Http\Requests\UpdateEventRequest;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(): View
    {
        $events = Event::query()
            ->withCount(['registrations as active_registrations_count' => function ($query): void {
                $query->whereIn('payment_status', ['pending', 'approved'])
                    ->where('status', '!=', 'cancelled');
            }])
            ->orderByDesc('created_at')
            ->get();

        return view('admin.events.index', compact('events'));
    }

    public function create(): View
    {
        return view('admin.events.create');
    }

    public function store(StoreEventRequest $request): RedirectResponse
    {
        Event::query()->create($request->validated());

        return redirect()->route('admin.events.index')
            ->with('status', 'Event baru berhasil dibuat.');
    }

    public function edit(Event $event): View
    {
        return view('admin.events.edit', compact('event'));
    }

    public function update(UpdateEventRequest $request, Event $event): RedirectResponse
    {
        $event->update($request->validated());

        return redirect()->route('admin.events.index')
            ->with('status', 'Perubahan event berhasil disimpan.');
    }

    public function destroy(Event $event): RedirectResponse
    {
        $event->delete();

        return redirect()->route('admin.events.index')
            ->with('status', 'Event berhasil dihapus.');
    }

    public function toggle(Event $event): RedirectResponse
    {
        $event->update(['is_active' => ! $event->is_active]);

        return back()->with('status', $event->is_active
            ? 'Event diaktifkan kembali.'
            : 'Event dinonaktifkan.');
    }
}
