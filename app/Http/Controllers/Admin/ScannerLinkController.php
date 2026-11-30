<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreScannerLinkRequest;
use App\Models\Event;
use App\Models\ScannerLink;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ScannerLinkController extends Controller
{
    public function index(Request $request): View
    {
        $events = Event::query()
            ->orderBy('title')
            ->get(['id', 'title']);

        $selectedEvent = $events->firstWhere('id', $request->integer('event_id'))
            ?? $events->first();

        $links = $selectedEvent
            ? ScannerLink::query()
                ->withCount('checkinLogs')
                ->where('event_id', $selectedEvent->id)
                ->orderByDesc('created_at')
                ->get()
            : collect();

        return view('admin.scanner-links.index', compact('events', 'selectedEvent', 'links'));
    }

    public function store(StoreScannerLinkRequest $request): RedirectResponse
    {
        ScannerLink::query()->create([
            'event_id' => $request->integer('event_id'),
            'label' => $request->string('label')->toString(),
            'token_hash' => Str::random(40),
            'expires_at' => $request->input('expires_at'),
            'is_active' => true,
        ]);

        return back()->with('status', 'Link scanner berhasil dibuat.');
    }

    public function toggle(ScannerLink $scannerLink): RedirectResponse
    {
        $scannerLink->update(['is_active' => ! $scannerLink->is_active]);

        return back()->with('status', $scannerLink->is_active
            ? 'Link scanner diaktifkan kembali.'
            : 'Link scanner dinonaktifkan.');
    }

    public function destroy(ScannerLink $scannerLink): RedirectResponse
    {
        $scannerLink->delete();

        return back()->with('status', 'Link scanner dihapus.');
    }
}
