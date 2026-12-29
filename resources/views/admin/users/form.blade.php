@php
    $isEdit = $account->exists;
    $pageTitle = $isEdit ? 'Ubah Akun' : 'Tambah Akun';
    $action = $isEdit ? route('admin.users.update', $account->id) : route('admin.users.store');
@endphp

<x-layouts.admin :title="$pageTitle">
    <section class="max-w-2xl mx-auto px-5 sm:px-8 lg:px-12 py-8">
        <div class="mb-6">
            <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-1 font-body text-sm font-bold text-ink-muted hover:text-navy transition-colors mb-3">
                <span class="material-symbols-outlined text-base" aria-hidden="true">arrow_back</span>
                <span>Kembali ke Daftar Akun</span>
            </a>
            <h1 class="font-headline text-3xl font-bold text-navy">{{ $pageTitle }}</h1>
        </div>

        <x-card variant="top-rule" rule="navy" class="p-6 sm:p-8">
            <form method="POST" action="{{ $action }}" data-prevent-double-submit class="flex flex-col gap-5">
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
                        value="{{ old('name', $account->name) }}"
                        required
                        @error('name') aria-invalid="true" aria-describedby="name-error" @enderror
                        class="w-full min-h-11 px-3 rounded border bg-white text-sm text-ink focus:border-navy {{ $errors->has('name') ? 'border-danger' : 'border-outline' }}"
                    >
                    @error('name')
                        <p id="name-error" role="alert" class="mt-1.5 font-body text-xs font-bold text-danger-ink">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="username" class="block font-label text-xs font-semibold uppercase tracking-wide text-ink-muted mb-1.5">
                            Username <span class="text-danger-ink" aria-hidden="true">*</span>
                        </label>
                        <input
                            id="username"
                            name="username"
                            type="text"
                            value="{{ old('username', $account->username) }}"
                            required
                            autocomplete="off"
                            @error('username') aria-invalid="true" aria-describedby="username-error" @enderror
                            class="w-full min-h-11 px-3 rounded border bg-white text-sm text-ink focus:border-navy {{ $errors->has('username') ? 'border-danger' : 'border-outline' }}"
                        >
                        @error('username')
                            <p id="username-error" role="alert" class="mt-1.5 font-body text-xs font-bold text-danger-ink">{{ $message }}</p>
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
                            @error('role') aria-invalid="true" aria-describedby="role-error" @enderror
                            class="w-full min-h-11 px-3 rounded border bg-white text-sm text-ink focus:border-navy {{ $errors->has('role') ? 'border-danger' : 'border-outline' }}"
                        >
                            @foreach($roles as $key => $label)
                                <option value="{{ $key }}" @selected(old('role', $account->role) === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('role')
                            <p id="role-error" role="alert" class="mt-1.5 font-body text-xs font-bold text-danger-ink">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="password" class="block font-label text-xs font-semibold uppercase tracking-wide text-ink-muted mb-1.5">
                            Kata Sandi @unless($isEdit)<span class="text-danger-ink" aria-hidden="true">*</span>@endunless
                        </label>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            autocomplete="new-password"
                            @unless($isEdit) required @endunless
                            aria-describedby="password-help @error('password') password-error @enderror"
                            @error('password') aria-invalid="true" @enderror
                            class="w-full min-h-11 px-3 rounded border bg-white text-sm text-ink focus:border-navy {{ $errors->has('password') ? 'border-danger' : 'border-outline' }}"
                        >
                        <p id="password-help" class="mt-1 font-body text-xs text-ink-muted">
                            {{ $isEdit ? 'Kosongkan jika tidak ingin mengubah.' : 'Minimal 8 karakter.' }}
                        </p>
                        @error('password')
                            <p id="password-error" role="alert" class="mt-1 font-body text-xs font-bold text-danger-ink">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="block font-label text-xs font-semibold uppercase tracking-wide text-ink-muted mb-1.5">
                            Ulangi Kata Sandi @unless($isEdit)<span class="text-danger-ink" aria-hidden="true">*</span>@endunless
                        </label>
                        <input
                            id="password_confirmation"
                            name="password_confirmation"
                            type="password"
                            autocomplete="new-password"
                            @unless($isEdit) required @endunless
                            class="w-full min-h-11 px-3 rounded border border-outline bg-white text-sm text-ink focus:border-navy"
                        >
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-3 pt-4 border-t border-outline">
                    <x-button type="submit" variant="primary">
                        <span data-submit-label>{{ $isEdit ? 'Simpan Perubahan' : 'Buat Akun' }}</span>
                    </x-button>
                    <x-button :href="route('admin.users.index')" variant="secondary">Batal</x-button>
                </div>
            </form>
        </x-card>
    </section>
</x-layouts.admin>
