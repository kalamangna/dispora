function getThemePalette() {
    const styles = getComputedStyle(document.documentElement);
    const read = (token, fallback) => styles.getPropertyValue(token).trim() || fallback;

    return {
        palette: [
            read('--color-navy', '#101F3C'),
            read('--color-accent', '#F05A28'),
            read('--color-sinjai-green', '#1D7659'),
            read('--color-gold', '#E7AE3E'),
            read('--color-ink-muted', '#475569'),
            read('--color-navy-container', '#1C3158'),
        ],
        navy: read('--color-navy', '#101F3C'),
        white: '#FFFFFF',
        surface: read('--color-surface', '#F4F6F9'),
        surfaceMid: read('--color-surface-mid', '#E2E7EE'),
        ink: read('--color-ink', '#172033'),
        inkMuted: read('--color-ink-muted', '#475569'),
    };
}

async function initCharts() {
    const canvases = document.querySelectorAll('canvas[data-chart-config]');
    if (!canvases.length) {
        return;
    }

    // Dimuat dinamis agar halaman tanpa grafik tidak mengunduh Chart.js.
    const { default: Chart } = await import('chart.js/auto');

    const theme = getThemePalette();
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const formatter = new Intl.NumberFormat('id-ID');

    canvases.forEach((canvas) => {
        const raw = canvas.getAttribute('data-chart-config');
        if (!raw) {
            return;
        }

        let config;
        try {
            config = JSON.parse(raw);
        } catch {
            return;
        }

        const isCurrency = Boolean(config.currency);
        const type = config.type || 'bar';
        const datasets = (config.datasets || []).map((dataset, index) => ({
            ...dataset,
            backgroundColor: dataset.backgroundColor || (type === 'doughnut' ? theme.palette : theme.palette[index % theme.palette.length]),
            borderColor: dataset.borderColor || (type === 'doughnut' ? theme.white : theme.palette[index % theme.palette.length]),
            borderWidth: type === 'doughnut' ? 2 : type === 'line' ? 2.5 : 0,
            borderRadius: type === 'bar' ? 2 : 0,
            tension: 0.25,
        }));

        new Chart(canvas, {
            type,
            data: {
                labels: config.labels || [],
                datasets,
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                animation: reduceMotion ? false : undefined,
                indexAxis: config.indexAxis || 'x',
                interaction: {
                    mode: type === 'doughnut' ? 'nearest' : 'index',
                    intersect: type === 'doughnut',
                },
                plugins: {
                    legend: {
                        display: datasets.length > 1 || type === 'doughnut',
                        position: 'bottom',
                        labels: {
                            boxWidth: 12,
                            color: theme.ink,
                            font: {
                                family: 'Lato, system-ui, sans-serif',
                                size: 12,
                            },
                        },
                    },
                    tooltip: {
                        backgroundColor: theme.navy,
                        titleColor: theme.white,
                        bodyColor: theme.surface,
                        padding: 10,
                        cornerRadius: 4,
                        callbacks: {
                            label(context) {
                                const rawValue = type === 'doughnut'
                                    ? context.parsed
                                    : (config.indexAxis === 'y' ? context.parsed.x : context.parsed.y);
                                const value = typeof rawValue === 'number' ? rawValue : 0;
                                const label = context.dataset.label ? `${context.dataset.label}: ` : '';
                                return isCurrency
                                    ? `${label}Rp ${formatter.format(value)}`
                                    : `${label}${formatter.format(value)}`;
                            },
                        },
                    },
                },
                scales: type === 'doughnut' ? {} : {
                    x: {
                        grid: {
                            display: config.indexAxis === 'y',
                            color: theme.surfaceMid,
                        },
                        ticks: {
                            color: theme.inkMuted,
                            font: {
                                family: 'Source Code Pro, monospace',
                                size: 11,
                            },
                            callback(value) {
                                if (config.indexAxis === 'y' && isCurrency && typeof value === 'number') {
                                    return formatter.format(value);
                                }
                                return this.getLabelForValue(value);
                            },
                        },
                    },
                    y: {
                        beginAtZero: true,
                        grid: {
                            display: config.indexAxis !== 'y',
                            color: theme.surfaceMid,
                        },
                        ticks: {
                            color: theme.inkMuted,
                            font: {
                                family: 'Source Code Pro, monospace',
                                size: 11,
                            },
                            callback(value) {
                                if (config.indexAxis !== 'y' && typeof value === 'number') {
                                    return isCurrency ? `Rp ${formatter.format(value)}` : formatter.format(value);
                                }
                                return this.getLabelForValue(value);
                            },
                        },
                    },
                },
            },
        });
    });
}

function initMobileDrawer() {
    const toggle = document.getElementById('mobile-menu-toggle');
    const drawer = document.getElementById('mobile-menu-drawer');
    const closeBtn = document.getElementById('mobile-menu-close');
    const backdrop = document.getElementById('mobile-menu-backdrop');
    const backgroundRegions = document.querySelectorAll('header, main, footer');

    if (!toggle || !drawer) {
        return;
    }

    const getFocusable = () => Array.from(
        drawer.querySelectorAll('a[href], button:not([disabled]), [tabindex]:not([tabindex="-1"])')
    ).filter((el) => el.offsetParent !== null);

    const setOpen = (isOpen, restoreFocus = false) => {
        toggle.setAttribute('aria-expanded', String(isOpen));
        drawer.classList.toggle('hidden', !isOpen);
        document.body.classList.toggle('overflow-hidden', isOpen);
        backgroundRegions.forEach((region) => {
            if (isOpen) {
                region.setAttribute('aria-hidden', 'true');
            } else {
                region.removeAttribute('aria-hidden');
            }
        });

        if (isOpen) {
            closeBtn?.focus();
            return;
        }

        if (restoreFocus) {
            toggle.focus();
        }
    };

    toggle.addEventListener('click', () => {
        const expanded = toggle.getAttribute('aria-expanded') === 'true';
        setOpen(!expanded, expanded);
    });

    closeBtn?.addEventListener('click', () => setOpen(false, true));
    backdrop?.addEventListener('click', () => setOpen(false, true));

    // Tutup drawer jika layar membesar melewati breakpoint lg agar aria-hidden tidak tertahan.
    const desktopMedia = window.matchMedia('(min-width: 1024px)');
    desktopMedia.addEventListener('change', (event) => {
        if (event.matches && toggle.getAttribute('aria-expanded') === 'true') {
            setOpen(false, false);
        }
    });

    document.addEventListener('keydown', (event) => {
        if (toggle.getAttribute('aria-expanded') !== 'true') {
            return;
        }

        if (event.key === 'Escape') {
            setOpen(false, true);
            return;
        }

        if (event.key !== 'Tab') {
            return;
        }

        const focusable = getFocusable();
        if (!focusable.length) {
            return;
        }

        const first = focusable[0];
        const last = focusable[focusable.length - 1];

        if (event.shiftKey && document.activeElement === first) {
            event.preventDefault();
            last.focus();
        } else if (!event.shiftKey && document.activeElement === last) {
            event.preventDefault();
            first.focus();
        }
    });
}

function initImageFallbacks() {
    document.querySelectorAll('img[data-fallback-initials]').forEach((img) => {
        img.addEventListener('error', () => {
            const fallback = img.nextElementSibling;
            img.classList.add('hidden');
            if (fallback && fallback.hasAttribute('data-avatar-fallback')) {
                fallback.classList.remove('hidden');
                fallback.classList.add('flex');
            }
        }, { once: true });
    });
}

function initDoubleSubmitGuard() {
    document.querySelectorAll('form[data-prevent-double-submit]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (event.defaultPrevented) {
                return;
            }

            const button = form.querySelector('button[type="submit"]');
            if (!button || button.disabled) {
                return;
            }

            button.disabled = true;
            button.setAttribute('aria-busy', 'true');
            const label = button.querySelector('[data-submit-label]');
            if (label) {
                label.textContent = button.getAttribute('data-loading-label') || label.getAttribute('data-loading-label') || 'Memuat...';
            }
        });
    });
}

function initPasswordToggles() {
    document.querySelectorAll('button[data-password-toggle]').forEach((button) => {
        const targetId = button.getAttribute('data-password-toggle');
        const input = targetId ? document.getElementById(targetId) : null;
        if (!input) {
            return;
        }

        const icon = button.querySelector('.material-symbols-outlined');
        button.addEventListener('click', () => {
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            button.setAttribute('aria-pressed', String(show));
            button.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
            if (icon) {
                icon.textContent = show ? 'visibility_off' : 'visibility';
            }
        });
    });
}

function initNavDropdowns() {
    const dropdowns = Array.from(document.querySelectorAll('[data-nav-dropdown]'));
    if (!dropdowns.length) {
        return;
    }

    const setDropdown = (container, isOpen, restoreFocus = false) => {
        const trigger = container.querySelector('[data-nav-dropdown-trigger]');
        const menu = container.querySelector('[data-nav-dropdown-menu]');
        const icon = container.querySelector('[data-nav-dropdown-icon]');
        if (!trigger || !menu) {
            return;
        }

        trigger.setAttribute('aria-expanded', String(isOpen));
        menu.classList.toggle('hidden', !isOpen);
        icon?.classList.toggle('rotate-180', isOpen);

        if (!isOpen && restoreFocus) {
            trigger.focus();
        }
    };

    const closeAll = (except = null) => {
        dropdowns.forEach((container) => {
            if (container !== except) {
                setDropdown(container, false);
            }
        });
    };

    dropdowns.forEach((container) => {
        const trigger = container.querySelector('[data-nav-dropdown-trigger]');
        trigger?.addEventListener('click', () => {
            const expanded = trigger.getAttribute('aria-expanded') === 'true';
            closeAll(container);
            setDropdown(container, !expanded);
        });

        container.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && trigger?.getAttribute('aria-expanded') === 'true') {
                setDropdown(container, false, true);
            }
        });

        container.addEventListener('focusout', (event) => {
            if (!container.contains(event.relatedTarget)) {
                setDropdown(container, false);
            }
        });
    });

    document.addEventListener('click', (event) => {
        if (!dropdowns.some((container) => container.contains(event.target))) {
            closeAll();
        }
    });
}

function initImagePreviews() {
    document.querySelectorAll('[data-image-preview]').forEach((wrapper) => {
        const inputId = wrapper.getAttribute('data-image-preview');
        const input = inputId ? document.getElementById(inputId) : null;
        const previewImg = wrapper.querySelector('img');
        const nameEl = wrapper.querySelector('[data-image-preview-name]');
        if (!input || !previewImg) {
            return;
        }

        let objectUrl = null;
        input.addEventListener('change', () => {
            if (objectUrl) {
                URL.revokeObjectURL(objectUrl);
                objectUrl = null;
            }

            const file = input.files?.[0];
            if (!file || !file.type.startsWith('image/')) {
                wrapper.classList.add('hidden');
                previewImg.removeAttribute('src');
                return;
            }

            objectUrl = URL.createObjectURL(file);
            previewImg.src = objectUrl;
            if (nameEl) {
                const kb = Math.max(1, Math.round(file.size / 1024));
                nameEl.textContent = `${file.name} (${kb} KB)`;
            }
            wrapper.classList.remove('hidden');
        });
    });
}

async function initRichEditors() {
    const shells = Array.from(document.querySelectorAll('[data-rich-editor]'));
    if (!shells.length) {
        return;
    }

    // Dimuat dinamis agar pengunjung portal publik tidak mengunduh aset Quill.
    const [{ default: Quill }] = await Promise.all([
        import('quill'),
        import('quill/dist/quill.snow.css'),
    ]);

    shells.forEach((shell) => {
        const targetId = shell.getAttribute('data-rich-editor');
        const textarea = targetId ? document.getElementById(targetId) : null;
        const surface = shell.querySelector('[data-rich-editor-surface]');
        if (!textarea || !surface) {
            return;
        }

        const initialHtml = textarea.value.trim();
        // Lewati Quill bila konten memuat <table> agar struktur tabel tidak terhapus saat disimpan.
        if (/<table[\s>]/i.test(initialHtml)) {
            shell.classList.add('hidden');
            const notice = document.createElement('p');
            notice.className = 'mb-2 font-body text-xs text-ink-muted';
            notice.textContent = 'Konten ini memuat tabel HTML sehingga dibuka dalam mode teks agar struktur tabel tetap utuh.';
            shell.after(notice);
            return;
        }

        const uploadUrl = shell.getAttribute('data-rich-editor-upload-url');
        const statusEl = shell.nextElementSibling?.hasAttribute('data-rich-editor-status')
            ? shell.nextElementSibling
            : null;
        const setStatus = (message, tone = 'muted') => {
            if (!statusEl) {
                return;
            }
            if (!message) {
                statusEl.textContent = '';
                statusEl.classList.add('hidden');
                return;
            }
            statusEl.textContent = message;
            statusEl.classList.remove('hidden', 'text-ink-muted', 'text-danger-ink', 'text-sinjai-green-ink', 'font-bold');
            if (tone === 'error') {
                statusEl.classList.add('text-danger-ink', 'font-bold');
            } else if (tone === 'success') {
                statusEl.classList.add('text-sinjai-green-ink', 'font-bold');
            } else {
                statusEl.classList.add('text-ink-muted');
            }
        };

        const quill = new Quill(surface, {
            theme: 'snow',
            placeholder: 'Tulis isi berita di sini...',
            modules: {
                toolbar: {
                    container: [
                        [{ header: [2, 3, false] }],
                        ['bold', 'italic', 'underline'],
                        [{ list: 'ordered' }, { list: 'bullet' }],
                        uploadUrl ? ['blockquote', 'link', 'image', 'clean'] : ['blockquote', 'link', 'clean'],
                    ],
                },
            },
        });

        const toolbarLabels = [
            ['.ql-header .ql-picker-label', 'Pilih tingkat judul'],
            ['.ql-bold', 'Tebal'],
            ['.ql-italic', 'Miring'],
            ['.ql-underline', 'Garis bawah'],
            ['.ql-list[value="ordered"]', 'Daftar bernomor'],
            ['.ql-list[value="bullet"]', 'Daftar poin'],
            ['.ql-blockquote', 'Kutipan'],
            ['.ql-link', 'Sisipkan tautan'],
            ['.ql-image', 'Sisipkan gambar'],
            ['.ql-clean', 'Hapus format teks'],
        ];
        toolbarLabels.forEach(([selector, label]) => {
            shell.querySelector(selector)?.setAttribute('aria-label', label);
        });

        if (uploadUrl) {
            const toolbar = quill.getModule('toolbar');

            let statusTimerId = null;
            toolbar.addHandler('image', () => {
                const picker = document.createElement('input');
                picker.type = 'file';
                picker.accept = 'image/jpeg,image/png,image/webp';

                picker.addEventListener('change', async () => {
                    const file = picker.files?.[0];
                    if (!file) {
                        return;
                    }

                    if (statusTimerId) {
                        window.clearTimeout(statusTimerId);
                        statusTimerId = null;
                    }

                    if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
                        setStatus('Format gambar harus JPG, PNG, atau WebP.', 'error');
                        return;
                    }

                    if (file.size > 2 * 1024 * 1024) {
                        setStatus('Ukuran gambar maksimal 2 MB.', 'error');
                        return;
                    }

                    const token = textarea.form?.querySelector('input[name="_token"]')?.value || '';
                    const range = quill.getSelection(true);
                    const formData = new FormData();
                    formData.append('image', file);

                    setStatus('Mengunggah gambar...', 'muted');
                    try {
                        const response = await fetch(uploadUrl, {
                            method: 'POST',
                            headers: {
                                Accept: 'application/json',
                                'X-CSRF-TOKEN': token,
                            },
                            body: formData,
                        });
                        const payload = await response.json().catch(() => ({}));

                        if (!response.ok || !payload.url) {
                            const message = payload.errors?.image?.[0] || payload.message || 'Gagal mengunggah gambar. Coba lagi.';
                            setStatus(message, 'error');
                            return;
                        }

                        const index = range ? range.index : quill.getLength();
                        quill.insertEmbed(index, 'image', payload.url, 'user');
                        quill.setSelection(index + 1, 0, 'silent');
                        syncToTextarea();
                        setStatus('Gambar berhasil disisipkan.', 'success');
                        statusTimerId = window.setTimeout(() => setStatus(''), 2500);
                    } catch {
                        setStatus('Gagal mengunggah gambar. Periksa koneksi lalu coba lagi.', 'error');
                    }
                });

                picker.click();
            });
        }

        if (initialHtml !== '') {
            quill.clipboard.dangerouslyPasteHTML(initialHtml);
        }

        // Hapus required pada textarea tersembunyi agar browser tidak memblokir submit.
        textarea.removeAttribute('required');
        textarea.classList.add('hidden');

        quill.root.setAttribute('aria-label', 'Isi Berita');
        const describedBy = textarea.getAttribute('aria-describedby');
        if (describedBy) {
            quill.root.setAttribute('aria-describedby', describedBy);
        }
        if (textarea.getAttribute('aria-invalid') === 'true') {
            quill.root.setAttribute('aria-invalid', 'true');
        }

        const syncToTextarea = () => {
            const textOnly = quill.getText().trim();
            if (textOnly === '' && !quill.root.querySelector('img')) {
                textarea.value = '';
                return;
            }
            textarea.value = quill.getSemanticHTML();
        };

        quill.on('text-change', syncToTextarea);
        textarea.form?.addEventListener('submit', syncToTextarea);
        syncToTextarea();
    });
}

function initShareControls() {
    document.querySelectorAll('button[data-copy-link]').forEach((button) => {
        const url = button.getAttribute('data-copy-link');
        const icon = button.querySelector('[data-copy-icon]');
        const label = button.querySelector('[data-copy-label]');
        const statusEl = button.parentElement?.querySelector('[data-copy-status]');
        if (!url) {
            return;
        }

        let timerId = null;

        const fallbackCopy = () => {
            const temp = document.createElement('textarea');
            temp.value = url;
            temp.setAttribute('readonly', '');
            temp.style.position = 'fixed';
            temp.style.opacity = '0';
            document.body.appendChild(temp);
            temp.select();
            const ok = document.execCommand('copy');
            temp.remove();
            return ok;
        };

        button.addEventListener('click', async () => {
            let copied = false;
            try {
                if (navigator.clipboard?.writeText && window.isSecureContext) {
                    await navigator.clipboard.writeText(url);
                    copied = true;
                } else {
                    copied = fallbackCopy();
                }
            } catch {
                try {
                    copied = fallbackCopy();
                } catch {
                    copied = false;
                }
            }

            if (timerId) {
                window.clearTimeout(timerId);
            }

            if (!copied) {
                if (statusEl) {
                    statusEl.textContent = 'Gagal menyalin tautan. Salin alamat halaman dari bilah browser.';
                }
                return;
            }

            button.classList.remove('border-outline', 'bg-white', 'text-navy', 'hover:bg-surface-mid', 'hover:border-navy');
            button.classList.add('border-sinjai-green', 'bg-sinjai-green-soft', 'text-sinjai-green-ink');
            if (icon) {
                icon.textContent = 'check';
            }
            if (label) {
                label.textContent = 'Tersalin';
            }
            if (statusEl) {
                statusEl.textContent = 'Tautan berita berhasil disalin.';
            }

            timerId = window.setTimeout(() => {
                button.classList.remove('border-sinjai-green', 'bg-sinjai-green-soft', 'text-sinjai-green-ink');
                button.classList.add('border-outline', 'bg-white', 'text-navy', 'hover:bg-surface-mid', 'hover:border-navy');
                if (icon) {
                    icon.textContent = 'content_copy';
                }
                if (label) {
                    label.textContent = 'Salin Tautan';
                }
                if (statusEl) {
                    statusEl.textContent = '';
                }
            }, 2500);
        });
    });

    if (typeof navigator.share !== 'function') {
        return;
    }

    document.querySelectorAll('button[data-share-native]').forEach((button) => {
        button.classList.remove('hidden');
        button.classList.add('inline-flex');
        button.addEventListener('click', async () => {
            const title = button.getAttribute('data-share-title') || document.title;
            const url = button.getAttribute('data-share-url') || window.location.href;
            try {
                await navigator.share({ title, url });
            } catch (error) {
                if (error?.name !== 'AbortError') {
                    console.error(error);
                }
            }
        });
    });
}

document.addEventListener('DOMContentLoaded', () => {
    initCharts();
    initMobileDrawer();
    initNavDropdowns();
    initImageFallbacks();
    initDoubleSubmitGuard();
    initPasswordToggles();
    initImagePreviews();
    initRichEditors();
    initShareControls();
});
