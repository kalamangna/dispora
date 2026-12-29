<x-layouts.admin title="Pengaturan">
    <section class="max-w-4xl mx-auto px-4 sm:px-8 lg:px-12 py-6 sm:py-8">
        <div class="mb-5 sm:mb-6">
            <h1 class="font-headline text-2xl sm:text-3xl font-bold text-navy">Pengaturan Kontak &amp; Media Sosial</h1>
            <p class="font-body text-sm text-ink-muted mt-1">Perubahan tampil di footer portal publik. Kolom opsional yang dikosongkan tidak ditampilkan.</p>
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
                        aria-describedby="contact_address-help @error('contact_address') contact_address-error @enderror"
                        @error('contact_address') aria-invalid="true" @enderror
                        class="w-full px-3 py-2 rounded border bg-white text-base sm:text-sm text-ink focus:border-navy {{ $errors->has('contact_address') ? 'border-danger' : 'border-outline' }}"
                    >{{ old('contact_address', $settings['contact_address'] ?? '') }}</textarea>
                    <p id="contact_address-help" class="mt-1 font-body text-xs text-ink-muted">Kosongkan untuk memakai alamat bawaan Jl. Bulu Kunyi, Sinjai Utara.</p>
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
                            aria-describedby="contact_whatsapp-help @error('contact_whatsapp') contact_whatsapp-error @enderror"
                            @error('contact_whatsapp') aria-invalid="true" @enderror
                            class="w-full min-h-11 px-3 rounded border bg-white text-base sm:text-sm text-ink focus:border-navy {{ $errors->has('contact_whatsapp') ? 'border-danger' : 'border-outline' }}"
                        >
                        <p id="contact_whatsapp-help" class="mt-1 font-body text-xs text-ink-muted">Boleh dimulai 08 atau 62; otomatis diubah ke tautan chat WhatsApp.</p>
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
                            placeholder="Senin-Jumat, 08.00-16.00 WITA"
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
                        placeholder="https://maps.google.com/..."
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
            </x-card>

            <x-card variant="top-rule" rule="green" class="p-4 sm:p-8 flex flex-col gap-4 sm:gap-5">
                <div class="pb-3 border-b border-outline">
                    <h2 class="font-headline text-xl sm:text-2xl font-bold text-navy">Akun Media Sosial</h2>
                    <p class="font-body text-xs text-ink-muted mt-1">Masukkan tautan profil lengkap yang diawali https://. Ikon tampil di footer hanya untuk akun yang diisi.</p>
                </div>

                @php
                    $socialPlaceholders = [
                        'social_instagram' => 'https://instagram.com/disporasinjai',
                        'social_facebook' => 'https://facebook.com/disporasinjai',
                        'social_youtube' => 'https://youtube.com/@disporasinjai',
                        'social_tiktok' => 'https://tiktok.com/@disporasinjai',
                        'social_x' => 'https://x.com/disporasinjai',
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
                                placeholder="{{ $socialPlaceholders[$key] ?? 'https://...' }}"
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
                <x-button :href="route('admin.posts.index')" variant="secondary" class="w-full sm:w-auto">Kembali</x-button>
                <x-button type="submit" variant="primary" class="w-full sm:w-auto">
                    <span data-submit-label data-loading-label="Menyimpan...">Simpan Pengaturan</span>
                </x-button>
            </div>
        </form>
    </section>
</x-layouts.admin>
