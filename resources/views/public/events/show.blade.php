<x-layouts.public title="Pendaftaran Acara — {{ $event->title }}">
    @php
        $remaining = max(0, $event->quota - $event->active_registrations_count);
        $isFull = $remaining === 0;
    @endphp

    <main class="mx-auto w-full max-w-5xl">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
            <section
                aria-label="Detail Acara dan Informasi Pembayaran"
                data-component-id="card-event-details"
                data-component-type="card"
                data-component-variant="elevated"
                class="lg:col-span-5 rounded-lg border border-outline-variant bg-surface p-gutter-lg shadow-sm flex flex-col gap-gutter-lg"
            >
                <div
                    class="overflow-hidden rounded-md border border-outline-variant bg-surface-subtle"
                >
                    <div
                        class="w-full aspect-video flex items-center justify-center bg-primary-container"
                    >
                        <span
                            class="material-symbols-outlined text-[64px] text-primary"
                            aria-hidden="true"
                            >event</span
                        >
                    </div>
                </div>

                <div class="flex flex-col gap-gutter-sm items-start">
                    <span
                        data-component-id="badge-success"
                        data-component-type="badge"
                        data-component-variant="success"
                        role="status"
                        class="inline-flex items-center gap-1.5 rounded-full border px-3 py-1 {{ $isFull ? 'border-error/30 bg-error-container text-on-error-container' : 'border-success/30 bg-success-container text-on-success-container' }}"
                    >
                        <span
                            class="h-2 w-2 rounded-full {{ $isFull ? 'bg-error' : 'bg-success' }}"
                            aria-hidden="true"
                        ></span>
                        <span
                            class="font-label text-label-sm tabular-nums"
                            data-design-text-token="label-sm"
                            >{{ $isFull ? 'Kuota Penuh' : 'Sisa '.$remaining.' dari '.$event->quota.' Kuota' }}</span
                        >
                    </span>

                    <h1
                        class="font-headline text-headline-lg text-on-surface text-balance"
                        data-design-text-token="headline-lg"
                    >
                        {{ $event->title }}
                    </h1>

                    @if ($event->description)
                        <p
                            class="font-body text-body-md text-on-surface-subtle text-pretty"
                            data-design-text-token="body-md"
                        >
                            {{ $event->description }}
                        </p>
                    @endif
                </div>

                <div
                    class="flex flex-col gap-gutter-md border-t border-b border-outline-variant py-gutter-md"
                >
                    <div class="flex items-start gap-gutter-sm">
                        <span
                            class="material-symbols-outlined text-[20px] text-primary shrink-0 mt-0.5"
                            aria-hidden="true"
                            >calendar_today</span
                        >
                        <div class="flex flex-col">
                            <span
                                class="font-label text-label-md text-on-surface tabular-nums"
                                data-design-text-token="label-md"
                                >{{ $event->event_date?->locale('id')->translatedFormat('l, d F Y') }}</span
                            >
                            <span
                                class="font-body text-body-sm text-on-surface-muted tabular-nums"
                                data-design-text-token="body-sm"
                                >{{ $event->event_date?->format('H.i') }} WIB</span
                            >
                        </div>
                    </div>

                    <div class="flex items-start gap-gutter-sm">
                        <span
                            class="material-symbols-outlined text-[20px] text-primary shrink-0 mt-0.5"
                            aria-hidden="true"
                            >location_on</span
                        >
                        <div class="flex flex-col">
                            <span
                                class="font-label text-label-md text-on-surface"
                                data-design-text-token="label-md"
                                >{{ $event->location }}</span
                            >
                        </div>
                    </div>
                </div>

                <div
                    class="rounded-md border border-primary/20 bg-primary-container px-gutter-md py-gutter-md flex items-center justify-between gap-gutter-md"
                >
                    <div class="flex flex-col">
                        <span
                            class="font-label text-label-sm text-on-primary-container"
                            data-design-text-token="label-sm"
                            >Harga Tiket Reguler</span
                        >
                        <span
                            class="font-body text-body-sm text-on-surface-subtle"
                            data-design-text-token="body-sm"
                            >Termasuk e-sertifikat &amp; makan siang</span
                        >
                    </div>
                    <span
                        class="font-headline text-headline-md text-primary tabular-nums shrink-0"
                        data-design-text-token="headline-md"
                        >Rp{{ number_format($event->price, 0, ',', '.') }}</span
                    >
                </div>

                <article
                    data-component-id="card-outlined"
                    data-component-type="card"
                    data-component-variant="outlined"
                    class="rounded-md border border-outline-variant bg-surface-subtle p-gutter-md flex flex-col gap-gutter-md"
                >
                    <header
                        class="flex items-center justify-between gap-gutter-sm"
                    >
                        <div class="flex items-center gap-gutter-sm">
                            <span
                                class="material-symbols-outlined text-[20px] text-on-surface-subtle shrink-0"
                                aria-hidden="true"
                                >account_balance</span
                            >
                            <h2
                                class="font-title text-title-md text-on-surface"
                                data-design-text-token="title-md"
                            >
                                Instruksi Pembayaran
                            </h2>
                        </div>
                        <span
                            id="payment-method-badge"
                            class="shrink-0 rounded border border-outline-variant bg-surface px-2.5 py-0.5 font-label text-label-sm text-primary"
                            data-design-text-token="label-sm"
                            >{{ $event->price > 0 ? 'Transfer / E-Wallet / QRIS' : 'Gratis' }}</span
                        >
                    </header>

                    @if ($event->payment_instructions)
                        <div
                            class="flex flex-col gap-gutter-sm rounded border border-outline-variant bg-surface p-gutter-md"
                        >
                            <div
                                class="flex items-center justify-between gap-gutter-sm"
                            >
                                <div class="flex flex-col min-w-0">
                                    <span
                                        id="pay-number-label"
                                        class="font-label text-label-sm text-on-surface-muted"
                                        data-design-text-token="label-sm"
                                        >Detail Rekening / QRIS</span
                                    >
                                    <span
                                        id="payment-instructions-text"
                                        class="font-mono text-mono-md text-on-surface tabular-nums whitespace-pre-line"
                                        data-design-text-token="mono-md"
                                        >{{ $event->payment_instructions }}</span
                                    >
                                </div>
                                <button
                                    id="copy-account-btn"
                                    data-component-id="button-icon"
                                    data-component-type="button"
                                    data-component-variant="icon"
                                    type="button"
                                    aria-label="Salin instruksi pembayaran"
                                    class="cursor-pointer inline-flex items-center gap-1.5 rounded border border-outline-variant bg-surface px-3 py-1.5 text-on-surface-subtle transition-colors duration-state-change ease-state-change hover:bg-surface-subtle hover:text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
                                >
                                    <span
                                        id="copy-icon"
                                        class="material-symbols-outlined text-[16px]"
                                        aria-hidden="true"
                                        >content_copy</span
                                    >
                                    <span
                                        id="copy-label"
                                        class="font-label text-label-sm"
                                        data-design-text-token="label-sm"
                                        >Salin</span
                                    >
                                </button>
                            </div>
                        </div>
                    @endif

                    <p
                        class="font-body text-body-sm text-on-surface-subtle text-pretty"
                        data-design-text-token="body-sm"
                    >
                        @if ($event->price > 0)
                            Transfer tepat sebesar
                            <strong
                                class="font-semibold text-on-surface tabular-nums"
                                >Rp{{ number_format($event->price, 0, ',', '.') }}</strong
                            >
                            sesuai instruksi di atas, lalu unggah bukti
                            pembayaran.
                        @else
                            Unggah bukti pembayaran atau konfirmasi sesuai
                            instruksi panitia.
                        @endif
                    </p>
                </article>
            </section>

            <section
                aria-label="Formulir Pendaftaran Peserta"
                data-component-id="card-registration-form"
                data-component-type="card"
                data-component-variant="elevated"
                class="lg:col-span-7 rounded-lg border border-outline-variant bg-surface p-gutter-xl shadow-sm flex flex-col gap-gutter-lg"
            >
                <header
                    class="flex flex-col gap-gutter-xs border-b border-outline-variant pb-gutter-md"
                >
                    <h2
                        class="font-headline text-headline-md text-on-surface"
                        data-design-text-token="headline-md"
                    >
                        Formulir Pendaftaran
                    </h2>
                    <p
                        class="font-body text-body-md text-on-surface-muted text-pretty"
                        data-design-text-token="body-md"
                    >
                        Lengkapi data peserta dan unggah bukti transfer
                        untuk konfirmasi kursi Anda.
                    </p>
                </header>

                @foreach (['event', 'quota'] as $field)
                    @error($field)
                        <div
                            role="alert"
                            class="flex items-center gap-2 rounded border border-error/30 bg-error-container px-3 py-2 text-on-error-container"
                        >
                            <span
                                class="material-symbols-outlined text-[18px] text-error shrink-0"
                                aria-hidden="true"
                                >error</span
                            >
                            <span class="font-body text-body-sm">{{ $message }}</span>
                        </div>
                    @enderror
                @endforeach

                <form
                    id="registration-form"
                    method="POST"
                    action="{{ route('public.events.store', ['event' => $event->slug]) }}"
                    enctype="multipart/form-data"
                    class="flex flex-col gap-gutter-lg"
                    novalidate
                >
                    @csrf

                    <label
                        data-component-id="input-field-text"
                        data-component-type="input-field"
                        data-component-variant="text"
                        class="flex flex-col gap-1.5"
                    >
                        <span
                            class="font-label text-label-md text-on-surface"
                            data-design-text-token="label-md"
                            >Nama Lengkap</span
                        >
                        <input
                            id="input-fullname"
                            name="name"
                            type="text"
                            required
                            value="{{ old('name') }}"
                            placeholder="Masukkan nama lengkap anda"
                            @error('name') aria-invalid="true" @enderror
                            class="w-full rounded border bg-surface px-3.5 py-2.5 font-body text-body-md text-on-surface placeholder:text-on-surface-muted transition-colors duration-state-change ease-state-change focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 {{ $errors->has('name') ? 'border-error' : 'border-outline' }}"
                        />
                        <span
                            class="font-body text-body-sm text-on-surface-muted"
                            data-design-text-token="body-sm"
                            >Nama akan dicetak pada e-tiket dan
                            sertifikat kehadiran.</span
                        >
                        <span
                            id="error-fullname"
                            role="alert"
                            class="font-body text-body-sm text-on-error-container {{ $errors->has('name') ? '' : 'hidden' }}"
                            data-design-text-token="body-sm"
                            >{{ $errors->first('name') ?: 'Nama lengkap wajib diisi.' }}</span
                        >
                    </label>

                    <label
                        data-component-id="input-field-email"
                        data-component-type="input-field"
                        data-component-variant="with-icon"
                        class="flex flex-col gap-1.5"
                    >
                        <span
                            class="font-label text-label-md text-on-surface"
                            data-design-text-token="label-md"
                            >Alamat Email</span
                        >
                        <div class="relative flex items-center">
                            <span
                                class="material-symbols-outlined pointer-events-none absolute left-3 text-[18px] text-on-surface-muted"
                                aria-hidden="true"
                                >mail</span
                            >
                            <input
                                id="input-email"
                                name="email"
                                type="email"
                                inputmode="email"
                                required
                                value="{{ old('email') }}"
                                placeholder="email@gmail.com"
                                @error('email') aria-invalid="true" @enderror
                                class="w-full rounded border bg-surface py-2.5 pl-10 pr-3.5 font-body text-body-md text-on-surface placeholder:text-on-surface-muted transition-colors duration-state-change ease-state-change focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 {{ $errors->has('email') ? 'border-error' : 'border-outline' }}"
                            />
                        </div>
                        <span
                            class="font-body text-body-sm text-on-surface-muted text-pretty"
                            data-design-text-token="body-sm"
                            >1 email berlaku untuk 1 pendaftaran; dapat
                            daftar ulang jika pembayaran sebelumnya
                            ditolak</span
                        >
                        <span
                            id="error-email"
                            role="alert"
                            class="font-body text-body-sm text-on-error-container {{ $errors->has('email') ? '' : 'hidden' }}"
                            data-design-text-token="body-sm"
                            >{{ $errors->first('email') ?: 'Masukkan alamat email yang valid.' }}</span
                        >
                    </label>

                    <label
                        data-component-id="input-field-phone"
                        data-component-type="input-field"
                        data-component-variant="with-icon"
                        class="flex flex-col gap-1.5"
                    >
                        <span
                            class="font-label text-label-md text-on-surface"
                            data-design-text-token="label-md"
                            >Nomor WhatsApp / HP</span
                        >
                        <div class="relative flex items-center">
                            <span
                                class="material-symbols-outlined pointer-events-none absolute left-3 text-[18px] text-on-surface-muted"
                                aria-hidden="true"
                                >call</span
                            >
                            <input
                                id="input-phone"
                                name="phone"
                                type="tel"
                                inputmode="numeric"
                                required
                                value="{{ old('phone') }}"
                                placeholder="0812-3456-7890"
                                @error('phone') aria-invalid="true" @enderror
                                class="w-full rounded border bg-surface py-2.5 pl-10 pr-3.5 font-body text-body-md text-on-surface placeholder:text-on-surface-muted transition-colors duration-state-change ease-state-change focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 tabular-nums {{ $errors->has('phone') ? 'border-error' : 'border-outline' }}"
                            />
                        </div>
                        <span
                            id="error-phone"
                            role="alert"
                            class="font-body text-body-sm text-on-error-container {{ $errors->has('phone') ? '' : 'hidden' }}"
                            data-design-text-token="body-sm"
                            >{{ $errors->first('phone') ?: 'Nomor WhatsApp wajib diisi.' }}</span
                        >
                    </label>

                    <div class="flex flex-col gap-1.5">
                        <span
                            class="font-label text-label-md text-on-surface"
                            data-design-text-token="label-md"
                            >Bukti Pembayaran</span
                        >

                        <div
                            id="dropzone"
                            tabindex="0"
                            role="button"
                            aria-label="Upload Bukti Pembayaran — JPG, PNG, PDF maks. 2MB"
                            class="relative flex flex-col items-center justify-center gap-gutter-sm rounded-md border-2 border-dashed bg-surface-subtle px-gutter-lg py-gutter-lg text-center cursor-pointer transition-colors duration-surface-enter ease-surface-enter hover:border-primary hover:bg-primary-container/40 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary {{ $errors->has('payment_proof') ? 'border-error' : 'border-outline' }}"
                        >
                            <input
                                id="file-input"
                                name="payment_proof"
                                type="file"
                                accept=".jpg,.jpeg,.png,.pdf,image/jpeg,image/png,application/pdf"
                                class="sr-only"
                            />
                            <div
                                class="flex h-11 w-11 items-center justify-center rounded-full bg-surface border border-outline-variant shadow-sm"
                            >
                                <span
                                    class="material-symbols-outlined text-[22px] text-primary"
                                    aria-hidden="true"
                                    >cloud_upload</span
                                >
                            </div>
                            <div class="flex flex-col gap-1">
                                <span
                                    class="font-label text-label-lg text-on-surface"
                                    data-design-text-token="label-lg"
                                    >Upload Bukti Pembayaran — JPG, PNG,
                                    PDF maks. 2MB</span
                                >
                                <span
                                    class="font-body text-body-sm text-on-surface-subtle"
                                    data-design-text-token="body-sm"
                                    >Seret &amp; lepas file di sini,
                                    atau klik untuk memilih dari
                                    perangkat</span
                                >
                            </div>
                        </div>

                        <div
                            id="file-preview"
                            class="hidden items-center justify-between gap-gutter-md rounded-md border border-success/40 bg-success-container/60 p-gutter-md"
                        >
                            <div
                                class="flex items-center gap-gutter-md min-w-0"
                            >
                                <div
                                    id="preview-thumb-wrap"
                                    class="flex h-12 w-12 shrink-0 items-center justify-center overflow-hidden rounded border border-outline-variant bg-surface"
                                >
                                    <img
                                        id="preview-img"
                                        src
                                        alt="Preview bukti transfer"
                                        class="hidden h-full w-full object-cover"
                                    />
                                    <span
                                        id="preview-pdf-icon"
                                        class="material-symbols-outlined text-[24px] text-primary"
                                        aria-hidden="true"
                                        >receipt_long</span
                                    >
                                </div>
                                <div class="flex flex-col min-w-0">
                                    <span
                                        id="preview-filename"
                                        class="font-label text-label-md text-on-surface truncate"
                                        data-design-text-token="label-md"
                                    ></span>
                                    <div
                                        class="flex items-center gap-2"
                                    >
                                        <span
                                            id="preview-filesize"
                                            class="font-body text-body-sm text-on-surface-subtle tabular-nums"
                                            data-design-text-token="body-sm"
                                        ></span>
                                        <span
                                            class="inline-flex items-center gap-1 font-label text-label-sm text-on-success-container"
                                            data-design-text-token="label-sm"
                                        >
                                            <span
                                                class="material-symbols-outlined text-[14px] text-success"
                                                aria-hidden="true"
                                                >check_circle</span
                                            >
                                            File Valid
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <button
                                id="remove-file-btn"
                                type="button"
                                aria-label="Hapus file bukti pembayaran"
                                class="inline-flex items-center justify-center rounded border border-outline-variant bg-surface p-2 text-on-surface-subtle transition-colors duration-state-change ease-state-change hover:border-error hover:text-error focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
                            >
                                <span
                                    class="material-symbols-outlined text-[18px]"
                                    aria-hidden="true"
                                    >delete</span
                                >
                            </button>
                        </div>

                        <div
                            id="file-error"
                            role="alert"
                            class="{{ $errors->has('payment_proof') ? 'flex' : 'hidden' }} items-center gap-2 rounded border border-error/30 bg-error-container px-3 py-2 text-on-error-container"
                        >
                            <span
                                class="material-symbols-outlined text-[18px] text-error shrink-0"
                                aria-hidden="true"
                                >error</span
                            >
                            <span
                                id="file-error-text"
                                class="font-body text-body-sm"
                                data-design-text-token="body-sm"
                                >{{ $errors->first('payment_proof') ?: 'Format file harus JPG, PNG, atau PDF dengan ukuran maksimal 2MB.' }}</span
                            >
                        </div>
                    </div>

                    <div class="pt-gutter-xs flex flex-col gap-gutter-sm">
                        <button
                            id="submit-btn"
                            data-component-id="button-primary"
                            data-component-type="button"
                            data-component-variant="primary"
                            type="submit"
                            @if ($isFull) disabled @endif
                            class="cursor-pointer w-full inline-flex items-center justify-center gap-2 rounded bg-primary px-5 py-3.5 text-on-primary shadow-sm transition-colors duration-state-change ease-state-change hover:bg-primary-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 active:bg-primary-hover disabled:cursor-not-allowed disabled:opacity-60"
                        >
                            <span
                                class="font-label text-label-lg"
                                data-design-text-token="label-lg"
                                >{{ $isFull ? 'Kuota Penuh' : 'Daftar & Kirim Bukti Pembayaran' }}</span
                            >
                        </button>
                        <p
                            class="text-center font-body text-body-sm text-on-surface-muted"
                            data-design-text-token="body-sm"
                        >
                            Konfirmasi e-tiket dikirim maksimal 1×24 jam
                            setelah verifikasi pembayaran.
                        </p>
                    </div>
                </form>
            </section>
        </div>
    </main>

    @push('scripts')
        <script>
            (function () {
                const copyBtn = document.getElementById("copy-account-btn");
                const copyIcon = document.getElementById("copy-icon");
                const copyLabel = document.getElementById("copy-label");
                const copyTextEl = document.getElementById("payment-instructions-text");

                if (copyBtn && copyTextEl) {
                    copyBtn.addEventListener("click", function () {
                        const text = copyTextEl.textContent.trim();
                        if (!text) return;

                        if (navigator.clipboard && navigator.clipboard.writeText) {
                            navigator.clipboard
                                .writeText(text)
                                .catch(function () {});
                        }

                        copyIcon.textContent = "check";
                        copyIcon.classList.add("text-success");
                        copyLabel.textContent = "Tersalin";
                        copyLabel.classList.add("text-on-success-container");
                        setTimeout(function () {
                            copyIcon.textContent = "content_copy";
                            copyIcon.classList.remove("text-success");
                            copyLabel.textContent = "Salin";
                            copyLabel.classList.remove("text-on-success-container");
                        }, 2000);
                    });
                }

                const form = document.getElementById("registration-form");
                const dropzone = document.getElementById("dropzone");
                const fileInput = document.getElementById("file-input");
                const filePreview = document.getElementById("file-preview");
                const previewImg = document.getElementById("preview-img");
                const previewPdfIcon = document.getElementById("preview-pdf-icon");
                const previewFilename = document.getElementById("preview-filename");
                const previewFilesize = document.getElementById("preview-filesize");
                const removeFileBtn = document.getElementById("remove-file-btn");
                const fileError = document.getElementById("file-error");
                const fileErrorText = document.getElementById("file-error-text");
                let selectedFile = null;

                function formatBytes(bytes) {
                    if (bytes < 1024) return bytes + " B";
                    if (bytes < 1024 * 1024)
                        return Math.round(bytes / 1024) + " KB";
                    return (bytes / (1024 * 1024)).toFixed(2) + " MB";
                }

                function showError(msg) {
                    fileErrorText.textContent = msg;
                    fileError.classList.remove("hidden");
                    fileError.classList.add("flex");
                    dropzone.classList.add("border-error");
                }

                function clearError() {
                    fileError.classList.add("hidden");
                    fileError.classList.remove("flex");
                    fileErrorText.textContent =
                        "Format file harus JPG, PNG, atau PDF dengan ukuran maksimal 2MB.";
                    dropzone.classList.remove("border-error");
                }

                function handleFile(file) {
                    clearError();
                    if (!file) return;

                    const allowed = [
                        "image/jpeg",
                        "image/png",
                        "application/pdf",
                    ];
                    const maxSize = 2 * 1024 * 1024;

                    if (!allowed.includes(file.type)) {
                        showError(
                            "Format tidak didukung. Gunakan file JPG, PNG, atau PDF.",
                        );
                        fileInput.value = "";
                        selectedFile = null;
                        return;
                    }

                    if (file.size > maxSize) {
                        showError("Ukuran file melebihi batas maksimal 2MB.");
                        fileInput.value = "";
                        selectedFile = null;
                        return;
                    }

                    selectedFile = file;
                    previewFilename.textContent = file.name;
                    previewFilesize.textContent = formatBytes(file.size);

                    if (file.type === "application/pdf") {
                        previewImg.classList.add("hidden");
                        previewPdfIcon.classList.remove("hidden");
                    } else {
                        previewPdfIcon.classList.add("hidden");
                        const reader = new FileReader();
                        reader.onload = function (e) {
                            previewImg.src = e.target.result;
                            previewImg.classList.remove("hidden");
                        };
                        reader.readAsDataURL(file);
                    }

                    dropzone.classList.add("hidden");
                    filePreview.classList.remove("hidden");
                    filePreview.classList.add("flex");
                }

                dropzone.addEventListener("click", function () {
                    fileInput.click();
                });

                dropzone.addEventListener("keydown", function (e) {
                    if (e.key === "Enter" || e.key === " ") {
                        e.preventDefault();
                        fileInput.click();
                    }
                });

                dropzone.addEventListener("dragover", function (e) {
                    e.preventDefault();
                    dropzone.classList.add(
                        "border-primary",
                        "bg-primary-container/40",
                    );
                });

                dropzone.addEventListener("dragleave", function () {
                    dropzone.classList.remove(
                        "border-primary",
                        "bg-primary-container/40",
                    );
                });

                dropzone.addEventListener("drop", function (e) {
                    e.preventDefault();
                    dropzone.classList.remove(
                        "border-primary",
                        "bg-primary-container/40",
                    );
                    if (e.dataTransfer.files && e.dataTransfer.files.length > 0) {
                        fileInput.files = e.dataTransfer.files;
                        handleFile(e.dataTransfer.files[0]);
                    }
                });

                fileInput.addEventListener("change", function () {
                    if (fileInput.files && fileInput.files.length > 0) {
                        handleFile(fileInput.files[0]);
                    }
                });

                removeFileBtn.addEventListener("click", function () {
                    selectedFile = null;
                    fileInput.value = "";
                    previewImg.src = "";
                    previewImg.classList.add("hidden");
                    filePreview.classList.add("hidden");
                    filePreview.classList.remove("flex");
                    dropzone.classList.remove("hidden");
                    clearError();
                });

                if (!form) return;

                const fullname = document.getElementById("input-fullname");
                const email = document.getElementById("input-email");
                const phone = document.getElementById("input-phone");
                const errName = document.getElementById("error-fullname");
                const errEmail = document.getElementById("error-email");
                const errPhone = document.getElementById("error-phone");

                function toggleFieldError(input, errorEl, message) {
                    if (message) {
                        errorEl.textContent = message;
                        errorEl.classList.remove("hidden");
                        input.setAttribute("aria-invalid", "true");
                        input.classList.add("border-error");
                        input.classList.remove("border-outline");
                        return false;
                    }

                    errorEl.classList.add("hidden");
                    input.removeAttribute("aria-invalid");
                    input.classList.remove("border-error");
                    input.classList.add("border-outline");
                    return true;
                }

                form.addEventListener("submit", function (e) {
                    let valid = true;

                    valid =
                        toggleFieldError(
                            fullname,
                            errName,
                            fullname.value.trim().length > 1
                                ? ""
                                : "Nama lengkap wajib diisi.",
                        ) && valid;

                    valid =
                        toggleFieldError(
                            email,
                            errEmail,
                            /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim())
                                ? ""
                                : "Masukkan alamat email yang valid.",
                        ) && valid;

                    valid =
                        toggleFieldError(
                            phone,
                            errPhone,
                            phone.value.trim().length >= 8
                                ? ""
                                : "Nomor WhatsApp wajib diisi.",
                        ) && valid;

                    if (!selectedFile || !fileInput.files.length) {
                        showError(
                            "Silakan unggah bukti pembayaran terlebih dahulu.",
                        );
                        valid = false;
                    }

                    if (!valid) e.preventDefault();
                });
            })();
        </script>
    @endpush
</x-layouts.public>
