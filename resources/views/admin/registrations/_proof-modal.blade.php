<div
    id="review-modal-backdrop"
    class="hidden fixed inset-0 z-40 bg-on-surface/50 flex items-center justify-center p-gutter-lg"
>
    <div
        role="dialog"
        aria-modal="true"
        aria-label="Verifikasi Bukti Pembayaran"
        class="w-full max-w-4xl rounded-lg border border-outline-variant bg-surface shadow-sm overflow-hidden grid grid-cols-1 md:grid-cols-12"
    >
        <div
            class="md:col-span-6 bg-surface-subtle border-r border-outline-variant p-gutter-md flex flex-col gap-gutter-sm"
        >
            <div class="flex items-center justify-between">
                <span
                    class="font-label text-label-sm text-on-surface-subtle"
                    data-design-text-token="label-sm"
                >Pratinjau Bukti Transfer</span>
                <div
                    class="inline-flex items-center gap-1 rounded border border-outline-variant bg-surface px-1.5 py-1"
                >
                    <button
                        id="zoom-out-btn"
                        type="button"
                        aria-label="Perkecil"
                        class="rounded p-1 text-on-surface-subtle hover:bg-surface-subtle"
                    >
                        <span class="material-symbols-outlined text-[16px]">remove</span>
                    </button>
                    <span
                        id="zoom-level"
                        class="font-label text-label-sm text-on-surface px-1.5 tabular-nums"
                    >100%</span>
                    <button
                        id="zoom-in-btn"
                        type="button"
                        aria-label="Perbesar"
                        class="rounded p-1 text-on-surface-subtle hover:bg-surface-subtle"
                    >
                        <span class="material-symbols-outlined text-[16px]">add</span>
                    </button>
                </div>
            </div>

            <div
                class="flex-1 overflow-hidden rounded border border-outline-variant bg-surface flex items-center justify-center p-gutter-sm"
            >
                <img
                    id="modal-receipt-img"
                    src=""
                    alt="Bukti transfer peserta"
                    class="max-h-96 w-auto object-contain transition-transform duration-state-change ease-state-change"
                />
                <iframe
                    id="modal-receipt-pdf"
                    src=""
                    title="Bukti transfer PDF"
                    class="hidden h-96 w-full rounded"
                ></iframe>
            </div>

            <div class="flex items-center justify-between text-on-surface-subtle gap-2">
                <span id="modal-proof-name" class="font-body text-body-sm truncate" data-design-text-token="body-sm">bukti-transfer.jpg</span>
                <a
                    id="modal-proof-link"
                    href="#"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center gap-1 font-body text-body-sm text-primary hover:underline shrink-0"
                >
                    Buka penuh
                    <span class="material-symbols-outlined text-[14px]" aria-hidden="true">open_in_new</span>
                </a>
            </div>
        </div>

        <div
            class="md:col-span-6 p-gutter-lg flex flex-col justify-between gap-gutter-md"
        >
            <div class="flex flex-col gap-gutter-md">
                <div
                    class="flex items-start justify-between gap-2 border-b border-outline-variant pb-gutter-sm"
                >
                    <div class="flex flex-col">
                        <h2
                            id="modal-participant-name"
                            class="font-headline text-headline-md text-on-surface"
                            data-design-text-token="headline-md"
                        >
                            -
                        </h2>
                        <span
                            id="modal-participant-email"
                            class="font-body text-body-sm text-on-surface-muted"
                            data-design-text-token="body-sm"
                        >-</span>
                    </div>
                    <button
                        id="close-review-modal"
                        type="button"
                        aria-label="Tutup modal"
                        class="rounded border border-outline-variant p-1.5 text-on-surface-subtle hover:bg-surface-subtle"
                    >
                        <span class="material-symbols-outlined text-[18px]">close</span>
                    </button>
                </div>

                <dl class="rounded-md border border-outline-variant bg-surface-subtle p-gutter-sm flex flex-col gap-gutter-sm">
                    <div class="flex items-center justify-between gap-2">
                        <dt class="font-label text-label-sm text-on-surface-subtle">WhatsApp</dt>
                        <dd id="modal-participant-phone" class="font-label text-label-md text-on-surface tabular-nums">-</dd>
                    </div>
                    <div class="flex items-center justify-between gap-2 border-t border-outline-variant pt-gutter-sm">
                        <dt class="font-label text-label-sm text-on-surface-subtle">Nominal Tiket</dt>
                        <dd id="modal-participant-amount" class="font-title text-title-md text-primary tabular-nums">-</dd>
                    </div>
                </dl>

                <form id="modal-reject-form" method="POST" action="#" class="flex flex-col gap-1.5">
                    @csrf
                    <label class="flex flex-col gap-1.5">
                        <span
                            class="font-label text-label-sm text-on-surface"
                            data-design-text-token="label-sm"
                        >Alasan Penolakan (dikirim via email)</span>
                        <textarea
                            id="modal-rejection-reason"
                            name="rejection_reason"
                            rows="3"
                            placeholder="Opsional — diisi jika pembayaran ditolak (mis. nominal tidak sesuai atau bukti buram)"
                            class="w-full rounded border border-outline bg-surface px-3 py-2 font-body text-body-sm text-on-surface placeholder:text-on-surface-muted focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                        ></textarea>
                    </label>
                </form>
            </div>

            <div
                class="flex flex-col gap-gutter-sm pt-gutter-sm border-t border-outline-variant"
            >
                <form id="modal-approve-form" method="POST" action="#">
                    @csrf
                    <button
                        id="modal-approve-btn"
                        type="submit"
                        class="w-full inline-flex items-center justify-center gap-2 rounded bg-on-success-container px-4 py-3 text-surface font-label text-label-md hover:opacity-90"
                    >
                        <span class="material-symbols-outlined text-[18px]">check_circle</span>
                        Approve &amp; Kirim Tiket QR
                    </button>
                </form>
                <button
                    id="modal-reject-btn"
                    type="submit"
                    form="modal-reject-form"
                    class="w-full inline-flex items-center justify-center gap-2 rounded bg-on-error-container px-4 py-2.5 text-surface font-label text-label-md hover:opacity-90"
                >
                    <span class="material-symbols-outlined text-[18px]">cancel</span>
                    Reject Pembayaran
                </button>
            </div>
        </div>
    </div>
</div>
