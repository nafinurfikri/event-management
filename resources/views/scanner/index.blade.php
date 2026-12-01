<x-layouts.scanner
    :title="'QR Check-in Scanner — '.$eventTitle"
    :event-title="$eventTitle"
    :scanner-label="$scannerLabel"
    :attendance-counter="$attendanceCounter"
>
    <main class="flex-1 flex flex-col justify-center px-gutter-md py-gutter-md">
        <div class="rounded-lg border border-outline-variant bg-surface p-gutter-sm shadow-sm">
            <div
                aria-label="Jendela Pemindai QR Code Kamera Belakang"
                class="relative w-full overflow-hidden rounded-md border border-outline-variant bg-on-surface flex items-center justify-center"
                style="min-height: 60vh"
            >
                <div id="qr-reader" class="absolute inset-0 h-full w-full"></div>
                <div class="absolute inset-0 bg-on-surface/20" aria-hidden="true"></div>

                {{-- <div class="pointer-events-none relative z-10 h-56 w-56 flex items-center justify-center">
                    <span class="absolute top-0 left-0 h-8 w-8 rounded-tl-md border-t-4 border-l-4 border-success" aria-hidden="true"></span>
                    <span class="absolute top-0 right-0 h-8 w-8 rounded-tr-md border-t-4 border-r-4 border-success" aria-hidden="true"></span>
                    <span class="absolute bottom-0 left-0 h-8 w-8 rounded-bl-md border-b-4 border-l-4 border-success" aria-hidden="true"></span>
                    <span class="absolute bottom-0 right-0 h-8 w-8 rounded-br-md border-b-4 border-r-4 border-success" aria-hidden="true"></span>
                    <div class="w-full h-0.5 bg-success opacity-90" aria-hidden="true"></div>
                </div> --}}

                <div class="absolute bottom-3 left-3 right-3 z-10 flex justify-center">
                    <div class="inline-flex items-center gap-gutter-xs rounded-full border border-outline-variant bg-surface/95 px-3.5 py-1.5 text-on-surface shadow-sm">
                        <span class="material-symbols-outlined text-[16px] text-primary shrink-0" aria-hidden="true">qr_code_scanner</span>
                        <span id="scanner-hint" class="font-label text-label-sm">Arahkan kamera ke QR Code tiket peserta</span>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="w-full border-t border-outline-variant bg-surface px-gutter-md py-gutter-md flex flex-col gap-gutter-md">
        <div class="grid grid-cols-2 gap-gutter-sm">
            <button
                id="btn-camera-switch"
                type="button"
                class="inline-flex items-center justify-center gap-gutter-xs rounded border border-outline-variant bg-surface px-3 py-2.5 text-on-surface transition-colors duration-state-change ease-state-change hover:bg-surface-subtle focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
            >
                <span class="material-symbols-outlined text-[20px] text-primary" aria-hidden="true">cameraswitch</span>
                <span id="camera-label" class="font-label text-label-md">Ganti Kamera</span>
            </button>

            <button
                id="btn-flashlight"
                type="button"
                aria-pressed="false"
                class="inline-flex items-center justify-center gap-gutter-xs rounded border border-outline-variant bg-surface px-3 py-2.5 text-on-surface transition-colors duration-state-change ease-state-change hover:bg-surface-subtle focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
            >
                <span id="flash-icon" class="material-symbols-outlined text-[20px] text-on-surface-subtle" aria-hidden="true">flash_off</span>
                <span id="flash-label" class="font-label text-label-md">Lampu Mati</span>
            </button>
        </div>

        <div class="rounded-md border border-outline-variant bg-surface-subtle p-gutter-sm flex flex-col gap-gutter-sm">
            <button
                id="btn-toggle-manual"
                type="button"
                aria-expanded="true"
                aria-controls="manual-code-panel"
                class="w-full flex items-center justify-between gap-gutter-sm text-left text-on-surface focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary rounded px-1 py-0.5"
            >
                <div class="flex items-center gap-gutter-xs">
                    <span class="material-symbols-outlined text-[18px] text-primary shrink-0" aria-hidden="true">keyboard</span>
                    <span class="font-label text-label-md">Masukkan Kode Tiket Manual</span>
                </div>
                <span id="manual-chevron" class="material-symbols-outlined text-[18px] text-on-surface-subtle" aria-hidden="true">expand_less</span>
            </button>

            <form id="manual-code-panel" class="flex items-center gap-gutter-sm" novalidate>
                @csrf
                <input
                    id="manual-code-input"
                    type="text"
                    placeholder="Masukkan kode tiket"
                    aria-label="Kode Tiket Manual"
                    autocomplete="off"
                    class="flex-1 min-w-0 rounded border border-outline bg-surface px-3 py-2 font-mono text-mono-md uppercase text-on-surface placeholder:text-on-surface-muted focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                />
                <button
                    id="btn-verify-manual"
                    type="submit"
                    class="shrink-0 rounded bg-primary px-4 py-2.5 text-on-primary shadow-sm transition-colors duration-state-change ease-state-change hover:bg-primary-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
                >
                    <span class="font-label text-label-md">Verifikasi</span>
                </button>
            </form>
        </div>
    </footer>

    <section
        id="sheet-success"
        role="dialog"
        aria-modal="true"
        aria-label="Check-in Berhasil"
        class="fixed inset-x-0 bottom-0 z-50 w-full rounded-t-xl border-t-4 border-success bg-surface text-on-surface shadow-sm flex-col overflow-hidden hidden"
    >
        <div class="bg-success-container px-gutter-lg pt-gutter-sm pb-gutter-lg flex flex-col items-center text-center gap-gutter-sm border-b border-success/30">
            <div class="h-1 w-10 rounded-full bg-success/40 mb-gutter-xs" aria-hidden="true"></div>
            <div class="flex h-16 w-16 items-center justify-center rounded-full bg-success shadow-sm">
                <span class="material-symbols-outlined text-[36px] text-surface" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">check</span>
            </div>
            <h2 class="font-headline text-headline-md-mobile text-on-success-container tracking-tight">CHECK-IN BERHASIL</h2>
        </div>
        <div class="px-gutter-lg py-gutter-lg flex flex-col gap-gutter-md">
            <div class="rounded-md border border-outline-variant bg-surface-subtle p-gutter-md flex flex-col gap-gutter-sm">
                <div class="flex flex-col gap-0.5">
                    <span class="font-label text-label-sm text-on-surface-subtle">Nama Peserta</span>
                    <span id="success-name" class="font-headline text-headline-md-mobile text-on-surface">-</span>
                </div>
                <div class="grid grid-cols-2 gap-gutter-sm border-t border-outline-variant pt-gutter-sm">
                    <div class="flex flex-col gap-0.5">
                        <span class="font-label text-label-sm text-on-surface-subtle">Kode Tiket</span>
                        <span id="success-code" class="font-mono text-mono-md text-on-surface tabular-nums">-</span>
                    </div>
                    <div class="flex flex-col gap-0.5 text-right">
                        <span class="font-label text-label-sm text-on-surface-subtle">Waktu Scan</span>
                        <span id="success-time" class="font-label text-label-md text-on-surface tabular-nums">-</span>
                    </div>
                </div>
            </div>
            <button
                id="btn-success-next"
                type="button"
                class="w-full inline-flex items-center justify-center gap-2 rounded bg-primary px-5 py-3.5 text-on-primary shadow-sm transition-colors duration-state-change ease-state-change hover:bg-primary-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
            >
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">qr_code_scanner</span>
                <span class="font-label text-label-lg">Scan Berikutnya</span>
            </button>
        </div>
    </section>

    <section
        id="sheet-duplicate"
        role="dialog"
        aria-modal="true"
        aria-label="Tiket Sudah Digunakan"
        class="fixed inset-x-0 bottom-0 z-50 w-full rounded-t-xl border-t-4 border-warning bg-surface text-on-surface shadow-sm flex-col overflow-hidden hidden"
    >
        <div class="bg-warning-container px-gutter-lg pt-gutter-sm pb-gutter-lg flex flex-col items-center text-center gap-gutter-sm border-b border-warning/30">
            <div class="h-1 w-10 rounded-full bg-warning/40 mb-gutter-xs" aria-hidden="true"></div>
            <div class="flex h-16 w-16 items-center justify-center rounded-full bg-warning shadow-sm">
                <span class="material-symbols-outlined text-[34px] text-on-warning" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">warning</span>
            </div>
            <h2 class="font-headline text-headline-md-mobile text-on-warning-container tracking-tight">TIKET SUDAH DIGUNAKAN</h2>
        </div>
        <div class="px-gutter-lg py-gutter-lg flex flex-col gap-gutter-md">
            <div class="rounded-md border border-outline-variant bg-surface-subtle p-gutter-md flex flex-col gap-gutter-sm">
                <div class="flex flex-col gap-0.5">
                    <span class="font-label text-label-sm text-on-surface-subtle">Nama Peserta</span>
                    <span id="duplicate-name" class="font-headline text-headline-md-mobile text-on-surface">-</span>
                </div>
                <div class="border-t border-outline-variant pt-gutter-sm flex items-start gap-gutter-sm">
                    <span class="material-symbols-outlined text-[20px] text-warning shrink-0 mt-0.5" aria-hidden="true">history</span>
                    <p id="duplicate-note" class="font-body text-body-md text-on-warning-container text-pretty tabular-nums">Sudah check-in sebelumnya.</p>
                </div>
            </div>
            <button
                id="btn-duplicate-close"
                type="button"
                class="w-full inline-flex items-center justify-center gap-2 rounded border border-outline bg-surface px-5 py-3.5 text-on-surface shadow-sm transition-colors duration-state-change ease-state-change hover:bg-surface-subtle focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
            >
                <span class="font-label text-label-lg">Tutup</span>
            </button>
        </div>
    </section>

    <section
        id="sheet-invalid"
        role="dialog"
        aria-modal="true"
        aria-label="Tiket Tidak Valid atau Tidak Terdaftar"
        class="fixed inset-x-0 bottom-0 z-50 w-full rounded-t-xl border-t-4 border-error bg-surface text-on-surface shadow-sm flex-col overflow-hidden hidden"
    >
        <div class="bg-error-container px-gutter-lg pt-gutter-sm pb-gutter-lg flex flex-col items-center text-center gap-gutter-sm border-b border-error/30">
            <div class="h-1 w-10 rounded-full bg-error/40 mb-gutter-xs" aria-hidden="true"></div>
            <div class="flex h-16 w-16 items-center justify-center rounded-full bg-error shadow-sm">
                <span class="material-symbols-outlined text-[34px] text-surface" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">close</span>
            </div>
            <h2 class="font-headline text-headline-md-mobile text-on-error-container tracking-tight text-balance">TIKET TIDAK VALID / TIDAK TERDAFTAR</h2>
        </div>
        <div class="px-gutter-lg py-gutter-lg flex flex-col gap-gutter-md">
            <div class="rounded-md border border-outline-variant bg-surface-subtle p-gutter-md flex flex-col gap-gutter-sm">
                <div class="flex items-center justify-between gap-gutter-sm">
                    <span class="font-label text-label-sm text-on-surface-subtle">Kode Terbaca</span>
                    <span id="invalid-code" class="rounded border border-error/30 bg-error-container px-2 py-0.5 font-mono text-mono-md text-on-error-container tabular-nums">-</span>
                </div>
                <p id="invalid-note" class="border-t border-outline-variant pt-gutter-sm font-body text-body-md text-on-surface-subtle text-pretty">
                    Kode QR tidak ditemukan atau pembayaran belum di-approve
                </p>
            </div>
            <button
                id="btn-invalid-retry"
                type="button"
                class="w-full inline-flex items-center justify-center gap-2 rounded bg-on-error-container px-5 py-3.5 text-surface shadow-sm transition-colors duration-state-change ease-state-change hover:bg-on-error focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-error"
            >
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">refresh</span>
                <span class="font-label text-label-lg">Coba Lagi</span>
            </button>
        </div>
    </section>

    <div id="verify-url" data-url="{{ $verifyUrl }}" hidden></div>

    @push('scripts')
        <style>
            #qr-reader video,
            #qr-reader canvas {
                width: 100% !important;
                height: 100% !important;
                object-fit: cover !important;
            }
        </style>
        @vite(['resources/js/scanner.js'])
    @endpush
</x-layouts.scanner>
