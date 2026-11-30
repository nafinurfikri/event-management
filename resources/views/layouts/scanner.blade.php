<!doctype html>
<html lang="id">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>{{ $title ?? 'Scanner Check-in — EventHub' }}</title>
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
        <div class="relative min-h-screen flex flex-col justify-between overflow-hidden bg-background">
            <div class="relative flex-1 flex flex-col">
                <header
                    class="w-full border-b border-outline-variant bg-surface px-gutter-md py-gutter-md flex items-center justify-between gap-gutter-sm"
                >
                    <div class="flex flex-col gap-0.5 min-w-0">
                        <span
                            class="font-title text-title-md text-on-surface truncate"
                            data-design-text-token="title-md"
                        >{{ $eventTitle ?? 'EventHub' }}</span>
                        <span
                            class="font-label text-label-sm text-on-surface-subtle"
                            data-design-text-token="label-sm"
                        >{{ $scannerLabel ?? 'Scanner Check-in' }}</span>
                    </div>
                    @isset($attendanceCounter)
                        <span
                            class="shrink-0 inline-flex items-center gap-1.5 rounded-full border border-success/30 bg-success-container px-3 py-1 text-on-success-container"
                        >
                            <span
                                class="h-2 w-2 rounded-full bg-success"
                                aria-hidden="true"
                            ></span>
                            <span
                                class="font-label text-label-sm tabular-nums"
                                data-design-text-token="label-sm"
                            >{{ $attendanceCounter }}</span>
                        </span>
                    @endisset
                </header>

                {{ $slot }}
            </div>
        </div>
        @stack('scripts')
    </body>
</html>
