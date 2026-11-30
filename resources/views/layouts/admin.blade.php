<!doctype html>
<html lang="id">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>{{ $title ?? 'Admin Panel — EventHub' }}</title>
        <link rel="preconnect" href="https://fonts.googleapis.com" />
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
        <link
            href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;600&display=swap"
            rel="stylesheet"
        />
        <link
            href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block"
            rel="stylesheet"
        />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-background text-on-background antialiased font-sans">
        <div class="min-h-screen flex bg-background">
            <aside
                class="w-56 shrink-0 min-h-screen border-r border-outline-variant bg-surface flex flex-col justify-between"
            >
                <div class="flex flex-col">
                    <div
                        class="h-16 px-gutter-md border-b border-outline-variant flex items-center gap-gutter-sm"
                    >
                        <div
                            class="flex h-9 w-9 items-center justify-center rounded bg-primary text-on-primary shrink-0"
                        >
                            <span
                                class="material-symbols-outlined text-[20px]"
                                aria-hidden="true"
                            >qr_code_2</span>
                        </div>
                        <div class="flex flex-col min-w-0">
                            <span
                                class="font-title text-title-md text-on-surface truncate"
                                data-design-text-token="title-md"
                            >EventHub</span>
                            <span
                                class="font-label text-label-sm text-on-surface-muted"
                                data-design-text-token="label-sm"
                            >Admin Panel</span>
                        </div>
                    </div>

                    <nav
                        aria-label="Navigasi Admin"
                        class="p-3 flex flex-col gap-1"
                    >
                        <a
                            href="{{ route('admin.events.index') }}"
                            @class([
                                'flex items-center gap-gutter-sm rounded px-3 py-2.5 font-label text-label-md transition-colors duration-state-change ease-state-change',
                                'bg-primary-container text-on-primary-container' => request()->is('admin', 'admin/events*'),
                                'text-on-surface-subtle hover:bg-surface-subtle hover:text-on-surface' => ! request()->is('admin', 'admin/events*'),
                            ])
                        >
                            <span
                                class="material-symbols-outlined text-[20px] shrink-0 {{ request()->is('admin', 'admin/events*') ? 'text-primary' : '' }}"
                                aria-hidden="true"
                            >event</span>
                            <span data-design-text-token="label-md">Dashboard Event</span>
                        </a>

                        <a
                            href="{{ route('admin.registrations.index') }}"
                            @class([
                                'flex items-center gap-gutter-sm rounded px-3 py-2.5 font-label text-label-md transition-colors duration-state-change ease-state-change',
                                'bg-primary-container text-on-primary-container' => request()->is('admin/registrations*'),
                                'text-on-surface-subtle hover:bg-surface-subtle hover:text-on-surface' => ! request()->is('admin/registrations*'),
                            ])
                        >
                            <span
                                class="material-symbols-outlined text-[20px] shrink-0 {{ request()->is('admin/registrations*') ? 'text-primary' : '' }}"
                                aria-hidden="true"
                            >receipt_long</span>
                            <span
                                class="truncate"
                                data-design-text-token="label-md"
                            >Verifikasi Pembayaran</span>
                        </a>

                        <a
                            href="{{ route('admin.scanner-links.index') }}"
                            @class([
                                'flex items-center gap-gutter-sm rounded px-3 py-2.5 font-label text-label-md transition-colors duration-state-change ease-state-change',
                                'bg-primary-container text-on-primary-container' => request()->is('admin/scanner-links*'),
                                'text-on-surface-subtle hover:bg-surface-subtle hover:text-on-surface' => ! request()->is('admin/scanner-links*'),
                            ])
                        >
                            <span
                                class="material-symbols-outlined text-[20px] shrink-0 {{ request()->is('admin/scanner-links*') ? 'text-primary' : '' }}"
                                aria-hidden="true"
                            >qr_code_scanner</span>
                            <span data-design-text-token="label-md">Link Scanner</span>
                        </a>

                        <a
                            href="{{ route('admin.reports.index') }}"
                            @class([
                                'flex items-center gap-gutter-sm rounded px-3 py-2.5 font-label text-label-md transition-colors duration-state-change ease-state-change',
                                'bg-primary-container text-on-primary-container' => request()->is('admin/reports*'),
                                'text-on-surface-subtle hover:bg-surface-subtle hover:text-on-surface' => ! request()->is('admin/reports*'),
                            ])
                        >
                            <span
                                class="material-symbols-outlined text-[20px] shrink-0 {{ request()->is('admin/reports*') ? 'text-primary' : '' }}"
                                aria-hidden="true"
                            >bar_chart</span>
                            <span data-design-text-token="label-md">Laporan Kehadiran</span>
                        </a>
                    </nav>
                </div>

                <div class="p-3 border-t border-outline-variant">
                    <div
                        class="rounded-md bg-surface-subtle border border-outline-variant p-gutter-sm flex items-center gap-gutter-sm"
                    >
                        <span
                            class="material-symbols-outlined text-[18px] text-primary shrink-0"
                            aria-hidden="true"
                        >verified_user</span>
                        <span
                            class="font-body text-body-sm text-on-surface-subtle"
                            data-design-text-token="body-sm"
                        >Admin Aktif</span>
                    </div>
                </div>
            </aside>

            <div class="flex-1 min-w-0 flex flex-col">
                <header
                    class="h-16 border-b border-outline-variant bg-surface px-gutter-lg flex items-center justify-between gap-gutter-md"
                >
                    <div class="flex items-center gap-gutter-sm">
                        <span
                            class="font-body text-body-md text-on-surface-muted"
                            data-design-text-token="body-md"
                        >Panel Kontrol Penyelenggara</span>
                    </div>

                    <div class="flex items-center gap-gutter-md">
                        <div class="flex items-center gap-gutter-sm">
                            <div
                                class="flex h-9 w-9 items-center justify-center rounded-full bg-primary-container text-on-primary-container font-label text-label-md"
                                data-design-text-token="label-md"
                            >
                                {{ strtoupper(mb_substr(Auth::user()?->name ?? 'Admin', 0, 2)) }}
                            </div>
                            <div class="flex flex-col">
                                <span
                                    class="font-label text-label-md text-on-surface"
                                    data-design-text-token="label-md"
                                >{{ Auth::user()?->name ?? 'Admin' }}</span>
                                <span
                                    class="font-body text-body-sm text-on-surface-muted"
                                    data-design-text-token="body-sm"
                                >{{ Auth::user()?->email ?? 'admin@eventapp.test' }}</span>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button
                                type="submit"
                                class="inline-flex items-center gap-1.5 rounded border border-outline-variant bg-surface px-3 py-1.5 font-label text-label-md text-on-surface-subtle transition-colors duration-state-change ease-state-change hover:bg-surface-subtle hover:text-on-surface focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
                            >
                                <span
                                    class="material-symbols-outlined text-[18px]"
                                    aria-hidden="true"
                                >logout</span>
                                <span data-design-text-token="label-md">Logout</span>
                            </button>
                        </form>
                    </div>
                </header>

                <main class="flex-1 p-gutter-lg flex flex-col gap-gutter-lg">
                    {{ $slot }}
                </main>
            </div>
        </div>
        @stack('scripts')
    </body>
</html>
