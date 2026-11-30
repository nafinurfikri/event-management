@php($isEditing = isset($event))

<form
    method="POST"
    action="{{ $isEditing ? route('admin.events.update', $event) : route('admin.events.store') }}"
    class="flex flex-col gap-gutter-lg"
>
    @csrf
    @if ($isEditing)
        @method('PUT')
    @endif

    <div class="grid grid-cols-1 gap-gutter-md md:grid-cols-2">
        <label class="flex flex-col gap-1.5 md:col-span-2">
            <span class="font-label text-label-md text-on-surface" data-design-text-token="label-md">
                Nama Event <span class="text-error">*</span>
            </span>
            <input
                type="text"
                name="title"
                required
                maxlength="255"
                value="{{ old('title', $event->title ?? '') }}"
                placeholder="Contoh: Frontend Meetup #14"
                class="w-full rounded border border-outline bg-surface px-3.5 py-2.5 font-body text-body-md text-on-surface placeholder:text-on-surface-muted transition-colors duration-state-change ease-state-change focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
            />
            @error('title')
                <span role="alert" class="font-body text-body-sm text-on-error-container">{{ $message }}</span>
            @enderror
        </label>

        <label class="flex flex-col gap-1.5 md:col-span-2">
            <span class="font-label text-label-md text-on-surface" data-design-text-token="label-md">Deskripsi</span>
            <textarea
                name="description"
                rows="3"
                placeholder="Ringkasan singkat acara untuk halaman pendaftaran peserta."
                class="w-full resize-y rounded border border-outline bg-surface px-3.5 py-2.5 font-body text-body-md text-on-surface placeholder:text-on-surface-muted transition-colors duration-state-change ease-state-change focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
            >{{ old('description', $event->description ?? '') }}</textarea>
            @error('description')
                <span role="alert" class="font-body text-body-sm text-on-error-container">{{ $message }}</span>
            @enderror
        </label>

        <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-md text-on-surface" data-design-text-token="label-md">
                Lokasi <span class="text-error">*</span>
            </span>
            <input
                type="text"
                name="location"
                required
                maxlength="255"
                value="{{ old('location', $event->location ?? '') }}"
                placeholder="Contoh: Aula SMK TI Dwiguna"
                class="w-full rounded border border-outline bg-surface px-3.5 py-2.5 font-body text-body-md text-on-surface placeholder:text-on-surface-muted transition-colors duration-state-change ease-state-change focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
            />
            @error('location')
                <span role="alert" class="font-body text-body-sm text-on-error-container">{{ $message }}</span>
            @enderror
        </label>

        <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-md text-on-surface" data-design-text-token="label-md">
                Tanggal & Waktu <span class="text-error">*</span>
            </span>
            <input
                type="datetime-local"
                name="event_date"
                required
                value="{{ old('event_date', isset($event) && $event->event_date ? $event->event_date->format('Y-m-d\TH:i') : '') }}"
                class="w-full rounded border border-outline bg-surface px-3.5 py-2.5 font-body text-body-md text-on-surface tabular-nums transition-colors duration-state-change ease-state-change focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
            />
            @error('event_date')
                <span role="alert" class="font-body text-body-sm text-on-error-container">{{ $message }}</span>
            @enderror
        </label>

        <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-md text-on-surface" data-design-text-token="label-md">
                Kuota Peserta <span class="text-error">*</span>
            </span>
            <input
                type="number"
                name="quota"
                required
                min="1"
                value="{{ old('quota', $event->quota ?? 100) }}"
                class="w-full rounded border border-outline bg-surface px-3.5 py-2.5 font-body text-body-md text-on-surface tabular-nums transition-colors duration-state-change ease-state-change focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
            />
            @error('quota')
                <span role="alert" class="font-body text-body-sm text-on-error-container">{{ $message }}</span>
            @enderror
        </label>

        <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-md text-on-surface" data-design-text-token="label-md">
                Biaya Pendaftaran (Rp) <span class="text-error">*</span>
            </span>
            <input
                type="number"
                name="price"
                required
                min="0"
                step="1"
                value="{{ old('price', $event->price ?? 0) }}"
                class="w-full rounded border border-outline bg-surface px-3.5 py-2.5 font-body text-body-md text-on-surface tabular-nums transition-colors duration-state-change ease-state-change focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
            />
            @error('price')
                <span role="alert" class="font-body text-body-sm text-on-error-container">{{ $message }}</span>
            @enderror
        </label>

        <label class="flex flex-col gap-1.5 md:col-span-2">
            <span class="font-label text-label-md text-on-surface" data-design-text-token="label-md">
                Instruksi Pembayaran
            </span>
            <textarea
                name="payment_instructions"
                rows="3"
                placeholder="Contoh: Transfer ke BCA 1234567890 a.n. Panitia atau scan QRIS di poster."
                class="w-full resize-y rounded border border-outline bg-surface px-3.5 py-2.5 font-body text-body-md text-on-surface placeholder:text-on-surface-muted transition-colors duration-state-change ease-state-change focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
            >{{ old('payment_instructions', $event->payment_instructions ?? '') }}</textarea>
            @error('payment_instructions')
                <span role="alert" class="font-body text-body-sm text-on-error-container">{{ $message }}</span>
            @enderror
        </label>
    </div>

    <div class="flex items-center justify-between gap-gutter-md rounded border border-outline-variant bg-surface-subtle px-gutter-md py-gutter-sm">
        <div class="flex flex-col">
            <span class="font-label text-label-md text-on-surface" data-design-text-token="label-md">Status Event</span>
            <span class="font-body text-body-sm text-on-surface-muted" data-design-text-token="body-sm">
                Nonaktifkan untuk menutup pendaftaran publik sementara waktu.
            </span>
        </div>
        <label class="relative inline-flex shrink-0 cursor-pointer items-center">
            <input
                type="hidden"
                name="is_active"
                value="0"
            />
            <input
                type="checkbox"
                name="is_active"
                value="1"
                class="peer sr-only"
                @checked(old('is_active', $event->is_active ?? true))
            />
            <span class="inline-flex h-6 w-11 items-center rounded-full bg-outline-variant p-0.5 transition-colors duration-state-change ease-state-change peer-checked:bg-success"></span>
            <span class="toggle-knob pointer-events-none absolute left-0.5 h-5 w-5 translate-x-0 rounded-full bg-surface shadow-sm transition-transform duration-state-change ease-state-change peer-checked:translate-x-5"></span>
        </label>
    </div>

    <div class="flex items-center justify-end gap-gutter-sm border-t border-outline-variant pt-gutter-md">
        <a
            href="{{ route('admin.events.index') }}"
            class="inline-flex items-center gap-1.5 rounded border border-outline-variant bg-surface px-4 py-2 font-label text-label-md text-on-surface-subtle transition-colors duration-state-change ease-state-change hover:bg-surface-subtle hover:text-on-surface focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
        >
            Batal
        </a>
        <button
            type="submit"
            class="inline-flex items-center gap-2 rounded bg-primary px-4 py-2 font-label text-label-md text-on-primary shadow-sm transition-colors duration-state-change ease-state-change hover:bg-primary-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2"
        >
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">save</span>
            {{ $isEditing ? 'Simpan Perubahan' : 'Buat Event' }}
        </button>
    </div>
</form>
