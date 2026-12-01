<x-layouts.admin title="Dashboard Event — EventHub">
    @if (session('status'))
        <div
            role="status"
            class="flex items-center gap-2 rounded border border-success/30 bg-success-container px-gutter-md py-gutter-sm text-on-success-container"
        >
            <span class="material-symbols-outlined text-[18px] text-success shrink-0" aria-hidden="true">check_circle</span>
            <span class="font-body text-body-sm" data-design-text-token="body-sm">{{ session('status') }}</span>
        </div>
    @endif

    <header class="flex flex-wrap items-center justify-between gap-gutter-md">
        <div class="flex flex-col gap-1">
            <h1 class="font-headline text-headline-sm text-on-surface" data-design-text-token="headline-sm">
                Dashboard Event
            </h1>
            <p class="font-body text-body-md text-on-surface-muted" data-design-text-token="body-md">
                Kelola event aktif, kuota peserta, dan tautan pendaftaran publik.
            </p>
        </div>
        <a
            id="btn-create-event"
            href="{{ route('admin.events.create') }}"
            class="inline-flex items-center gap-2 rounded bg-primary px-4 py-2.5 font-label text-label-md text-on-primary shadow-sm transition-colors duration-state-change ease-state-change hover:bg-primary-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2"
        >
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
            Buat Event
        </a>
    </header>

    <section
        aria-label="Daftar Event"
        data-component-id="table-events"
        data-component-type="table"
        class="overflow-hidden rounded-lg border border-outline-variant bg-surface shadow-sm"
    >
        <div class="overflow-x-auto">
            <table class="w-full min-w-[880px] border-collapse text-left">
                <thead class="bg-surface-subtle">
                    <tr class="border-b border-outline-variant">
                        <th scope="col" class="px-gutter-md py-3 font-label text-label-sm text-on-surface-subtle whitespace-nowrap" data-design-text-token="label-sm">Event</th>
                        <th scope="col" class="px-3 py-3 font-label text-label-sm text-on-surface-subtle whitespace-nowrap" data-design-text-token="label-sm">Lokasi & Waktu</th>
                        <th scope="col" class="px-3 py-3 font-label text-label-sm text-on-surface-subtle whitespace-nowrap" data-design-text-token="label-sm">Kuota</th>
                        <th scope="col" class="px-3 py-3 font-label text-label-sm text-on-surface-subtle whitespace-nowrap" data-design-text-token="label-sm">Status</th>
                        <th scope="col" class="px-gutter-md py-3 text-right font-label text-label-sm text-on-surface-subtle whitespace-nowrap" data-design-text-token="label-sm">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($events as $event)
                        <tr class="event-row hover:bg-surface-subtle/50">
                            <td class="px-gutter-md py-3 align-middle">
                                <div class="flex flex-col gap-1">
                                    <span class="font-label text-label-md text-on-surface" data-design-text-token="label-md">{{ $event->title }}</span>
                                    <code class="w-fit rounded border border-outline-variant bg-surface-subtle px-1.5 py-0.5 font-mono text-mono-sm text-on-surface-subtle">
                                        /e/{{ $event->slug }}
                                    </code>
                                </div>
                            </td>
                            <td class="px-3 py-3 align-middle">
                                <div class="flex flex-col gap-0.5">
                                    <span class="font-body text-body-sm text-on-surface" data-design-text-token="body-sm">{{ $event->location }}</span>
                                    <span class="font-body text-body-sm text-on-surface-muted tabular-nums" data-design-text-token="body-sm">
                                        {{ $event->event_date?->format('d M Y · H.i') }} WIB
                                    </span>
                                    <span class="font-body text-body-sm text-on-surface-muted" data-design-text-token="body-sm">
                                        Rp{{ number_format($event->price, 0, ',', '.') }}
                                    </span>
                                </div>
                            </td>
                            <td class="px-3 py-3 align-middle whitespace-nowrap">
                                <span class="font-mono text-mono-md text-on-surface tabular-nums" data-design-text-token="mono-md">
                                    {{ $event->active_registrations_count }} / {{ $event->quota }}
                                </span>
                            </td>
                            <td class="px-3 py-3 align-middle whitespace-nowrap">
                                <div class="flex items-center gap-2">
                                    <x-status-badge :status="$event->is_active ? 'active' : 'inactive'" />
                                    <form method="POST" action="{{ route('admin.events.toggle', $event) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button
                                            type="submit"
                                            data-component-id="switch-event-active"
                                            data-component-type="switch"
                                            role="switch"
                                            aria-checked="{{ $event->is_active ? 'true' : 'false' }}"
                                            aria-label="Ubah status aktif {{ $event->title }}"
                                            class="event-toggle relative inline-flex h-6 w-11 shrink-0 cursor-pointer items-center rounded-full p-0.5 transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary {{ $event->is_active ? 'bg-success' : 'bg-outline' }}"
                                        >
                                            <span class="pointer-events-none inline-block h-5 w-5 rounded-full bg-surface shadow-sm transition-transform duration-state-change ease-state-change {{ $event->is_active ? 'translate-x-5' : 'translate-x-0' }}"></span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                            <td class="px-gutter-md py-3 align-middle">
                                <div class="flex flex-wrap items-center justify-end gap-2">
                                    <x-copy-button :url="url('/e/'.$event->slug)" label="Copy Link Registrasi" />

                                    <a
                                        href="{{ route('admin.scanner-links.index', ['event_id' => $event->id]) }}"
                                        class="inline-flex items-center gap-1 rounded border border-outline-variant bg-surface px-2.5 py-1 font-label text-label-sm text-on-surface-subtle transition-colors duration-state-change ease-state-change hover:bg-surface-subtle hover:text-on-surface focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
                                    >
                                        <span class="material-symbols-outlined text-[15px]" aria-hidden="true">qr_code_scanner</span>
                                        Scanner
                                    </a>

                                    <a
                                        href="{{ route('admin.events.edit', $event) }}"
                                        class="btn-edit-event inline-flex items-center gap-1 rounded border border-outline-variant bg-surface px-2.5 py-1 font-label text-label-sm text-on-surface-subtle transition-colors duration-state-change ease-state-change hover:bg-surface-subtle hover:text-on-surface focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
                                    >
                                        <span class="material-symbols-outlined text-[15px]" aria-hidden="true">edit</span>
                                        Edit
                                    </a>

                                    <form
                                        method="POST"
                                        action="{{ route('admin.events.destroy', $event) }}"
                                        onsubmit="return confirm('Hapus event {{ addslashes($event->title) }}? Tindakan ini tidak dapat dibatalkan.');"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            aria-label="Hapus {{ $event->title }}"
                                            class="cursor-pointer inline-flex h-8 w-8 items-center justify-center rounded border border-outline-variant bg-surface text-on-surface-subtle transition-colors duration-state-change ease-state-change hover:border-error/40 hover:bg-error-container hover:text-on-error-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-error"
                                        >
                                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">delete</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-gutter-md py-12 text-center">
                                <div class="flex flex-col items-center gap-2">
                                    <span class="material-symbols-outlined text-[32px] text-on-surface-muted" aria-hidden="true">event_available</span>
                                    <p class="font-label text-label-md text-on-surface" data-design-text-token="label-md">Belum ada event</p>
                                    <p class="font-body text-body-sm text-on-surface-muted" data-design-text-token="body-sm">
                                        Buat event pertama untuk mendapatkan tautan registrasi publik.
                                    </p>
                                </div>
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
                document.querySelectorAll('.btn-copy-link').forEach(function (button) {
                    button.addEventListener('click', async function () {
                        const url = button.getAttribute('data-copy-url');
                        if (!url) return;

                        try {
                            if (navigator.clipboard && navigator.clipboard.writeText) {
                                await navigator.clipboard.writeText(url);
                            } else {
                                const helper = document.createElement('textarea');
                                helper.value = url;
                                helper.setAttribute('readonly', '');
                                helper.style.position = 'fixed';
                                helper.style.opacity = '0';
                                document.body.appendChild(helper);
                                helper.select();
                                document.execCommand('copy');
                                helper.remove();
                            }

                            document.querySelectorAll('.copied-badge').forEach(function (badge) {
                                badge.classList.add('hidden');
                                badge.classList.remove('inline-flex');
                            });
                            const badge = button.parentElement.querySelector('.copied-badge');
                            if (badge) {
                                badge.classList.remove('hidden');
                                badge.classList.add('inline-flex');
                                window.setTimeout(function () {
                                    badge.classList.add('hidden');
                                    badge.classList.remove('inline-flex');
                                }, 1800);
                            }
                        } catch (error) {
                            window.prompt('Salin tautan ini:', url);
                        }
                    });
                });
            })();
        </script>
    @endpush
</x-layouts.admin>
