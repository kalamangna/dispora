<x-layouts.admin title="Pengaturan">
    <section class="max-w-4xl mx-auto px-4 sm:px-8 lg:px-12 py-6 sm:py-8">
        <div class="mb-5 sm:mb-6">
            <h1 class="font-headline text-2xl sm:text-3xl font-bold text-navy">Pengaturan Kontak &amp; Media Sosial</h1>
            <p class="font-body text-sm text-ink-muted mt-1">Perubahan tampil di footer portal publik dan halaman PPID. Portal menyembunyikan kolom opsional yang kosong.</p>
        </div>

        <form method="POST" action="{{ route('admin.settings.update') }}" data-prevent-double-submit class="flex flex-col gap-6">
            @csrf
            @method('PUT')

            <x-card variant="top-rule" rule="navy" class="p-4 sm:p-8 flex flex-col gap-4 sm:gap-5">
                <h2 class="font-headline text-xl sm:text-2xl font-bold text-navy pb-3 border-b border-outline">Kontak &amp; Alamat Kantor</h2>

                <div>
                    <label for="contact_address" class="block font-label text-xs font-semibold uppercase tracking-wide text-ink-muted mb-1.5">
                        Alamat Kantor
                    </label>
                    <textarea
                        id="contact_address"
                        name="contact_address"
                        rows="3"
                        placeholder="{{ $defaultAddress }}"
                        @error('contact_address') aria-invalid="true" aria-describedby="contact_address-error" @enderror
                        class="w-full px-3 py-2 rounded border bg-white text-base sm:text-sm text-ink focus:border-navy {{ $errors->has('contact_address') ? 'border-danger' : 'border-outline' }}"
                    >{{ old('contact_address', ($settings['contact_address'] ?? '') !== '' ? $settings['contact_address'] : $defaultAddress) }}</textarea>
                    @error('contact_address')
                        <p id="contact_address-error" role="alert" class="mt-1 font-body text-xs font-bold text-danger-ink">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">
                    <div>
                        <label for="contact_phone" class="block font-label text-xs font-semibold uppercase tracking-wide text-ink-muted mb-1.5">
                            Telepon (Opsional)
                        </label>
                        <input
                            id="contact_phone"
                            name="contact_phone"
                            type="tel"
                            inputmode="tel"
                            enterkeyhint="next"
                            value="{{ old('contact_phone', $settings['contact_phone'] ?? '') }}"
                            placeholder="Contoh: (0482) 00000"
                            autocomplete="tel"
                            @error('contact_phone') aria-invalid="true" aria-describedby="contact_phone-error" @enderror
                            class="w-full min-h-11 px-3 rounded border bg-white text-base sm:text-sm text-ink focus:border-navy {{ $errors->has('contact_phone') ? 'border-danger' : 'border-outline' }}"
                        >
                        @error('contact_phone')
                            <p id="contact_phone-error" role="alert" class="mt-1 font-body text-xs font-bold text-danger-ink">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="contact_whatsapp" class="block font-label text-xs font-semibold uppercase tracking-wide text-ink-muted mb-1.5">
                            WhatsApp (Opsional)
                        </label>
                        <input
                            id="contact_whatsapp"
                            name="contact_whatsapp"
                            type="tel"
                            inputmode="tel"
                            enterkeyhint="next"
                            value="{{ old('contact_whatsapp', $settings['contact_whatsapp'] ?? '') }}"
                            placeholder="Contoh: 081234567890"
                            @error('contact_whatsapp') aria-invalid="true" aria-describedby="contact_whatsapp-error" @enderror
                            class="w-full min-h-11 px-3 rounded border bg-white text-base sm:text-sm text-ink focus:border-navy {{ $errors->has('contact_whatsapp') ? 'border-danger' : 'border-outline' }}"
                        >
                        @error('contact_whatsapp')
                            <p id="contact_whatsapp-error" role="alert" class="mt-1 font-body text-xs font-bold text-danger-ink">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">
                    <div>
                        <label for="contact_email" class="block font-label text-xs font-semibold uppercase tracking-wide text-ink-muted mb-1.5">
                            Email Resmi (Opsional)
                        </label>
                        <input
                            id="contact_email"
                            name="contact_email"
                            type="email"
                            inputmode="email"
                            enterkeyhint="next"
                            value="{{ old('contact_email', $settings['contact_email'] ?? '') }}"
                            placeholder="Contoh: dispora@sinjaikab.go.id"
                            autocomplete="email"
                            autocapitalize="none"
                            autocorrect="off"
                            spellcheck="false"
                            @error('contact_email') aria-invalid="true" aria-describedby="contact_email-error" @enderror
                            class="w-full min-h-11 px-3 rounded border bg-white text-base sm:text-sm text-ink focus:border-navy {{ $errors->has('contact_email') ? 'border-danger' : 'border-outline' }}"
                        >
                        @error('contact_email')
                            <p id="contact_email-error" role="alert" class="mt-1 font-body text-xs font-bold text-danger-ink">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="contact_hours" class="block font-label text-xs font-semibold uppercase tracking-wide text-ink-muted mb-1.5">
                            Jam Layanan (Opsional)
                        </label>
                        <input
                            id="contact_hours"
                            name="contact_hours"
                            type="text"
                            enterkeyhint="next"
                            value="{{ old('contact_hours', $settings['contact_hours'] ?? '') }}"
                            placeholder="Contoh: Senin-Jumat, 08.00-16.00 WITA"
                            @error('contact_hours') aria-invalid="true" aria-describedby="contact_hours-error" @enderror
                            class="w-full min-h-11 px-3 rounded border bg-white text-base sm:text-sm text-ink focus:border-navy {{ $errors->has('contact_hours') ? 'border-danger' : 'border-outline' }}"
                        >
                        @error('contact_hours')
                            <p id="contact_hours-error" role="alert" class="mt-1 font-body text-xs font-bold text-danger-ink">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="contact_map_url" class="block font-label text-xs font-semibold uppercase tracking-wide text-ink-muted mb-1.5">
                        Tautan Google Maps Kantor (Opsional)
                    </label>
                    <input
                        id="contact_map_url"
                        name="contact_map_url"
                        type="url"
                        inputmode="url"
                        enterkeyhint="next"
                        value="{{ old('contact_map_url', $settings['contact_map_url'] ?? '') }}"
                        placeholder="Contoh: https://maps.google.com/..."
                        autocapitalize="none"
                        autocorrect="off"
                        spellcheck="false"
                        @error('contact_map_url') aria-invalid="true" aria-describedby="contact_map_url-error" @enderror
                        class="w-full min-h-11 px-3 rounded border bg-white text-base sm:text-sm text-ink focus:border-navy {{ $errors->has('contact_map_url') ? 'border-danger' : 'border-outline' }}"
                    >
                    @error('contact_map_url')
                        <p id="contact_map_url-error" role="alert" class="mt-1 font-body text-xs font-bold text-danger-ink">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="ppid_portal_url" class="block font-label text-xs font-semibold uppercase tracking-wide text-ink-muted mb-1.5">
                        Tautan Portal PPID Utama Sinjai (Opsional)
                    </label>
                    <input
                        id="ppid_portal_url"
                        name="ppid_portal_url"
                        type="url"
                        inputmode="url"
                        enterkeyhint="next"
                        value="{{ old('ppid_portal_url', ($settings['ppid_portal_url'] ?? '') !== '' ? $settings['ppid_portal_url'] : $defaultPpidPortalUrl) }}"
                        placeholder="Contoh: {{ $defaultPpidPortalUrl }}"
                        autocapitalize="none"
                        autocorrect="off"
                        spellcheck="false"
                        @error('ppid_portal_url') aria-invalid="true" aria-describedby="ppid_portal_url-error" @enderror
                        class="w-full min-h-11 px-3 rounded border bg-white text-base sm:text-sm text-ink focus:border-navy {{ $errors->has('ppid_portal_url') ? 'border-danger' : 'border-outline' }}"
                    >
                    @error('ppid_portal_url')
                        <p id="ppid_portal_url-error" role="alert" class="mt-1 font-body text-xs font-bold text-danger-ink">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5 items-start">
                    <div>
                        <label for="sp4n_lapor_url" class="block font-label text-xs font-semibold uppercase tracking-wide text-ink-muted mb-1.5">
                            Tautan SP4N-LAPOR! (Opsional)
                        </label>
                        <input
                            id="sp4n_lapor_url"
                            name="sp4n_lapor_url"
                            type="url"
                            inputmode="url"
                            enterkeyhint="next"
                            value="{{ old('sp4n_lapor_url', ($settings['sp4n_lapor_url'] ?? '') !== '' ? $settings['sp4n_lapor_url'] : $defaultSp4nLaporUrl) }}"
                            placeholder="Contoh: {{ $defaultSp4nLaporUrl }}"
                            autocapitalize="none"
                            autocorrect="off"
                            spellcheck="false"
                            aria-describedby="sp4n_lapor_url-help @error('sp4n_lapor_url') sp4n_lapor_url-error @enderror"
                            @error('sp4n_lapor_url') aria-invalid="true" @enderror
                            class="w-full min-h-11 px-3 rounded border bg-white text-base sm:text-sm text-ink focus:border-navy {{ $errors->has('sp4n_lapor_url') ? 'border-danger' : 'border-outline' }}"
                        >
                        <p id="sp4n_lapor_url-help" class="mt-1 font-body text-xs text-ink-muted">Kosongkan untuk memakai alamat default.</p>
                        @error('sp4n_lapor_url')
                            <p id="sp4n_lapor_url-error" role="alert" class="mt-1 font-body text-xs font-bold text-danger-ink">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="skm_url" class="block font-label text-xs font-semibold uppercase tracking-wide text-ink-muted mb-1.5">
                            Tautan SKM (Opsional)
                        </label>
                        <input
                            id="skm_url"
                            name="skm_url"
                            type="url"
                            inputmode="url"
                            enterkeyhint="next"
                            value="{{ old('skm_url', $settings['skm_url'] ?? '') }}"
                            placeholder="Contoh: https://skm.sinjaikab.go.id/..."
                            autocapitalize="none"
                            autocorrect="off"
                            spellcheck="false"
                            aria-describedby="skm_url-help @error('skm_url') skm_url-error @enderror"
                            @error('skm_url') aria-invalid="true" @enderror
                            class="w-full min-h-11 px-3 rounded border bg-white text-base sm:text-sm text-ink focus:border-navy {{ $errors->has('skm_url') ? 'border-danger' : 'border-outline' }}"
                        >
                        <p id="skm_url-help" class="mt-1 font-body text-xs text-ink-muted">Survei Kepuasan Masyarakat. Kosongkan jika belum ada.</p>
                        @error('skm_url')
                            <p id="skm_url-error" role="alert" class="mt-1 font-body text-xs font-bold text-danger-ink">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </x-card>

            <x-card variant="top-rule" rule="green" class="p-4 sm:p-8 flex flex-col gap-4 sm:gap-5">
                <h2 class="font-headline text-xl sm:text-2xl font-bold text-navy pb-3 border-b border-outline">Akun Media Sosial</h2>

                @php
                    $socialPlaceholders = [
                        'social_instagram' => 'Contoh: https://instagram.com/disporasinjai',
                        'social_facebook' => 'Contoh: https://facebook.com/disporasinjai',
                        'social_youtube' => 'Contoh: https://youtube.com/@disporasinjai',
                        'social_tiktok' => 'Contoh: https://tiktok.com/@disporasinjai',
                        'social_x' => 'Contoh: https://x.com/disporasinjai',
                    ];
                @endphp

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">
                    @foreach($socialPlatforms as $key => $label)
                        <div>
                            <label for="{{ $key }}" class="block font-label text-xs font-semibold uppercase tracking-wide text-ink-muted mb-1.5">
                                {{ $label }} (Opsional)
                            </label>
                            <input
                                id="{{ $key }}"
                                name="{{ $key }}"
                                type="url"
                                inputmode="url"
                                enterkeyhint="{{ $loop->last ? 'done' : 'next' }}"
                                value="{{ old($key, $settings[$key] ?? '') }}"
                                placeholder="{{ $socialPlaceholders[$key] ?? 'Contoh: https://...' }}"
                                autocapitalize="none"
                                autocorrect="off"
                                spellcheck="false"
                                @error($key) aria-invalid="true" aria-describedby="{{ $key }}-error" @enderror
                                class="w-full min-h-11 px-3 rounded border bg-white text-base sm:text-sm text-ink focus:border-navy {{ $errors->has($key) ? 'border-danger' : 'border-outline' }}"
                            >
                            @error($key)
                                <p id="{{ $key }}-error" role="alert" class="mt-1 font-body text-xs font-bold text-danger-ink">{{ $message }}</p>
                            @enderror
                        </div>
                    @endforeach
                </div>
            </x-card>

            <div class="flex flex-col-reverse sm:flex-row sm:items-center gap-3">
                <x-button :href="route('admin.posts.index')" variant="secondary" class="w-full sm:w-auto">Batal</x-button>
                <x-button type="submit" variant="primary" class="w-full sm:w-auto">
                    <span data-submit-label data-loading-label="Menyimpan...">Simpan Pengaturan</span>
                </x-button>
            </div>
        </form>
    </section>
</x-layouts.admin>
