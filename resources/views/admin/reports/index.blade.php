<x-layouts.admin title="Laporan Kehadiran — EventHub">
    <div class="flex flex-col gap-1">
        <h1 class="font-headline text-headline-lg text-on-surface" data-design-text-token="headline-lg">
            Monitoring &amp; Laporan Kehadiran
        </h1>
        <p class="font-body text-body-md text-on-surface-muted" data-design-text-token="body-md">
            {{ $selectedEvent ? $selectedEvent->title.' · Pantau statistik check-in real-time dan unduh rekap peserta.' : 'Belum ada event. Buat event terlebih dahulu untuk melihat laporan kehadiran.' }}
        </p>
    </div>

    @if ($events->isNotEmpty())
        <form method="GET" action="{{ route('admin.reports.index') }}" class="flex flex-wrap items-end gap-gutter-md">
            <label class="flex flex-col gap-1.5 min-w-64">
                <span class="font-label text-label-sm text-on-surface-subtle" data-design-text-token="label-sm">Acara</span>
                <select
                    name="event_id"
                    onchange="this.form.submit()"
                    class="rounded border border-outline bg-surface px-3 py-2 font-body text-body-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                >
                    @foreach ($events as $event)
                        <option value="{{ $event->id }}" @selected($selectedEvent?->id === $event->id)>{{ $event->title }}</option>
                    @endforeach
                </select>
            </label>
            <input type="hidden" name="status" value="{{ $status === 'all' ? '' : $status }}" />
            <input type="hidden" name="search" value="{{ $search }}" />
        </form>
    @endif

    <section aria-label="Statistik Kehadiran" class="flex flex-col gap-gutter-md">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-gutter-md items-stretch">
            <article class="h-full rounded-lg border border-outline-variant bg-surface p-gutter-md shadow-sm flex flex-col justify-between gap-gutter-sm">
                <div class="flex items-center justify-between gap-2">
                    <span class="font-label text-label-sm text-on-surface-muted" data-design-text-token="label-sm">Approved Peserta</span>
                    <span class="material-symbols-outlined text-[20px] text-primary" aria-hidden="true">verified</span>
                </div>
                <div class="flex items-baseline gap-2">
                    <span class="font-headline text-headline-lg text-on-surface tabular-nums" data-design-text-token="headline-lg">{{ $counts['approved'] }}</span>
                    <span class="font-body text-body-sm text-on-surface-muted" data-design-text-token="body-sm">tiket aktif</span>
                </div>
            </article>

            <article class="h-full rounded-lg border border-outline-variant bg-surface p-gutter-md shadow-sm flex flex-col justify-between gap-gutter-sm">
                <div class="flex items-center justify-between gap-2">
                    <span class="font-label text-label-sm text-on-surface-muted" data-design-text-token="label-sm">Sudah Check-in</span>
                    <span class="material-symbols-outlined text-[20px] text-success" aria-hidden="true">how_to_reg</span>
                </div>
                <div class="flex items-baseline gap-2">
                    <span class="font-headline text-headline-lg text-on-success-container tabular-nums" data-design-text-token="headline-lg">{{ $counts['checked_in'] }}</span>
                    <span class="font-body text-body-sm text-on-surface-muted" data-design-text-token="body-sm">peserta hadir</span>
                </div>
            </article>

            <article class="h-full rounded-lg border border-outline-variant bg-surface p-gutter-md shadow-sm flex flex-col justify-between gap-gutter-sm">
                <div class="flex items-center justify-between gap-2">
                    <span class="font-label text-label-sm text-on-surface-muted" data-design-text-token="label-sm">Belum Hadir</span>
                    <span class="material-symbols-outlined text-[20px] text-on-surface-subtle" aria-hidden="true">person_off</span>
                </div>
                <div class="flex items-baseline gap-2">
                    <span class="font-headline text-headline-lg text-on-surface tabular-nums" data-design-text-token="headline-lg">{{ $counts['absent'] }}</span>
                    <span class="font-body text-body-sm text-on-surface-muted" data-design-text-token="body-sm">belum scan</span>
                </div>
            </article>

            <article class="h-full rounded-lg border border-outline-variant bg-surface p-gutter-md shadow-sm flex flex-col justify-between gap-gutter-sm">
                <div class="flex items-center justify-between gap-2">
                    <span class="font-label text-label-sm text-on-surface-muted" data-design-text-token="label-sm">Menunggu Verifikasi</span>
                    <span class="material-symbols-outlined text-[20px] text-warning" aria-hidden="true">schedule</span>
                </div>
                <div class="flex items-baseline gap-2">
                    <span class="font-headline text-headline-lg text-on-warning-container tabular-nums" data-design-text-token="headline-lg">{{ $counts['pending'] }}</span>
                    <span class="font-body text-body-sm text-on-surface-muted" data-design-text-token="body-sm">pending bayar</span>
                </div>
            </article>
        </div>

        <div class="rounded-lg border border-outline-variant bg-surface p-gutter-md shadow-sm flex flex-col gap-2">
            <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
                <div class="flex items-center gap-2">
                    <span class="font-label text-label-md text-on-surface" data-design-text-token="label-md">Tingkat Kehadiran Peserta</span>
                    <span class="inline-flex items-center rounded-full border border-success/30 bg-success-container px-2.5 py-0.5 font-label text-label-sm text-on-success-container tabular-nums" data-design-text-token="label-sm">
                        {{ number_format($counts['percentage'], 1) }}% Hadir
                    </span>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="font-body text-body-sm text-on-surface-muted tabular-nums" data-design-text-token="body-sm">
                        {{ $counts['checked_in'] }} / {{ $counts['approved'] }} Approved Peserta
                    </span>
                    <span class="inline-flex items-center rounded-full border border-outline-variant bg-surface-subtle px-2.5 py-0.5 font-label text-label-sm text-on-surface-subtle tabular-nums">
                        Kuota {{ $counts['quota'] }} · Ditolak {{ $counts['rejected'] }}
                    </span>
                </div>
            </div>
            <div class="h-3 w-full rounded-full bg-surface-subtle overflow-hidden border border-outline-variant">
                <div class="h-full rounded-full bg-success" style="width: {{ $counts['percentage'] }}%"></div>
            </div>
        </div>
    </section>

    <section aria-label="Tabel Laporan Kehadiran" class="rounded-lg border border-outline-variant bg-surface shadow-sm overflow-hidden flex flex-col">
        <div class="p-gutter-md border-b border-outline-variant flex flex-wrap items-center justify-between gap-gutter-sm">
            <form id="report-filters" method="GET" action="{{ route('admin.reports.index') }}" class="flex flex-wrap items-center gap-gutter-sm">
                <input type="hidden" name="event_id" value="{{ $selectedEvent?->id }}" />
                <div class="relative w-64">
                    <span class="material-symbols-outlined text-[18px] text-on-surface-muted absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">search</span>
                    <input
                        id="report-search"
                        type="search"
                        name="search"
                        value="{{ $search }}"
                        placeholder="Cari nama, email, kode tiket..."
                        aria-label="Cari peserta"
                        class="w-full rounded border border-outline-variant bg-surface pl-9 pr-3 py-2 font-body text-body-sm text-on-surface placeholder:text-on-surface-muted focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                    />
                </div>

                <select
                    id="attendance-filter"
                    name="status"
                    aria-label="Filter status kehadiran"
                    onchange="this.form.submit()"
                    class="rounded border border-outline-variant bg-surface px-3 py-2 font-label text-label-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                >
                    <option value="all" @selected($status === 'all')>Semua</option>
                    <option value="checked-in" @selected($status === 'checked-in')>Sudah Check-in</option>
                    <option value="absent" @selected($status === 'absent')>Belum Hadir</option>
                    <option value="rejected" @selected($status === 'rejected')>Rejected</option>
                </select>
            </form>

            <a
                href="{{ route('admin.reports.export', array_filter(['event_id' => $selectedEvent?->id, 'status' => $status === 'all' ? null : $status, 'search' => $search])) }}"
                class="inline-flex items-center gap-1.5 rounded border border-outline-variant bg-surface px-3 py-2 font-label text-label-sm text-on-surface-subtle hover:bg-surface-subtle hover:text-on-surface transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
                data-design-text-token="label-sm"
            >
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">description</span>
                Export CSV
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-outline-variant bg-surface-subtle">
                        <th scope="col" class="px-2.5 py-2.5 whitespace-nowrap font-label text-label-sm text-on-surface-subtle">Nama Peserta</th>
                        <th scope="col" class="px-2.5 py-2.5 whitespace-nowrap font-label text-label-sm text-on-surface-subtle">Email</th>
                        <th scope="col" class="px-2.5 py-2.5 whitespace-nowrap font-label text-label-sm text-on-surface-subtle">No. HP</th>
                        <th scope="col" class="px-2.5 py-2.5 whitespace-nowrap font-label text-label-sm text-on-surface-subtle">Pembayaran</th>
                        <th scope="col" class="px-2.5 py-2.5 whitespace-nowrap font-label text-label-sm text-on-surface-subtle">Kode Tiket</th>
                        <th scope="col" class="px-2.5 py-2.5 whitespace-nowrap font-label text-label-sm text-on-surface-subtle">Kehadiran</th>
                        <th scope="col" class="px-2.5 py-2.5 whitespace-nowrap font-label text-label-sm text-on-surface-subtle">Waktu Scan</th>
                        <th scope="col" class="px-2.5 py-2.5 whitespace-nowrap font-label text-label-sm text-on-surface-subtle">Scanner/Pintu</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant bg-surface">
                    @forelse ($registrations as $registration)
                        @php
                            $checkInLog = $registration->latestSuccessfulCheckInLog;
                        @endphp
                        <tr class="attendance-row hover:bg-surface-subtle/50">
                            <td class="px-2.5 py-3 align-middle whitespace-nowrap">
                                <span class="font-label text-label-md text-on-surface">{{ $registration->name }}</span>
                            </td>
                            <td class="px-2.5 py-3 align-middle whitespace-nowrap">
                                <span class="font-body text-body-sm text-on-surface-subtle">{{ $registration->email }}</span>
                            </td>
                            <td class="px-2.5 py-3 align-middle whitespace-nowrap">
                                <span class="font-body text-body-sm text-on-surface-subtle tabular-nums">{{ $registration->phone }}</span>
                            </td>
                            <td class="px-2.5 py-3 align-middle whitespace-nowrap">
                                <x-status-badge :status="$registration->payment_status" />
                            </td>
                            <td class="px-2.5 py-3 align-middle whitespace-nowrap">
                                <span class="font-mono text-mono-md text-on-surface tabular-nums">{{ $registration->ticket_code ?? '-' }}</span>
                            </td>
                            <td class="px-2.5 py-3 align-middle whitespace-nowrap">
                                @if ($registration->status === 'checked_in')
                                    <x-status-badge status="checked_in" label="Checked-in" />
                                @elseif ($registration->payment_status === 'rejected')
                                    <x-status-badge status="cancelled" label="Cancelled" />
                                @elseif ($registration->payment_status === 'approved')
                                    <x-status-badge status="pending" label="Belum Hadir" />
                                @else
                                    <x-status-badge :status="$registration->payment_status" />
                                @endif
                            </td>
                            <td class="px-2.5 py-3 align-middle whitespace-nowrap">
                                @if ($checkInLog?->scanned_at)
                                    <span class="font-body text-body-sm text-on-surface tabular-nums">
                                        {{ $checkInLog->scanned_at->copy()->setTimezone('Asia/Jakarta')->format('H:i') }} WIB
                                    </span>
                                @else
                                    <span class="font-body text-body-sm text-on-surface-muted">-</span>
                                @endif
                            </td>
                            <td class="px-2.5 py-3 align-middle whitespace-nowrap">
                                <span class="font-body text-body-sm text-on-surface-subtle">{{ $checkInLog?->scannerLink?->label ?? '-' }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-2.5 py-8 text-center font-body text-body-md text-on-surface-muted">
                                Belum ada pendaftaran yang cocok dengan filter ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    @push('scripts')
        <script>
            (function () {
                const input = document.getElementById('report-search');
                const form = document.getElementById('report-filters');
                let timer;

                input?.addEventListener('input', function () {
                    window.clearTimeout(timer);
                    timer = window.setTimeout(function () {
                        form?.submit();
                    }, 400);
                });
            })();
        </script>
    @endpush
</x-layouts.admin>
