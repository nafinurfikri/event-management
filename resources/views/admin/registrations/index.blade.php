<x-layouts.admin title="Verifikasi Pembayaran — EventHub">
    @if (session('status'))
        <div
            role="status"
            class="flex items-center gap-2 rounded border border-success/30 bg-success-container px-gutter-md py-gutter-sm text-on-success-container"
        >
            <span class="material-symbols-outlined text-[18px] text-success shrink-0" aria-hidden="true">check_circle</span>
            <span class="font-body text-body-sm" data-design-text-token="body-sm">{{ session('status') }}</span>
        </div>
    @endif

    @if ($errors->any())
        <div
            role="alert"
            class="rounded border border-error/30 bg-error-container px-gutter-md py-gutter-sm text-on-error-container"
        >
            <ul class="list-disc pl-5 font-body text-body-sm" data-design-text-token="body-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="flex flex-col gap-1">
        <h1
            class="font-headline text-headline-lg text-on-surface"
            data-design-text-token="headline-lg"
        >
            Verifikasi Pembayaran &amp; Peserta
        </h1>
        <p
            class="font-body text-body-md text-on-surface-muted"
            data-design-text-token="body-md"
        >
            @if ($selectedEvent)
                {{ $selectedEvent->title }} · Periksa bukti transfer sebelum menerbitkan e-tiket QR Code.
            @else
                Belum ada event. Buat event terlebih dahulu untuk mulai menerima pendaftaran.
            @endif
        </p>
    </div>

    @if ($events->isNotEmpty())
        <form method="GET" action="{{ route('admin.registrations.index') }}" class="flex flex-wrap items-end gap-gutter-md">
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
            <input type="hidden" name="status" value="{{ $status }}" />
            <input type="hidden" name="search" value="{{ request('search') }}" />
        </form>
    @endif

    <section
        aria-label="Ringkasan Kuota dan Verifikasi"
        class="grid grid-cols-2 lg:grid-cols-4 gap-gutter-md items-stretch"
    >
        <article
            data-component-id="kpi-card-1"
            data-component-type="card"
            data-component-variant="elevated"
            class="h-full rounded-lg border border-outline-variant bg-surface p-gutter-md shadow-sm flex flex-col justify-between gap-gutter-sm"
        >
            <div class="flex items-center justify-between gap-2">
                <span class="font-label text-label-sm text-on-surface-muted" data-design-text-token="label-sm">Total Kuota</span>
                <span class="material-symbols-outlined text-[20px] text-primary" aria-hidden="true">groups</span>
            </div>
            <span class="font-headline text-headline-lg text-on-surface tabular-nums" data-design-text-token="headline-lg">{{ $selectedEvent?->quota ?? 0 }}</span>
        </article>

        <article
            data-component-id="kpi-card-2"
            data-component-type="card"
            data-component-variant="elevated"
            class="h-full rounded-lg border border-warning/40 bg-surface p-gutter-md shadow-sm flex flex-col justify-between gap-gutter-sm"
        >
            <div class="flex items-center justify-between gap-2">
                <span class="font-label text-label-sm text-on-warning-container" data-design-text-token="label-sm">Menunggu Verifikasi</span>
                <span class="material-symbols-outlined text-[20px] text-warning" aria-hidden="true">hourglass_top</span>
            </div>
            <span class="font-headline text-headline-lg text-on-warning-container tabular-nums" data-design-text-token="headline-lg">{{ $counts['pending'] }}</span>
        </article>

        <article
            data-component-id="kpi-card-3"
            data-component-type="card"
            data-component-variant="elevated"
            class="h-full rounded-lg border border-success/40 bg-surface p-gutter-md shadow-sm flex flex-col justify-between gap-gutter-sm"
        >
            <div class="flex items-center justify-between gap-2">
                <span class="font-label text-label-sm text-on-success-container" data-design-text-token="label-sm">Pembayaran Approved</span>
                <span class="material-symbols-outlined text-[20px] text-success" aria-hidden="true">check_circle</span>
            </div>
            <span class="font-headline text-headline-lg text-on-success-container tabular-nums" data-design-text-token="headline-lg">{{ $counts['approved'] }}</span>
        </article>

        <article
            data-component-id="kpi-card-4"
            data-component-type="card"
            data-component-variant="elevated"
            class="h-full rounded-lg border border-error/40 bg-surface p-gutter-md shadow-sm flex flex-col justify-between gap-gutter-sm"
        >
            <div class="flex items-center justify-between gap-2">
                <span class="font-label text-label-sm text-on-error-container" data-design-text-token="label-sm">Pembayaran Rejected</span>
                <span class="material-symbols-outlined text-[20px] text-error" aria-hidden="true">cancel</span>
            </div>
            <span class="font-headline text-headline-lg text-on-error-container tabular-nums" data-design-text-token="headline-lg">{{ $counts['rejected'] }}</span>
        </article>
    </section>

    <section
        aria-label="Tabel Verifikasi Peserta"
        data-component-id="card-verification-table"
        data-component-type="card"
        data-component-variant="elevated"
        class="rounded-lg border border-outline-variant bg-surface shadow-sm overflow-hidden flex flex-col"
    >
        <div
            class="p-gutter-md border-b border-outline-variant flex flex-wrap items-center justify-between gap-gutter-md"
        >
            <div
                role="tablist"
                aria-label="Filter Status Pembayaran"
                class="inline-flex items-center gap-1 rounded-md border border-outline-variant bg-surface-subtle p-1"
            >
                @foreach (['all' => 'Semua', 'pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected'] as $value => $label)
                    <a
                        href="{{ route('admin.registrations.index', array_filter(['event_id' => $selectedEvent?->id, 'status' => $value === 'all' ? null : $value, 'search' => request('search')])) }}"
                        role="tab"
                        aria-selected="{{ $status === $value ? 'true' : 'false' }}"
                        class="filter-tab rounded px-3 py-1.5 font-label text-label-sm {{ $status === $value ? 'bg-surface text-on-surface shadow-sm' : 'text-on-surface-subtle hover:text-on-surface' }}"
                    >
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            <form method="GET" action="{{ route('admin.registrations.index') }}" class="relative w-72">
                <input type="hidden" name="event_id" value="{{ $selectedEvent?->id }}" />
                <input type="hidden" name="status" value="{{ $status === 'all' ? '' : $status }}" />
                <span
                    class="material-symbols-outlined pointer-events-none absolute left-3 top-2.5 text-[18px] text-on-surface-muted"
                    aria-hidden="true"
                >search</span>
                <input
                    id="search-participant"
                    type="search"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari nama, email, atau kode tiket..."
                    class="w-full rounded border border-outline bg-surface py-2 pl-9 pr-3 font-body text-body-sm text-on-surface placeholder:text-on-surface-muted focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                />
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-outline-variant bg-surface-subtle">
                        <th scope="col" class="px-3 py-3 font-label text-label-sm text-on-surface-subtle" data-design-text-token="label-sm">Peserta</th>
                        <th scope="col" class="px-3 py-3 font-label text-label-sm text-on-surface-subtle" data-design-text-token="label-sm">Bukti Bayar</th>
                        <th scope="col" class="px-3 py-3 font-label text-label-sm text-on-surface-subtle" data-design-text-token="label-sm">Status</th>
                        <th scope="col" class="px-3 py-3 font-label text-label-sm text-on-surface-subtle" data-design-text-token="label-sm">Kode Tiket</th>
                        <th scope="col" class="px-3 py-3 font-label text-label-sm text-on-surface-subtle" data-design-text-token="label-sm">Email Terkirim</th>
                        <th scope="col" class="px-3 py-3 font-label text-label-sm text-on-surface-subtle text-right" data-design-text-token="label-sm">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($registrations as $registration)
                        @php
                            $proofUrl = route('admin.registrations.proof', $registration);
                            $proofExt = strtolower(pathinfo($registration->payment_proof ?? '', PATHINFO_EXTENSION));
                            $proofIsPdf = $proofExt === 'pdf';
                        @endphp
                        <tr class="participant-row hover:bg-surface-subtle/50">
                            <td class="px-3 py-3 align-middle">
                                <div class="flex flex-col">
                                    <span class="font-label text-label-md text-on-surface" data-design-text-token="label-md">{{ $registration->name }}</span>
                                    <span class="font-body text-body-sm text-on-surface-muted" data-design-text-token="body-sm">{{ $registration->email }} · {{ $registration->phone }}</span>
                                </div>
                            </td>
                            <td class="px-3 py-3 align-middle">
                                <button
                                    type="button"
                                    data-review-name="{{ e($registration->name) }}"
                                    data-review-email="{{ e($registration->email) }}"
                                    data-review-phone="{{ e($registration->phone) }}"
                                    data-review-amount="{{ $registration->event ? 'Rp '.number_format($registration->event->price, 0, ',', '.') : '-' }}"
                                    data-review-proof="{{ $proofUrl }}"
                                    data-review-proof-type="{{ $proofIsPdf ? 'pdf' : 'image' }}"
                                    data-review-proof-name="{{ e(basename($registration->payment_proof ?? 'bukti-bayar')) }}"
                                    data-review-approve="{{ route('admin.registrations.approve', $registration) }}"
                                    data-review-reject="{{ route('admin.registrations.reject', $registration) }}"
                                    data-review-status="{{ $registration->payment_status }}"
                                    class="btn-lihat-bukti inline-flex items-center gap-1 rounded border border-outline-variant bg-surface px-2.5 py-1.5 font-label text-label-sm text-primary hover:bg-primary-container"
                                    data-design-text-token="label-sm"
                                >
                                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">visibility</span>
                                    Lihat Bukti
                                </button>
                            </td>
                            <td class="px-3 py-3 align-middle">
                                @if ($registration->payment_status === 'pending')
                                    <span class="inline-flex items-center gap-1.5 rounded-full border border-warning/30 bg-warning-container px-2.5 py-0.5 font-label text-label-sm text-on-warning-container" data-design-text-token="label-sm">
                                        <span class="h-1.5 w-1.5 rounded-full bg-warning" aria-hidden="true"></span>
                                        Pending
                                    </span>
                                @elseif ($registration->payment_status === 'approved')
                                    <span class="inline-flex items-center gap-1.5 rounded-full border border-success/30 bg-success-container px-2.5 py-0.5 font-label text-label-sm text-on-success-container" data-design-text-token="label-sm">
                                        <span class="h-1.5 w-1.5 rounded-full bg-success" aria-hidden="true"></span>
                                        Approved
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-full border border-error/30 bg-error-container px-2.5 py-0.5 font-label text-label-sm text-on-error-container" data-design-text-token="label-sm">
                                        <span class="h-1.5 w-1.5 rounded-full bg-error" aria-hidden="true"></span>
                                        Rejected
                                    </span>
                                @endif
                            </td>
                            <td class="px-3 py-3 align-middle">
                                @if ($registration->ticket_code)
                                    <span class="font-mono text-mono-md text-on-surface tabular-nums" data-design-text-token="mono-md">{{ $registration->ticket_code }}</span>
                                @else
                                    <span class="font-mono text-mono-md text-on-surface-muted" data-design-text-token="mono-md">-</span>
                                @endif
                            </td>
                            <td class="px-3 py-3 align-middle">
                                @if ($registration->email_sent_at)
                                    <span class="font-body text-body-sm text-on-surface-subtle tabular-nums" data-design-text-token="body-sm">{{ $registration->email_sent_at->format('d M, H:i') }} WIB</span>
                                @else
                                    <span class="font-body text-body-sm text-on-surface-muted" data-design-text-token="body-sm">-</span>
                                @endif
                            </td>
                            <td class="px-3 py-3 align-middle text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    @if ($registration->payment_status !== 'approved')
                                        <form method="POST" action="{{ route('admin.registrations.approve', $registration) }}" onsubmit="return confirm('Setujui pembayaran dan kirim tiket QR ke peserta ini?');">
                                            @csrf
                                            <button
                                                type="submit"
                                                class="rounded border border-success/40 bg-success-container px-2.5 py-1 font-label text-label-sm text-on-success-container hover:bg-success/20"
                                                data-design-text-token="label-sm"
                                            >
                                                Approve
                                            </button>
                                        </form>
                                    @else
                                        <button
                                            type="button"
                                            disabled
                                            class="rounded border border-outline-variant bg-surface-subtle px-2.5 py-1 font-label text-label-sm text-on-surface-subtle cursor-not-allowed"
                                            data-design-text-token="label-sm"
                                        >
                                            Approve
                                        </button>
                                    @endif

                                    @if ($registration->payment_status !== 'rejected')
                                        <button
                                            type="button"
                                            data-review-name="{{ e($registration->name) }}"
                                            data-review-email="{{ e($registration->email) }}"
                                            data-review-phone="{{ e($registration->phone) }}"
                                            data-review-amount="{{ $registration->event ? 'Rp '.number_format($registration->event->price, 0, ',', '.') : '-' }}"
                                            data-review-proof="{{ $proofUrl }}"
                                            data-review-proof-type="{{ $proofIsPdf ? 'pdf' : 'image' }}"
                                            data-review-proof-name="{{ e(basename($registration->payment_proof ?? 'bukti-bayar')) }}"
                                            data-review-approve="{{ route('admin.registrations.approve', $registration) }}"
                                            data-review-reject="{{ route('admin.registrations.reject', $registration) }}"
                                            data-review-status="{{ $registration->payment_status }}"
                                            data-focus-reject="1"
                                            class="btn-lihat-bukti rounded border border-error/40 bg-error-container px-2.5 py-1 font-label text-label-sm text-on-error-container hover:bg-error/20"
                                            data-design-text-token="label-sm"
                                        >
                                            Reject
                                        </button>
                                    @else
                                        <button
                                            type="button"
                                            disabled
                                            class="rounded border border-outline-variant bg-surface-subtle px-2.5 py-1 font-label text-label-sm text-on-surface-subtle cursor-not-allowed"
                                            data-design-text-token="label-sm"
                                        >
                                            Reject
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-3 py-10 text-center">
                                <span class="font-body text-body-md text-on-surface-muted" data-design-text-token="body-md">Belum ada pendaftaran untuk filter ini.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($registrations->hasPages())
            <div class="px-gutter-md py-gutter-sm border-t border-outline-variant">
                {{ $registrations->links() }}
            </div>
        @endif
    </section>

    @include('admin.registrations._proof-modal')

    @push('scripts')
        <script>
            (function () {
                const modal = document.getElementById('review-modal-backdrop');
                if (!modal) return;

                const closeBtn = document.getElementById('close-review-modal');
                const modalName = document.getElementById('modal-participant-name');
                const modalEmail = document.getElementById('modal-participant-email');
                const modalPhone = document.getElementById('modal-participant-phone');
                const modalAmount = document.getElementById('modal-participant-amount');
                const receiptImg = document.getElementById('modal-receipt-img');
                const receiptPdf = document.getElementById('modal-receipt-pdf');
                const proofName = document.getElementById('modal-proof-name');
                const proofLink = document.getElementById('modal-proof-link');
                const zoomLevelEl = document.getElementById('zoom-level');
                const approveForm = document.getElementById('modal-approve-form');
                const rejectForm = document.getElementById('modal-reject-form');
                const rejectReason = document.getElementById('modal-rejection-reason');
                const approveBtn = document.getElementById('modal-approve-btn');
                const rejectBtn = document.getElementById('modal-reject-btn');
                let zoom = 100;

                function closeModal() {
                    modal.classList.add('hidden');
                    if (receiptImg) {
                        receiptImg.removeAttribute('src');
                    }
                    if (receiptPdf) {
                        receiptPdf.removeAttribute('src');
                    }
                }

                function openModal(btn) {
                    modalName.textContent = btn.dataset.reviewName || '-';
                    modalEmail.textContent = btn.dataset.reviewEmail || '-';
                    modalPhone.textContent = btn.dataset.reviewPhone || '-';
                    modalAmount.textContent = btn.dataset.reviewAmount || '-';
                    proofName.textContent = btn.dataset.reviewProofName || 'Bukti pembayaran';
                    proofLink.href = btn.dataset.reviewProof || '#';

                    const proofUrl = btn.dataset.reviewProof || '';
                    const proofType = btn.dataset.reviewProofType || 'image';
                    if (proofType === 'pdf') {
                        receiptImg.classList.add('hidden');
                        receiptPdf.classList.remove('hidden');
                        receiptPdf.src = proofUrl;
                    } else {
                        receiptPdf.classList.add('hidden');
                        receiptPdf.src = '';
                        receiptImg.classList.remove('hidden');
                        receiptImg.src = proofUrl;
                    }

                    zoom = 100;
                    receiptImg.style.transform = 'scale(1)';
                    zoomLevelEl.textContent = '100%';

                    approveForm.action = btn.dataset.reviewApprove || '#';
                    rejectForm.action = btn.dataset.reviewReject || '#';
                    rejectReason.value = '';

                    const status = btn.dataset.reviewStatus;
                    const approved = status === 'approved';
                    const rejected = status === 'rejected';
                    approveBtn.disabled = approved;
                    rejectBtn.disabled = rejected;
                    approveBtn.classList.toggle('opacity-50', approved);
                    approveBtn.classList.toggle('cursor-not-allowed', approved);
                    rejectBtn.classList.toggle('opacity-50', rejected);
                    rejectBtn.classList.toggle('cursor-not-allowed', rejected);

                    modal.classList.remove('hidden');
                    if (btn.dataset.focusReject === '1' && !rejected) {
                        rejectReason.focus();
                    }
                }

                document.querySelectorAll('.btn-lihat-bukti').forEach(function (btn) {
                    btn.addEventListener('click', function () { openModal(btn); });
                });

                closeBtn.addEventListener('click', closeModal);
                modal.addEventListener('click', function (e) {
                    if (e.target === modal) closeModal();
                });
                document.addEventListener('keydown', function (e) {
                    if (e.key === 'Escape' && !modal.classList.contains('hidden')) closeModal();
                });

                document.getElementById('zoom-in-btn').addEventListener('click', function () {
                    if (zoom < 160) zoom += 20;
                    receiptImg.style.transform = 'scale(' + (zoom / 100) + ')';
                    zoomLevelEl.textContent = zoom + '%';
                });
                document.getElementById('zoom-out-btn').addEventListener('click', function () {
                    if (zoom > 80) zoom -= 20;
                    receiptImg.style.transform = 'scale(' + (zoom / 100) + ')';
                    zoomLevelEl.textContent = zoom + '%';
                });
            })();
        </script>
    @endpush
</x-layouts.admin>
