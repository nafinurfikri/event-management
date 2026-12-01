<x-layouts.admin title="Link Scanner — EventHub">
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
                Link Scanner
            </h1>
            <p class="font-body text-body-md text-on-surface-muted" data-design-text-token="body-md">
                Buat tautan pemindai khusus per petugas untuk acara terpilih.
            </p>
        </div>

        @if ($events->isNotEmpty())
            <form method="GET" action="{{ route('admin.scanner-links.index') }}" class="flex items-center gap-gutter-sm">
                <label for="event-selector" class="font-label text-label-sm text-on-surface-subtle" data-design-text-token="label-sm">
                    Acara
                </label>
                <select
                    id="event-selector"
                    name="event_id"
                    onchange="this.form.submit()"
                    class="max-w-xs rounded border border-outline bg-surface px-3 py-2 font-body text-body-sm text-on-surface transition-colors duration-state-change ease-state-change focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                >
                    @foreach ($events as $event)
                        <option value="{{ $event->id }}" @selected($selectedEvent?->id === $event->id)>{{ $event->title }}</option>
                    @endforeach
                </select>
            </form>
        @endif
    </header>

    @if ($events->isEmpty())
        <section class="rounded-lg border border-outline-variant bg-surface p-gutter-lg shadow-sm">
            <div class="flex flex-col items-center gap-2 py-gutter-lg text-center">
                <span class="material-symbols-outlined text-[32px] text-on-surface-muted" aria-hidden="true">event_busy</span>
                <p class="font-label text-label-md text-on-surface" data-design-text-token="label-md">Belum ada event</p>
                <p class="font-body text-body-sm text-on-surface-muted" data-design-text-token="body-sm">
                    Buat event terlebih dahulu sebelum men-generate link scanner.
                </p>
                <a
                    href="{{ route('admin.events.create') }}"
                    class="mt-2 inline-flex items-center gap-1.5 rounded bg-primary px-4 py-2 font-label text-label-md text-on-primary transition-colors duration-state-change ease-state-change hover:bg-primary-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
                >
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
                    Buat Event
                </a>
            </div>
        </section>
    @else
        <section
            aria-label="Generator Link Scanner"
            data-component-id="scanner-generator"
            data-component-type="card"
            class="rounded-lg border border-outline-variant bg-surface p-gutter-lg shadow-sm"
        >
            <form
                id="scanner-generator-form"
                method="POST"
                action="{{ route('admin.scanner-links.store') }}"
                class="flex flex-col gap-gutter-md md:flex-row md:items-end"
            >
                @csrf
                <input type="hidden" name="event_id" value="{{ $selectedEvent->id }}" />

                <label class="flex flex-1 flex-col gap-1.5">
                    <span class="font-label text-label-md text-on-surface" data-design-text-token="label-md">
                        Label Gate / Petugas <span class="text-error">*</span>
                    </span>
                    <div class="relative flex items-center">
                        <span class="material-symbols-outlined pointer-events-none absolute left-3 text-[18px] text-on-surface-muted" aria-hidden="true">door_front</span>
                        <input
                            id="gate-label-input"
                            type="text"
                            name="label"
                            required
                            maxlength="255"
                            value="{{ old('label') }}"
                            placeholder="Masukkan label scanner"
                            class="w-full rounded border border-outline bg-surface py-2.5 pl-10 pr-3.5 font-body text-body-md text-on-surface placeholder:text-on-surface-muted transition-colors duration-state-change ease-state-change focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                        />
                    </div>
                    @error('label')
                        <span role="alert" class="font-body text-body-sm text-on-error-container">{{ $message }}</span>
                    @enderror
                </label>

                <label class="flex flex-1 flex-col gap-1.5">
                    <span class="font-label text-label-md text-on-surface" data-design-text-token="label-md">Berlaku Hingga</span>
                    <input
                        id="expires-at-input"
                        type="datetime-local"
                        name="expires_at"
                        value="{{ old('expires_at') }}"
                        class="w-full rounded border border-outline bg-surface px-3.5 py-2.5 font-body text-body-md text-on-surface tabular-nums transition-colors duration-state-change ease-state-change focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                    />
                    @error('expires_at')
                        <span role="alert" class="font-body text-body-sm text-on-error-container">{{ $message }}</span>
                    @enderror
                </label>

                <button
                    type="submit"
                    class="inline-flex shrink-0 items-center justify-center gap-2 rounded bg-primary px-4 py-2.5 font-label text-label-md text-on-primary shadow-sm transition-colors duration-state-change ease-state-change hover:bg-primary-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2"
                >
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add_link</span>
                    Generate Link
                </button>
            </form>
            <p class="mt-3 font-body text-body-sm text-on-surface-muted" data-design-text-token="body-sm">
                Token acak 40 karakter akan dibuat otomatis dan tidak dapat ditebak.
            </p>
        </section>

        <section
            aria-label="Daftar Link Scanner"
            data-component-id="table-scanner-links"
            data-component-type="table"
            class="overflow-hidden rounded-lg border border-outline-variant bg-surface shadow-sm"
        >
            <div class="flex items-center justify-between gap-gutter-md border-b border-outline-variant bg-surface-subtle px-gutter-md py-3">
                <div class="flex flex-col">
                    <h2 class="font-label text-label-md text-on-surface" data-design-text-token="label-md">
                        {{ $selectedEvent->title }}
                    </h2>
                    <p class="font-body text-body-sm text-on-surface-muted" data-design-text-token="body-sm">
                        <span id="scanner-count-badge">{{ $links->count() }} Link</span> untuk acara ini
                    </p>
                </div>
                <a
                    href="{{ url('/e/'.$selectedEvent->slug) }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center gap-1 font-body text-body-sm text-primary hover:underline"
                >
                    Lihat halaman pendaftaran
                    <span class="material-symbols-outlined text-[15px]" aria-hidden="true">open_in_new</span>
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[960px] border-collapse text-left">
                    <thead class="bg-surface-subtle">
                        <tr class="border-b border-outline-variant">
                            <th scope="col" class="px-gutter-md py-3 font-label text-label-sm text-on-surface-subtle whitespace-nowrap" data-design-text-token="label-sm">Gate / Petugas</th>
                            <th scope="col" class="px-3 py-3 font-label text-label-sm text-on-surface-subtle whitespace-nowrap" data-design-text-token="label-sm">URL Scanner</th>
                            <th scope="col" class="px-3 py-3 font-label text-label-sm text-on-surface-subtle whitespace-nowrap" data-design-text-token="label-sm">Kedaluwarsa</th>
                            <th scope="col" class="px-3 py-3 font-label text-label-sm text-on-surface-subtle whitespace-nowrap" data-design-text-token="label-sm">Scan</th>
                            <th scope="col" class="px-3 py-3 font-label text-label-sm text-on-surface-subtle whitespace-nowrap" data-design-text-token="label-sm">Status</th>
                            <th scope="col" class="px-gutter-md py-3 text-right font-label text-label-sm text-on-surface-subtle whitespace-nowrap" data-design-text-token="label-sm">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="scanner-links-tbody" class="divide-y divide-outline-variant">
                        @forelse ($links as $link)
                            @php
                                $status = ! $link->is_active
                                    ? 'inactive'
                                    : ($link->expires_at?->isPast() ? 'expired' : 'active');
                            @endphp
                            <tr class="scanner-row hover:bg-surface-subtle/50">
                                <td class="px-gutter-md py-3 align-middle whitespace-nowrap">
                                    <div class="flex flex-col">
                                        <span class="font-label text-label-md text-on-surface" data-design-text-token="label-md">{{ $link->label }}</span>
                                        <span class="font-body text-body-sm text-on-surface-muted" data-design-text-token="body-sm">
                                            {{ $link->created_at?->diffForHumans() }}
                                        </span>
                                    </div>
                                </td>
                                <td class="px-3 py-3 align-middle">
                                    <div class="flex flex-col items-start gap-1.5">
                                        <code class="max-w-[280px] truncate rounded border border-outline-variant bg-surface-subtle px-2 py-0.5 font-mono text-mono-md text-on-surface" title="{{ url('/scan/'.$link->token_hash) }}">
                                            {{ url('/scan/'.$link->token_hash) }}...
                                        </code>
                                        <x-copy-button :url="url('/scan/'.$link->token_hash)" />
                                    </div>
                                </td>
                                <td class="px-3 py-3 align-middle whitespace-nowrap">
                                    <span class="font-body text-body-sm text-on-surface tabular-nums" data-design-text-token="body-sm">
                                        {{ $link->expires_at?->format('d M Y · H.i') ?? 'Tanpa Batas Waktu' }}
                                    </span>
                                </td>
                                <td class="px-3 py-3 align-middle whitespace-nowrap">
                                    <span class="font-mono text-mono-md text-on-surface tabular-nums" data-design-text-token="mono-md">
                                        {{ $link->checkin_logs_count }}
                                    </span>
                                </td>
                                <td class="px-3 py-3 align-middle whitespace-nowrap">
                                    <div class="flex items-center gap-2">
                                        <x-status-badge :status="$status" />
                                        <form method="POST" action="{{ route('admin.scanner-links.toggle', $link) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button
                                                type="submit"
                                                data-component-id="switch-scanner-active"
                                                data-component-type="switch"
                                                role="switch"
                                                aria-checked="{{ $link->is_active ? 'true' : 'false' }}"
                                                aria-label="Ubah status aktif {{ $link->label }}"
                                                class="toggle-active relative inline-flex h-6 w-11 shrink-0 cursor-pointer items-center rounded-full p-0.5 transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary {{ $link->is_active ? 'bg-success' : 'bg-outline-variant' }}"
                                            >
                                                <span class="toggle-knob pointer-events-none inline-block h-5 w-5 rounded-full bg-surface shadow-sm transition-transform duration-state-change ease-state-change {{ $link->is_active ? 'translate-x-5' : 'translate-x-0' }}"></span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                                <td class="px-gutter-md py-3 text-right align-middle whitespace-nowrap">
                                    <form
                                        method="POST"
                                        action="{{ route('admin.scanner-links.destroy', $link) }}"
                                        onsubmit="return confirm('Hapus link scanner {{ addslashes($link->label) }}?');"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            aria-label="Hapus {{ $link->label }}"
                                            class="cursor-pointer btn-delete-row inline-flex h-8 w-8 items-center justify-center rounded border border-outline-variant bg-surface text-on-surface-subtle transition-colors duration-state-change ease-state-change hover:border-error/40 hover:bg-error-container hover:text-on-error-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-error"
                                        >
                                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">delete</span>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-gutter-md py-12 text-center">
                                    <div class="flex flex-col items-center gap-2">
                                        <span class="material-symbols-outlined text-[32px] text-on-surface-muted" aria-hidden="true">qr_code_scanner</span>
                                        <p class="font-label text-label-md text-on-surface" data-design-text-token="label-md">Belum ada link scanner</p>
                                        <p class="font-body text-body-sm text-on-surface-muted" data-design-text-token="body-sm">
                                            Gunakan form di atas untuk membuat tautan bagi petugas lapangan.
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    @endif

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
