import Chart from 'chart.js/auto';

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

function initCharts() {
    const canvases = document.querySelectorAll('canvas[data-chart-config]');
    if (!canvases.length) {
        return;
    }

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

    // Tutup drawer jika layar membesar melewati breakpoint xl agar aria-hidden tidak tertahan.
    const desktopMedia = window.matchMedia('(min-width: 1280px)');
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

document.addEventListener('DOMContentLoaded', () => {
    initCharts();
    initMobileDrawer();
    initImageFallbacks();
    initDoubleSubmitGuard();
});
