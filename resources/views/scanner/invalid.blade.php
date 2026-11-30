<x-layouts.scanner
    title="Tautan Scanner Tidak Valid — EventHub"
    event-title="EventHub"
    scanner-label="Akses Scanner — Tautan Tidak Valid"
>
    <main class="relative flex-1 overflow-hidden p-gutter-md">
        <div
            class="relative h-full w-full overflow-hidden rounded-lg border border-outline-variant bg-on-surface"
        >
            <div class="absolute inset-0 bg-on-surface/60" aria-hidden="true"></div>
            <div class="relative z-10 flex h-full w-full items-center justify-center">
                <div class="relative h-56 w-56 flex items-center justify-center">
                    <span class="absolute top-0 left-0 h-8 w-8 rounded-tl-md border-t-4 border-l-4 border-error" aria-hidden="true"></span>
                    <span class="absolute top-0 right-0 h-8 w-8 rounded-tr-md border-t-4 border-r-4 border-error" aria-hidden="true"></span>
                    <span class="absolute bottom-0 left-0 h-8 w-8 rounded-bl-md border-b-4 border-l-4 border-error" aria-hidden="true"></span>
                    <span class="absolute bottom-0 right-0 h-8 w-8 rounded-br-md border-b-4 border-r-4 border-error" aria-hidden="true"></span>
                    <span class="material-symbols-outlined text-[48px] text-error" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">link_off</span>
                </div>
            </div>
            <div class="absolute bottom-3 left-3 right-3 z-10 flex justify-center">
                <div class="inline-flex items-center gap-gutter-xs rounded-full border border-outline-variant bg-surface/95 px-3.5 py-1.5 text-on-surface shadow-sm">
                    <span class="material-symbols-outlined text-[16px] text-error shrink-0" aria-hidden="true">lock</span>
                    <span class="font-label text-label-sm">Tautan scanner tidak tersedia</span>
                </div>
            </div>
        </div>
    </main>

    <section
        role="dialog"
        aria-modal="true"
        aria-label="Tautan Scanner Tidak Valid"
        class="relative z-20 w-full rounded-t-xl border-t-4 border-error bg-surface text-on-surface shadow-sm flex flex-col overflow-hidden"
    >
        <div class="bg-error-container px-gutter-lg pt-gutter-sm pb-gutter-lg flex flex-col items-center text-center gap-gutter-sm border-b border-error/30">
            <div class="h-1 w-10 rounded-full bg-error/40 mb-gutter-xs" aria-hidden="true"></div>
            <div class="flex h-16 w-16 items-center justify-center rounded-full bg-error shadow-sm">
                <span class="material-symbols-outlined text-[34px] text-surface" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">close</span>
            </div>
            <h1 class="font-headline text-headline-md-mobile text-on-error-container tracking-tight text-balance">
                TAUTAN SCANNER TIDAK VALID
            </h1>
        </div>

        <div class="px-gutter-lg py-gutter-lg flex flex-col gap-gutter-md">
            <div class="rounded-md border border-outline-variant bg-surface-subtle p-gutter-md flex flex-col gap-gutter-sm">
                <div class="flex items-center justify-between gap-gutter-sm">
                    <span class="font-label text-label-sm text-on-surface-subtle">Status Tautan</span>
                    <span class="rounded border border-error/30 bg-error-container px-2 py-0.5 font-mono text-label-sm text-on-error-container">403 — DITOLAK</span>
                </div>
                <p class="border-t border-outline-variant pt-gutter-sm font-body text-body-md text-on-surface-subtle text-pretty">
                    Tautan tidak ditemukan, sudah dinonaktifkan, atau telah kedaluwarsa. Hubungi panitia untuk meminta tautan scanner yang baru.
                </p>
            </div>

            <button
                type="button"
                onclick="location.reload()"
                class="w-full inline-flex items-center justify-center gap-2 rounded bg-on-error-container px-5 py-3.5 text-surface shadow-sm transition-colors duration-state-change ease-state-change hover:bg-on-error focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-error"
            >
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">refresh</span>
                <span class="font-label text-label-lg">Muat Ulang</span>
            </button>
        </div>
    </section>
</x-layouts.scanner>
