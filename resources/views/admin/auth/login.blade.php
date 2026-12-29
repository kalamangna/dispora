<x-layouts.admin title="Masuk Admin">
    <section class="max-w-md mx-auto px-5 py-10 sm:py-16">
        <div class="flex flex-col items-center text-center gap-3 mb-6">
            <img
                src="{{ asset('images/logo.png') }}"
                alt="Lambang Pemerintah Kabupaten Sinjai"
                width="56"
                height="56"
                class="w-14 h-14 object-contain"
            >
            <div>
                <h1 class="font-headline text-3xl font-bold text-navy">Masuk Panel Admin</h1>
                <p class="font-body text-sm text-ink-muted mt-1">Kelola berita dan halaman resmi Dispora Kabupaten Sinjai.</p>
            </div>
        </div>

        <x-card variant="top-rule" rule="accent" class="p-6 sm:p-8">
            <form method="POST" action="{{ route('admin.login.store') }}" data-prevent-double-submit class="flex flex-col gap-5">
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
                        @error('username') aria-invalid="true" aria-describedby="username-error" @enderror
                        class="w-full min-h-11 px-3 rounded border bg-white text-sm text-ink focus:border-navy {{ $errors->has('username') ? 'border-danger' : 'border-outline' }}"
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
                        @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                        class="w-full min-h-11 px-3 rounded border bg-white text-sm text-ink focus:border-navy {{ $errors->has('password') ? 'border-danger' : 'border-outline' }}"
                    >
                    @error('password')
                        <p id="password-error" role="alert" class="mt-1.5 font-body text-xs font-bold text-danger-ink">{{ $message }}</p>
                    @enderror
                </div>

                <label class="inline-flex items-center gap-2 text-sm text-ink-muted cursor-pointer">
                    <input type="checkbox" name="remember" value="1" class="w-4 h-4 rounded border-outline text-navy">
                    <span>Ingat saya di perangkat ini</span>
                </label>

                <x-button type="submit" variant="primary" class="w-full">
                    <span class="material-symbols-outlined text-lg" aria-hidden="true">login</span>
                    <span data-submit-label>Masuk</span>
                </x-button>
            </form>
        </x-card>
    </section>
</x-layouts.admin>
