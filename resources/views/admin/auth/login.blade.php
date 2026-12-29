<x-layouts.admin title="Masuk Admin">
    <section class="max-w-md mx-auto px-4 sm:px-8 py-8 sm:py-16 lg:py-20">
        <div class="flex flex-col items-center text-center gap-3 mb-5 sm:mb-6">
            <img
                src="{{ asset('images/logo.png') }}"
                alt="Lambang Pemerintah Kabupaten Sinjai"
                width="56"
                height="56"
                class="w-12 h-12 sm:w-14 sm:h-14 object-contain"
            >
            <div>
                <h1 class="font-headline text-2xl sm:text-3xl font-bold text-navy">Masuk Panel Admin</h1>
                <p class="font-body text-sm text-ink-muted mt-1 text-pretty">Masuk untuk mengelola berita dan halaman portal Dispora Kabupaten Sinjai.</p>
            </div>
        </div>

        <x-card variant="top-rule" rule="accent" class="p-5 sm:p-8">
            <form method="POST" action="{{ route('admin.login.store') }}" data-prevent-double-submit class="flex flex-col gap-4 sm:gap-5">
                @csrf

                <div>
                    <label for="username" class="block font-label text-xs font-semibold uppercase tracking-wide text-ink-muted mb-1.5">
                        Username <span class="text-danger-ink" aria-hidden="true">*</span>
                    </label>
                    <input
                        id="username"
                        name="username"
                        type="text"
                        value="{{ old('username') }}"
                        required
                        autofocus
                        autocomplete="username"
                        autocapitalize="none"
                        autocorrect="off"
                        spellcheck="false"
                        enterkeyhint="next"
                        @error('username') aria-invalid="true" aria-describedby="username-error" @enderror
                        class="w-full min-h-11 px-3 rounded border bg-white text-base sm:text-sm text-ink focus:border-navy {{ $errors->has('username') ? 'border-danger' : 'border-outline' }}"
                    >
                    @error('username')
                        <p id="username-error" role="alert" class="mt-1.5 font-body text-xs font-bold text-danger-ink">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block font-label text-xs font-semibold uppercase tracking-wide text-ink-muted mb-1.5">
                        Kata Sandi <span class="text-danger-ink" aria-hidden="true">*</span>
                    </label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        required
                        autocomplete="current-password"
                        enterkeyhint="go"
                        @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                        class="w-full min-h-11 px-3 rounded border bg-white text-base sm:text-sm text-ink focus:border-navy {{ $errors->has('password') ? 'border-danger' : 'border-outline' }}"
                    >
                    @error('password')
                        <p id="password-error" role="alert" class="mt-1.5 font-body text-xs font-bold text-danger-ink">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="inline-flex items-center gap-2 min-h-11 text-sm text-ink-muted cursor-pointer">
                        <input type="checkbox" name="remember" value="1" aria-describedby="remember-help" class="w-4 h-4 rounded border-outline text-navy">
                        <span>Tetap masuk di perangkat ini</span>
                    </label>
                    <p id="remember-help" class="font-body text-xs text-ink-muted -mt-1">Biarkan tidak dicentang pada komputer bersama.</p>
                </div>

                <x-button type="submit" variant="primary" class="w-full">
                    <span class="material-symbols-outlined text-lg" aria-hidden="true">login</span>
                    <span data-submit-label data-loading-label="Memeriksa...">Masuk ke Panel</span>
                </x-button>
            </form>
        </x-card>
    </section>
</x-layouts.admin>
