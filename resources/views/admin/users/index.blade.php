<x-layouts.admin title="Kelola Akun">
    <section class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-12 py-6 sm:py-8">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-5 sm:mb-6">
            <div>
                <h1 class="font-headline text-2xl sm:text-3xl font-bold text-navy">Akun Pengelola</h1>
                <p class="font-body text-sm text-ink-muted mt-1 tabular-nums">Total {{ $users->count() }} akun. Super Admin dapat mengelola akun; Admin hanya mengelola berita dan halaman.</p>
            </div>

            <x-button :href="route('admin.users.create')" variant="primary" class="w-full sm:w-auto">
                <span class="material-symbols-outlined text-lg" aria-hidden="true">add</span>
                <span>Tambah Akun</span>
            </x-button>
        </div>

        <div class="md:hidden flex flex-col gap-3">
            @foreach($users as $account)
                <x-card class="p-4 flex flex-col gap-3">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0 flex-1">
                            <p class="font-body text-sm font-bold text-navy">
                                {{ $account->name }}
                                @if(auth()->id() === $account->id)
                                    <span class="ml-1 font-label text-[11px] font-semibold uppercase text-ink-muted">(Anda)</span>
                                @endif
                            </p>
                            <p class="font-label text-xs text-ink-muted mt-0.5 truncate">{{ $account->username }}</p>
                        </div>
                        <x-badge :variant="$account->isSuperAdmin() ? 'accent' : 'info'" class="shrink-0">
                            {{ $account->roleLabel() }}
                        </x-badge>
                    </div>
                    <div class="flex items-center gap-2 pt-3 border-t border-outline">
                        <a
                            href="{{ route('admin.users.edit', $account->id) }}"
                            aria-label="Ubah {{ $account->name }}"
                            class="flex-1 inline-flex items-center justify-center gap-1 min-h-11 px-3 rounded border border-outline bg-white font-body text-xs font-bold text-navy hover:bg-surface-mid transition-colors"
                        >
                            <span class="material-symbols-outlined text-base" aria-hidden="true">edit</span>
                            <span>Ubah</span>
                        </a>
                        @if(auth()->id() !== $account->id)
                            <form method="POST" action="{{ route('admin.users.destroy', $account->id) }}" data-prevent-double-submit onsubmit="return confirm({{ \Illuminate\Support\Js::from("Hapus akun \"{$account->username}\"? Akses pengguna ini akan segera dicabut.") }});">
                                @csrf
                                @method('DELETE')
                                <button
                                    type="submit"
                                    aria-label="Hapus {{ $account->name }}"
                                    class="inline-flex items-center justify-center min-h-11 min-w-11 rounded border border-danger/25 bg-danger-soft text-danger-ink hover:border-danger transition-colors cursor-pointer"
                                >
                                    <span class="material-symbols-outlined text-lg" aria-hidden="true">delete</span>
                                </button>
                            </form>
                        @endif
                    </div>
                </x-card>
            @endforeach
        </div>

        <x-card class="hidden md:block overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-surface-low border-b border-outline">
                            <th scope="col" class="px-4 py-3 font-label text-xs font-semibold uppercase tracking-wide text-ink-muted">Nama</th>
                            <th scope="col" class="px-4 py-3 font-label text-xs font-semibold uppercase tracking-wide text-ink-muted whitespace-nowrap">Username</th>
                            <th scope="col" class="px-4 py-3 font-label text-xs font-semibold uppercase tracking-wide text-ink-muted whitespace-nowrap">Peran</th>
                            <th scope="col" class="px-4 py-3 font-label text-xs font-semibold uppercase tracking-wide text-ink-muted text-right whitespace-nowrap">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline">
                        @foreach($users as $account)
                            <tr class="hover:bg-surface/60">
                                <td class="px-4 py-3 font-body text-sm font-bold text-navy whitespace-nowrap">
                                    {{ $account->name }}
                                    @if(auth()->id() === $account->id)
                                        <span class="ml-1 font-label text-[11px] font-semibold uppercase text-ink-muted">(Anda)</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 font-label text-sm text-ink whitespace-nowrap">{{ $account->username }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <x-badge :variant="$account->isSuperAdmin() ? 'accent' : 'info'">
                                        {{ $account->roleLabel() }}
                                    </x-badge>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center justify-end gap-2">
                                        <a
                                            href="{{ route('admin.users.edit', $account->id) }}"
                                            aria-label="Ubah {{ $account->name }}"
                                            class="inline-flex items-center justify-center min-h-11 min-w-11 rounded border border-outline bg-white text-navy hover:bg-surface-mid transition-colors"
                                        >
                                            <span class="material-symbols-outlined text-lg" aria-hidden="true">edit</span>
                                        </a>
                                        @if(auth()->id() !== $account->id)
                                            <form method="POST" action="{{ route('admin.users.destroy', $account->id) }}" data-prevent-double-submit onsubmit="return confirm({{ \Illuminate\Support\Js::from("Hapus akun \"{$account->username}\"? Akses pengguna ini akan segera dicabut.") }});">
                                                @csrf
                                                @method('DELETE')
                                                <button
                                                    type="submit"
                                                    aria-label="Hapus {{ $account->name }}"
                                                    class="inline-flex items-center justify-center min-h-11 min-w-11 rounded border border-danger/25 bg-danger-soft text-danger-ink hover:border-danger transition-colors cursor-pointer"
                                                >
                                                    <span class="material-symbols-outlined text-lg" aria-hidden="true">delete</span>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </x-card>
    </section>
</x-layouts.admin>
