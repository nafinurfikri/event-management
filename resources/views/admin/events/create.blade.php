<x-layouts.admin title="Buat Event Baru — EventHub">
    <header class="flex flex-wrap items-center justify-between gap-gutter-md">
        <div class="flex flex-col gap-1">
            <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 font-body text-body-sm text-on-surface-muted">
                <a href="{{ route('admin.events.index') }}" class="hover:text-primary">Dashboard Event</a>
                <span class="material-symbols-outlined text-[14px]" aria-hidden="true">chevron_right</span>
                <span>Buat Event Baru</span>
            </nav>
            <h1 class="font-headline text-headline-sm text-on-surface" data-design-text-token="headline-sm">
                Buat Event Baru
            </h1>
            <p class="font-body text-body-md text-on-surface-muted" data-design-text-token="body-md">
                Tautan registrasi publik akan otomatis dibuat setelah event disimpan.
            </p>
        </div>
    </header>

    <section
        aria-label="Form Event"
        class="rounded-lg border border-outline-variant bg-surface p-gutter-lg shadow-sm"
    >
        @include('admin.events._form')
    </section>
</x-layouts.admin>
