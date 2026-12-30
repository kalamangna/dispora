@php
    $isEdit = $account->exists;
    $pageTitle = $isEdit ? 'Ubah Akun' : 'Tambah Akun';
    $action = $isEdit ? route('admin.users.update', $account->id) : route('admin.users.store');
@endphp

<x-layouts.admin :title="$pageTitle">
    <section class="max-w-2xl mx-auto px-4 sm:px-8 lg:px-12 py-6 sm:py-8">
        <div class="mb-5 sm:mb-6">
            <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-1 min-h-11 font-body text-sm font-bold text-ink-muted hover:text-navy transition-colors mb-1">
                <span class="material-symbols-outlined text-base" aria-hidden="true">arrow_back</span>
                <span>Kembali ke Daftar Akun</span>
            </a>
            <h1 class="font-headline text-2xl sm:text-3xl font-bold text-navy">{{ $pageTitle }}</h1>
        </div>

        <x-card variant="top-rule" rule="navy" class="p-4 sm:p-8">
            <form method="POST" action="{{ $action }}" data-prevent-double-submit class="flex flex-col gap-4 sm:gap-5">
                @csrf
                @if($isEdit)
                    @method('PUT')
                @endif

                <div>
                    <label for="name" class="block font-label text-xs font-semibold uppercase tracking-wide text-ink-muted mb-1.5">
                        Nama Lengkap <span class="text-danger-ink" aria-hidden="true">*</span>
                    </label>
                    <input
                        id="name"
                        name="name"
                        type="text"
                        enterkeyhint="next"
                        placeholder="Contoh: Andi Saputra"
                        value="{{ old('name', $account->name) }}"
                        required
                        autocomplete="name"
                        @error('name') aria-invalid="true" aria-describedby="name-error" @enderror
                        class="w-full min-h-11 px-3 rounded border bg-white text-base sm:text-sm text-ink focus:border-navy {{ $errors->has('name') ? 'border-danger' : 'border-outline' }}"
                    >
                    @error('name')
                        <p id="name-error" role="alert" class="mt-1.5 font-body text-xs font-bold text-danger-ink">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">
                    <div>
                        <label for="username" class="block font-label text-xs font-semibold uppercase tracking-wide text-ink-muted mb-1.5">
                            Username <span class="text-danger-ink" aria-hidden="true">*</span>
                        </label>
                        <input
                            id="username"
                            name="username"
                            type="text"
                            enterkeyhint="next"
                            placeholder="Contoh: andi.saputra"
                            value="{{ old('username', $account->username) }}"
                            required
                            autocomplete="off"
                            autocapitalize="none"
                            autocorrect="off"
                            spellcheck="false"
                            aria-describedby="username-help @error('username') username-error @enderror"
                            @error('username') aria-invalid="true" @enderror
                            class="w-full min-h-11 px-3 rounded border bg-white text-base sm:text-sm text-ink focus:border-navy {{ $errors->has('username') ? 'border-danger' : 'border-outline' }}"
                        >
                        <p id="username-help" class="mt-1 font-body text-xs text-ink-muted">Huruf, angka, titik, _, atau -.</p>
                        @error('username')
                            <p id="username-error" role="alert" class="mt-1 font-body text-xs font-bold text-danger-ink">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="role" class="block font-label text-xs font-semibold uppercase tracking-wide text-ink-muted mb-1.5">
                            Peran <span class="text-danger-ink" aria-hidden="true">*</span>
                        </label>
                        <select
                            id="role"
                            name="role"
                            required
                            aria-describedby="role-help @error('role') role-error @enderror"
                            @error('role') aria-invalid="true" @enderror
                            class="w-full min-h-11 px-3 rounded border bg-white text-base sm:text-sm text-ink focus:border-navy {{ $errors->has('role') ? 'border-danger' : 'border-outline' }}"
                        >
                            @foreach($roles as $key => $label)
                                <option value="{{ $key }}" @selected(old('role', $account->role) === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <p id="role-help" class="mt-1 font-body text-xs text-ink-muted">Super Admin mengelola akun pengelola dan melihat audit log.</p>
                        @error('role')
                            <p id="role-error" role="alert" class="mt-1 font-body text-xs font-bold text-danger-ink">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">
                    <div>
                        <label for="password" class="block font-label text-xs font-semibold uppercase tracking-wide text-ink-muted mb-1.5">
                            Kata Sandi @unless($isEdit)<span class="text-danger-ink" aria-hidden="true">*</span>@endunless
                        </label>
                        <div class="relative">
                            <input
                                id="password"
                                name="password"
                                type="password"
                                enterkeyhint="next"
                                autocomplete="new-password"
                                @unless($isEdit) required @endunless
                                aria-describedby="password-help @error('password') password-error @enderror"
                                @error('password') aria-invalid="true" @enderror
                                class="w-full min-h-11 pl-3 pr-12 rounded border bg-white text-base sm:text-sm text-ink focus:border-navy {{ $errors->has('password') ? 'border-danger' : 'border-outline' }}"
                            >
                            <button
                                type="button"
                                data-password-toggle="password"
                                aria-controls="password"
                                aria-pressed="false"
                                aria-label="Tampilkan kata sandi"
                                class="absolute inset-y-0 right-0 inline-flex items-center justify-center min-h-11 min-w-11 rounded-r text-ink-muted hover:text-navy transition-colors cursor-pointer"
                            >
                                <span class="material-symbols-outlined text-xl" aria-hidden="true">visibility</span>
                            </button>
                        </div>
                        <p id="password-help" class="mt-1 font-body text-xs text-ink-muted">
                            {{ $isEdit ? 'Kosongkan jika tidak diubah.' : 'Minimal 8 karakter.' }}
                        </p>
                        @error('password')
                            <p id="password-error" role="alert" class="mt-1 font-body text-xs font-bold text-danger-ink">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="block font-label text-xs font-semibold uppercase tracking-wide text-ink-muted mb-1.5">
                            Ulangi Kata Sandi @unless($isEdit)<span class="text-danger-ink" aria-hidden="true">*</span>@endunless
                        </label>
                        <div class="relative">
                            <input
                                id="password_confirmation"
                                name="password_confirmation"
                                type="password"
                                enterkeyhint="done"
                                autocomplete="new-password"
                                @unless($isEdit) required @endunless
                                class="w-full min-h-11 pl-3 pr-12 rounded border border-outline bg-white text-base sm:text-sm text-ink focus:border-navy"
                            >
                            <button
                                type="button"
                                data-password-toggle="password_confirmation"
                                aria-controls="password_confirmation"
                                aria-pressed="false"
                                aria-label="Tampilkan konfirmasi kata sandi"
                                class="absolute inset-y-0 right-0 inline-flex items-center justify-center min-h-11 min-w-11 rounded-r text-ink-muted hover:text-navy transition-colors cursor-pointer"
                            >
                                <span class="material-symbols-outlined text-xl" aria-hidden="true">visibility</span>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col-reverse sm:flex-row sm:items-center gap-3 pt-4 border-t border-outline">
                    <x-button :href="route('admin.users.index')" variant="secondary" class="w-full sm:w-auto">Batal</x-button>
                    <x-button type="submit" variant="primary" class="w-full sm:w-auto">
                        <span data-submit-label data-loading-label="Menyimpan...">{{ $isEdit ? 'Simpan Perubahan' : 'Buat Akun' }}</span>
                    </x-button>
                </div>
            </form>
        </x-card>
    </section>
</x-layouts.admin>
