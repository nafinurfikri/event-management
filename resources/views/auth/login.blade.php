<x-layouts.guest title="Masuk Admin — EventHub">
    <main class="w-full" style="max-width: 420px">
        <section
            aria-label="Masuk Panel Admin"
            data-component-id="card-admin-login"
            data-component-type="card"
            data-component-variant="elevated"
            class="rounded-lg border border-outline-variant bg-surface p-gutter-xl shadow-sm flex flex-col gap-gutter-lg"
        >
            <header class="flex flex-col items-center text-center gap-gutter-sm">
                <div
                    class="flex h-12 w-12 items-center justify-center rounded-md bg-primary text-on-primary shadow-sm"
                >
                    <span
                        class="material-symbols-outlined text-[26px]"
                        aria-hidden="true"
                    >qr_code_2</span>
                </div>
                <div class="flex flex-col gap-1">
                    <h1
                        class="font-headline text-headline-md text-on-surface"
                        data-design-text-token="headline-md"
                    >
                        Event Check-in Admin
                    </h1>
                    <p
                        class="font-body text-body-sm text-on-surface-muted text-pretty"
                        data-design-text-token="body-sm"
                    >
                        Masuk untuk mengelola verifikasi pembayaran dan
                        kehadiran peserta.
                    </p>
                </div>
            </header>

            <form
                id="admin-login-form"
                method="POST"
                action="{{ route('login.store') }}"
                class="flex flex-col gap-gutter-md"
            >
                @csrf

                <label
                    data-component-id="input-field-email"
                    data-component-type="input-field"
                    data-component-variant="with-icon"
                    class="flex flex-col gap-1.5"
                >
                    <span
                        class="font-label text-label-md text-on-surface"
                        data-design-text-token="label-md"
                    >Email</span>
                    <div class="relative flex items-center">
                        <span
                            class="material-symbols-outlined pointer-events-none absolute left-3 text-[18px] text-on-surface-muted"
                            aria-hidden="true"
                        >mail</span>
                        <input
                            id="login-email"
                            name="email"
                            type="email"
                            inputmode="email"
                            autocomplete="email"
                            required
                            value="{{ old('email') }}"
                            placeholder="Masukkan alamat email anda"
                            aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
                            class="w-full rounded border border-outline bg-surface py-2.5 pl-10 pr-3.5 font-body text-body-md text-on-surface placeholder:text-on-surface-muted transition-colors duration-state-change ease-state-change focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                        />
                    </div>
                    @error('email')
                        <span
                            id="error-login-email"
                            role="alert"
                            class="font-body text-body-sm text-on-error-container"
                            data-design-text-token="body-sm"
                        >{{ $message }}</span>
                    @else
                        <span
                            id="error-login-email"
                            role="alert"
                            class="hidden font-body text-body-sm text-on-error-container"
                            data-design-text-token="body-sm"
                        >Masukkan alamat email yang valid.</span>
                    @enderror
                </label>

                <div
                    data-component-id="input-field-password"
                    data-component-type="input-field"
                    data-component-variant="password"
                    class="flex flex-col gap-1.5"
                >
                    <label
                        for="login-password"
                        class="font-label text-label-md text-on-surface"
                        data-design-text-token="label-md"
                    >Password</label>
                    <div class="relative flex items-center">
                        <span
                            class="material-symbols-outlined pointer-events-none absolute left-3 text-[18px] text-on-surface-muted"
                            aria-hidden="true"
                        >lock</span>
                        <input
                            id="login-password"
                            name="password"
                            type="password"
                            autocomplete="current-password"
                            required
                            placeholder="Masukkan password anda"
                            class="w-full rounded border border-outline bg-surface py-2.5 pl-10 pr-10 font-body text-body-md text-on-surface placeholder:text-on-surface-muted transition-colors duration-state-change ease-state-change focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                        />
                        <button
                            id="toggle-password-btn"
                            type="button"
                            aria-label="Tampilkan password"
                            aria-pressed="false"
                            class="absolute right-2 inline-flex items-center justify-center rounded p-1.5 text-on-surface-muted transition-colors duration-state-change ease-state-change hover:text-on-surface focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
                        >
                            <span
                                id="toggle-password-icon"
                                class="material-symbols-outlined text-[18px]"
                                aria-hidden="true"
                            >visibility</span>
                        </button>
                    </div>
                    @error('password')
                        <span
                            id="error-login-password"
                            role="alert"
                            class="font-body text-body-sm text-on-error-container"
                            data-design-text-token="body-sm"
                        >{{ $message }}</span>
                    @else
                        <span
                            id="error-login-password"
                            role="alert"
                            class="hidden font-body text-body-sm text-on-error-container"
                            data-design-text-token="body-sm"
                        >Password wajib diisi.</span>
                    @enderror
                </div>

                <div class="flex items-center justify-between">
                    <label class="inline-flex items-center gap-2 cursor-pointer select-none">
                        <input
                            id="remember-me"
                            name="remember"
                            type="checkbox"
                            value="1"
                            class="h-4 w-4 rounded border-outline text-primary focus:ring-primary/30"
                        />
                        <span
                            class="font-body text-body-sm text-on-surface-subtle"
                            data-design-text-token="body-sm"
                        >Ingat saya</span>
                    </label>
                </div>

                @if ($errors->any())
                    <div
                        id="login-feedback"
                        role="alert"
                        class="flex items-center gap-2 rounded border border-error/40 bg-error-container px-3 py-2 text-on-error-container"
                    >
                        <span
                            class="material-symbols-outlined text-[18px] text-error shrink-0"
                            aria-hidden="true"
                        >error</span>
                        <span
                            class="font-body text-body-sm"
                            data-design-text-token="body-sm"
                        >{{ $errors->first() }}</span>
                    </div>
                @else
                    <div
                        id="login-feedback"
                        role="status"
                        class="hidden items-center gap-2 rounded border border-success/40 bg-success-container px-3 py-2 text-on-success-container"
                    >
                        <span
                            class="material-symbols-outlined text-[18px] text-success shrink-0"
                            aria-hidden="true"
                        >check_circle</span>
                        <span
                            class="font-body text-body-sm"
                            data-design-text-token="body-sm"
                        >Autentikasi berhasil. Mengarahkan ke Dashboard...</span>
                    </div>
                @endif

                <button
                    id="btn-login-submit"
                    data-component-id="button-primary"
                    data-component-type="button"
                    data-component-variant="primary"
                    type="submit"
                    class="w-full inline-flex items-center justify-center gap-2 rounded bg-primary px-5 py-3 text-on-primary shadow-sm transition-colors duration-state-change ease-state-change hover:bg-primary-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 active:bg-primary-hover"
                >
                    <span
                        class="font-label text-label-lg"
                        data-design-text-token="label-lg"
                    >Masuk ke Dashboard</span>
                </button>
            </form>
        </section>
    </main>

    @push('scripts')
        <script>
            (function () {
                const toggleBtn = document.getElementById('toggle-password-btn');
                const toggleIcon = document.getElementById('toggle-password-icon');
                const passwordInput = document.getElementById('login-password');

                toggleBtn.addEventListener('click', function () {
                    const isHidden = passwordInput.type === 'password';
                    passwordInput.type = isHidden ? 'text' : 'password';
                    toggleIcon.textContent = isHidden ? 'visibility_off' : 'visibility';
                    toggleBtn.setAttribute('aria-pressed', String(isHidden));
                    toggleBtn.setAttribute(
                        'aria-label',
                        isHidden ? 'Sembunyikan password' : 'Tampilkan password',
                    );
                });
            })();
        </script>
    @endpush
</x-layouts.guest>
