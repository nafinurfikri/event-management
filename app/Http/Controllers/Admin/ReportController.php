<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $context = $this->reportContext($request);

        return view('admin.reports.index', [
            'events' => $context['events'],
            'selectedEvent' => $context['selectedEvent'],
            'status' => $context['status'],
            'search' => $context['search'],
            'registrations' => $context['registrations'],
            'counts' => $this->counts($context['selectedEvent']),
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        $context = $this->reportContext($request);
        $event = $context['selectedEvent'];
        $filename = 'laporan-kehadiran-'.($event?->slug ?? 'semua-event').'-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($context): void {
            $handle = fopen('php://output', 'w');

            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, [
                'Nama Peserta',
                'Email',
                'No HP',
                'Status Pembayaran',
                'Kode Tiket',
                'Status Kehadiran',
                'Waktu Scan',
                'Scanner/Pintu',
            ]);

            foreach ($context['registrations'] as $registration) {
                $log = $registration->latestSuccessfulCheckInLog;

                fputcsv($handle, [
                    $this->csvValue($registration->name),
                    $this->csvValue($registration->email),
                    $this->csvValue($registration->phone),
                    $this->csvValue($registration->payment_status),
                    $this->csvValue($registration->ticket_code),
                    $this->csvValue($registration->status),
                    $log?->scanned_at?->copy()->setTimezone('Asia/Jakarta')->format('Y-m-d H:i:s') ?? '',
                    $this->csvValue($log?->scannerLink?->label),
                ]);
            }

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function reportContext(Request $request): array
    {
        $events = Event::query()->orderByDesc('event_date')->get(['id', 'title', 'slug', 'quota']);
        $selectedEvent = $events->firstWhere('id', $request->integer('event_id')) ?? $events->first();

        $status = $request->string('status')->toString();
        if (! in_array($status, ['all', 'checked-in', 'absent', 'rejected'], true)) {
            $status = 'all';
        }

        $search = trim($request->string('search')->toString());

        $query = Registration::query()
            ->with('latestSuccessfulCheckInLog.scannerLink')
            ->when($selectedEvent, fn ($query) => $query->where('event_id', $selectedEvent->id));

        switch ($status) {
            case 'checked-in':
                $query->where('status', 'checked_in');
                break;
            case 'absent':
                $query->where('payment_status', 'approved')->where('status', 'registered');
                break;
            case 'rejected':
                $query->where('payment_status', 'rejected');
                break;
        }

        if ($search !== '') {
            $query->where(function ($query) use ($search): void {
                $query->where('name', 'like', '%'.$search.'%')
                    ->orWhere('email', 'like', '%'.$search.'%')
                    ->orWhere('phone', 'like', '%'.$search.'%')
                    ->orWhere('ticket_code', 'like', '%'.$search.'%');
            });
        }

        return [
            'events' => $events,
            'selectedEvent' => $selectedEvent,
            'status' => $status,
            'search' => $search,
            'registrations' => $query->orderByDesc('created_at')->get(),
        ];
    }

    private function counts(?Event $event): array
    {
        $query = Registration::query()
            ->when($event, fn ($query) => $query->where('event_id', $event->id));

        $approved = (clone $query)->where('payment_status', 'approved')->count();
        $checkedIn = (clone $query)->where('status', 'checked_in')->count();

        return [
            'quota' => $event?->quota ?? 0,
            'approved' => $approved,
            'checked_in' => $checkedIn,
            'absent' => max(0, $approved - $checkedIn),
            'pending' => (clone $query)->where('payment_status', 'pending')->count(),
            'rejected' => (clone $query)->where('payment_status', 'rejected')->count(),
            'percentage' => $approved > 0 ? round($checkedIn / $approved * 100, 1) : 0.0,
        ];
    }

    private function csvValue(?string $value): string
    {
        $value = (string) $value;

        if ($value !== '' && in_array($value[0], ['=', '+', '-', '@'], true)) {
            return "'".$value;
        }

        return $value;
    }
}
