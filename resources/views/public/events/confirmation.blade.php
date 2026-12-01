<x-layouts.public title="Menunggu Verifikasi — {{ $registration['event_title'] ?? $event->title }}">
    <main class="mx-auto flex w-full max-w-lg flex-1 items-center justify-center">
        <section
            aria-label="Konfirmasi Pendaftaran Menunggu Verifikasi"
            data-component-id="card-pending-status"
            data-component-type="card"
            data-component-variant="elevated"
            class="w-full rounded-lg border border-outline-variant bg-surface p-gutter-xl shadow-sm flex flex-col items-center text-center gap-gutter-lg"
        >
            <div
                class="flex h-16 w-16 items-center justify-center rounded-full border border-warning/30 bg-warning-container"
            >
                <span
                    class="material-symbols-outlined text-[32px] text-warning"
                    aria-hidden="true"
                    >mark_email_read</span
                >
            </div>

            <div class="flex flex-col gap-gutter-sm">
                <h1
                    class="font-headline text-headline-lg text-on-surface text-balance"
                    data-design-text-token="headline-lg"
                >
                    Pendaftaran Berhasil Dikirim
                </h1>
                <p
                    class="font-body text-body-md text-on-surface-subtle text-pretty"
                    data-design-text-token="body-md"
                >
                    Bukti pembayaran Anda sedang dalam proses verifikasi
                    oleh Admin. Hasil verifikasi—baik tiket QR Code jika
                    disetujui maupun informasi tindak lanjut jika
                    ditolak—akan dikirimkan langsung ke email Anda.
                </p>
            </div>

            <div
                class="w-full rounded-md border border-outline-variant bg-surface-subtle p-gutter-md flex flex-col gap-gutter-md text-left"
            >
                <div
                    class="flex items-center justify-between gap-gutter-sm border-b border-outline-variant pb-gutter-sm"
                >
                    <span
                        class="font-label text-label-sm text-on-surface-subtle"
                        data-design-text-token="label-sm"
                        >Ringkasan Pendaftaran</span
                    >
                    <span
                        data-component-id="badge-warning"
                        data-component-type="badge"
                        data-component-variant="warning"
                        role="status"
                        class="inline-flex items-center gap-1.5 rounded-full border border-warning/30 bg-warning-container px-3 py-1 text-on-warning-container shrink-0"
                    >
                        <span
                            class="h-2 w-2 rounded-full bg-warning"
                            aria-hidden="true"
                        ></span>
                        <span
                            class="font-label text-label-sm"
                            data-design-text-token="label-sm"
                            >Menunggu Verifikasi <br>
                            Pembayaran</span
                        >
                    </span>
                </div>

                <dl class="flex flex-col gap-gutter-sm">
                    <div class="flex flex-col gap-0.5">
                        <dt
                            class="font-label text-label-sm text-on-surface-subtle"
                            data-design-text-token="label-sm"
                        >
                            Nama Acara
                        </dt>
                        <dd
                            class="font-title text-title-md text-on-surface"
                            data-design-text-token="title-md"
                        >
                            {{ $registration['event_title'] ?? $event->title }}
                        </dd>
                    </div>

                    <div
                        class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-sm border-t border-outline-variant pt-gutter-sm"
                    >
                        <div class="flex flex-col gap-0.5">
                            <dt
                                class="font-label text-label-sm text-on-surface-subtle"
                                data-design-text-token="label-sm"
                            >
                                Nama Peserta
                            </dt>
                            <dd
                                class="font-label text-label-md text-on-surface"
                                data-design-text-token="label-md"
                            >
                                {{ $registration['name'] ?? 'Peserta' }}
                            </dd>
                        </div>
                        <div class="flex flex-col gap-0.5 min-w-0">
                            <dt
                                class="font-label text-label-sm text-on-surface-subtle"
                                data-design-text-token="label-sm"
                            >
                                Email Terdaftar
                            </dt>
                            <dd
                                class="font-label text-label-md text-on-surface truncate"
                                data-design-text-token="label-md"
                            >
                                {{ $registration['email'] ?? '-' }}
                            </dd>
                        </div>
                    </div>
                </dl>
            </div>

            <a
                href="{{ route('public.events.show', ['event' => $event->slug]) }}"
                class="inline-flex items-center justify-center gap-1.5 rounded px-4 py-2 font-label text-label-md text-primary transition-colors duration-state-change ease-state-change hover:bg-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
            >
                <span
                    class="material-symbols-outlined text-[18px]"
                    aria-hidden="true"
                    >arrow_back</span
                >
                <span data-design-text-token="label-md"
                    >Kembali ke Halaman Event</span
                >
            </a>
        </section>
    </main>
</x-layouts.public>
