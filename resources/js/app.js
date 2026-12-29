import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';
import './scroll-preservation';
import './mobile-tabbar';

Alpine.plugin(collapse);

/**
 * Real-time Currency Formatting (Indonesian Rupiah / Thousands Separator with Dot)
 * ===============================================================================
 */
window.formatRupiah = function(val) {
    if (val === null || val === undefined || val === '') return '';
    let digits = String(val).replace(/\D/g, '');
    if (!digits) return '';
    if (digits.length > 1) {
        digits = digits.replace(/^0+(?=\d)/, '');
    }
    return digits.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
};

window.parseRupiah = function(val) {
    if (val === null || val === undefined || val === '') return '';
    let digits = String(val).replace(/\D/g, '');
    if (digits.length > 1) {
        digits = digits.replace(/^0+(?=\d)/, '');
    }
    return digits;
};

const formatFilePickerSize = (bytes) => {
    if (bytes < 1024 * 1024) return `${Math.max(1, Math.ceil(bytes / 1024))} KB`;
    return `${(bytes / (1024 * 1024)).toFixed(1).replace(/\.0$/, '')} MB`;
};

window.initFilePicker = function(root) {
    if (!root || root.dataset.filePickerReady === 'true') return;
    const input = root.querySelector('[data-file-input-native]');
    if (!input) return;

    root.dataset.filePickerReady = 'true';
    const selectedFiles = root.querySelector('[data-file-items]');
    const message = root.querySelector('[data-file-message]');
    const replaceButton = root.querySelector('[data-file-replace]');
    const externalPreview = root.dataset.externalPreview === 'true';
    let previewUrls = [];

    const form = root.closest('form');
    if (form && !form._filePickerPostLimitListener) {
        form._filePickerPostLimitListener = true;
        form.addEventListener('submit', (event) => {
            const pickers = Array.from(form.querySelectorAll('[data-file-picker]'));
            const postMaxBytes = Math.min(...pickers
                .map((picker) => Number(picker.dataset.postMaxSizeBytes || 0))
                .filter((size) => size > 0));
            if (!Number.isFinite(postMaxBytes)) return;

            const files = pickers.flatMap((picker) => Array.from(
                picker.querySelector('[data-file-input-native]')?.files || []
            ));
            const totalBytes = files.reduce((total, file) => total + file.size, 0);
            if (totalBytes <= postMaxBytes) return;

            event.preventDefault();
            const firstPicker = pickers.find((picker) => picker.querySelector('[data-file-input-native]')?.files?.length);
            const message = firstPicker?.querySelector('[data-file-message]');
            if (message) {
                message.textContent = `Total ukuran file ${formatFilePickerSize(totalBytes)} melebihi batas PHP ${formatFilePickerSize(postMaxBytes)} untuk satu formulir. Kurangi ukuran atau jumlah file.`;
                message.hidden = false;
            }
        }, true);
    }

    const triggerInput = () => {
        if (!input.disabled) input.click();
    };

    const clearPreviewUrls = () => {
        previewUrls.forEach((url) => URL.revokeObjectURL(url));
        previewUrls = [];
    };

    const render = () => {
        if (!selectedFiles) return;
        clearPreviewUrls();
        selectedFiles.replaceChildren();

        const files = Array.from(input.files || []);
        if (replaceButton) replaceButton.hidden = files.length === 0;
        if (files.length === 0) {
            const empty = document.createElement('p');
            empty.className = 'file-picker-empty';
            empty.textContent = 'Belum ada file';
            selectedFiles.append(empty);
            return;
        }

        files.forEach((file, index) => {
            const row = document.createElement('div');
            row.className = 'file-picker-item';

            if (!externalPreview && file.type.startsWith('image/')) {
                const preview = document.createElement('img');
                const previewUrl = URL.createObjectURL(file);
                previewUrls.push(previewUrl);
                preview.src = previewUrl;
                preview.alt = `Pratinjau ${file.name}`;
                preview.className = 'file-picker-preview';
                row.append(preview);
            } else if (file.type === 'application/pdf' || file.name.toLowerCase().endsWith('.pdf')) {
                const pdfIcon = document.createElement('span');
                pdfIcon.className = 'file-picker-pdf-icon';
                pdfIcon.setAttribute('aria-hidden', 'true');
                pdfIcon.textContent = 'PDF';
                row.append(pdfIcon);
            }

            const details = document.createElement('div');
            details.className = 'file-picker-file-details';
            const name = document.createElement('span');
            name.className = 'file-picker-file-name';
            name.textContent = file.name;
            name.title = file.name;
            const size = document.createElement('span');
            size.className = 'file-picker-file-size';
            size.textContent = formatFilePickerSize(file.size);
            details.append(name, size);
            row.append(details);

            const remove = document.createElement('button');
            remove.type = 'button';
            remove.className = 'file-picker-remove';
            remove.dataset.fileRemove = String(index);
            remove.textContent = 'Hapus pilihan';
            remove.setAttribute('aria-label', `Hapus pilihan ${file.name}`);
            remove.disabled = input.disabled;
            row.append(remove);
            selectedFiles.append(row);
        });
    };

    const clearClientMessage = () => {
        if (!message) return;
        message.textContent = '';
        message.hidden = true;
    };

    window.validateFilePicker = function(event) {
        const target = event.target;
        if (!(target instanceof HTMLInputElement) || target.type !== 'file') return;
        const picker = target.closest('[data-file-picker]');
        if (!picker) return;

        const files = Array.from(target.files || []);
        const maxBytes = Number(picker.dataset.maxSizeBytes || 0);
        const accept = (target.getAttribute('accept') || '').split(',').map((item) => item.trim()).filter(Boolean);
        const invalidType = files.find((file) => {
            if (!accept.length) return false;
            const filename = file.name.toLowerCase();
            return !accept.some((rawToken) => {
                const token = rawToken.toLowerCase();
                if (token.startsWith('.')) return filename.endsWith(token);
                if (token.endsWith('/*')) return file.type.startsWith(token.slice(0, -1));
                return file.type.toLowerCase() === token;
            });
        });
        const oversized = files.find((file) => maxBytes > 0 && file.size > maxBytes);
        const filePickerMessage = picker.querySelector('[data-file-message]');

        if (invalidType || oversized) {
            target.value = '';
            target.dispatchEvent(new CustomEvent('file-picker-clear', { bubbles: true }));
            if (filePickerMessage) {
                filePickerMessage.textContent = invalidType
                    ? `Format ${invalidType.name} tidak sesuai. Pilih file ${picker.dataset.accept || 'sesuai petunjuk'}.`
                    : `${oversized.name} melebihi batas ${formatFilePickerSize(maxBytes)}. Pilih file yang lebih kecil.`;
                filePickerMessage.hidden = false;
            }
            if (picker._renderFilePicker) picker._renderFilePicker();
            picker.dispatchEvent(new CustomEvent('file-picker-rejected', { bubbles: true }));
            event.preventDefault();
            event.stopImmediatePropagation();
            return;
        }

        if (filePickerMessage) {
            filePickerMessage.textContent = '';
            filePickerMessage.hidden = true;
        }
        const renderSelected = picker._renderFilePicker;
        if (renderSelected) renderSelected();
    };

    root._renderFilePicker = render;
    root.addEventListener('file-picker-clear', () => {
        render();
        clearClientMessage();
    });

    if (replaceButton) {
        replaceButton.addEventListener('click', triggerInput);
    }
    root.querySelector('[data-file-open]')?.addEventListener('click', triggerInput);

    root.addEventListener('click', (event) => {
        const removeButton = event.target instanceof Element ? event.target.closest('[data-file-remove]') : null;
        if (!removeButton || input.disabled) return;
        const removeIndex = Number(removeButton.dataset.fileRemove);
        if (input.multiple && typeof DataTransfer !== 'undefined') {
            const transfer = new DataTransfer();
            Array.from(input.files || []).forEach((file, index) => {
                if (index !== removeIndex) transfer.items.add(file);
            });
            input.files = transfer.files;
            render();
            input.dispatchEvent(new Event('change', { bubbles: true }));
        } else {
            input.value = '';
            render();
            clearClientMessage();
            input.dispatchEvent(new CustomEvent('file-picker-clear', { bubbles: true }));
        }
    });

    root.addEventListener('keydown', (event) => {
        if (event.target === root && (event.key === 'Enter' || event.key === ' ')) {
            event.preventDefault();
            triggerInput();
        }
    });

    render();
};

window.refreshFilePicker = function(input) {
    const picker = input?.closest?.('[data-file-picker]');
    if (picker?._renderFilePicker) picker._renderFilePicker();
};

Alpine.directive('currency', (el, { expression }, { Alpine, effect, cleanup }) => {
    const findHidden = () => {
        if (el.nextElementSibling && el.nextElementSibling.classList.contains('x-currency-raw')) {
            return el.nextElementSibling;
        }
        if (el.parentElement) {
            return el.parentElement.querySelector('.x-currency-raw');
        }
        return null;
    };

    let hidden = findHidden();
    // If no hidden input exists and el has a name, create hidden input and transfer name
    if (!hidden && el.getAttribute('name')) {
        const originalName = el.getAttribute('name');
        el.removeAttribute('name');
        hidden = document.createElement('input');
        hidden.type = 'hidden';
        hidden.name = originalName;
        hidden.className = 'x-currency-raw';
        hidden.value = window.parseRupiah(el.value);
        el.parentNode.insertBefore(hidden, el.nextSibling);
    }

    // Effect: sync from Alpine expression if present
    if (expression) {
        effect(() => {
            const raw = Alpine.evaluate(el, expression);
            const clean = window.parseRupiah(raw);
            const formatted = window.formatRupiah(clean);

            if (el.value !== formatted) {
                el.value = formatted;
            }
            const currentHidden = findHidden();
            if (currentHidden && currentHidden.value !== clean) {
                currentHidden.value = clean;
            }
        });
    } else {
        // Initial format from hidden or input
        const currentHidden = findHidden();
        const initVal = currentHidden && currentHidden.value ? currentHidden.value : el.value;
        const clean = window.parseRupiah(initVal);
        el.value = window.formatRupiah(clean);
        if (currentHidden) {
            currentHidden.value = clean;
        }
    }

    const onInput = (e) => {
        const input = el;
        const cursorPos = input.selectionStart || 0;
        const oldVal = input.value;
        const digitsBefore = oldVal.slice(0, cursorPos).replace(/\D/g, '').length;

        const clean = window.parseRupiah(oldVal);
        const formatted = window.formatRupiah(clean);

        input.value = formatted;

        const currentHidden = findHidden();
        if (currentHidden) {
            currentHidden.value = clean;
            currentHidden.dispatchEvent(new Event('input', { bubbles: true }));
            currentHidden.dispatchEvent(new Event('change', { bubbles: true }));
        }

        if (expression) {
            const evaluateSet = Alpine.evaluateLater(el, `${expression} = ${clean ? "'" + clean + "'" : "''"}`);
            evaluateSet();
        }

        // Restore cursor position
        let newPos = 0;
        let digitCount = 0;
        for (let i = 0; i < formatted.length; i++) {
            if (/\d/.test(formatted[i])) digitCount++;
            if (digitCount === digitsBefore) {
                newPos = i + 1;
                break;
            }
        }
        if (digitsBefore === 0) newPos = 0;
        if (digitCount < digitsBefore) newPos = formatted.length;
        input.setSelectionRange(newPos, newPos);
    };

    const onKeydown = (e) => {
        const allowedKeys = [
            'Backspace', 'Delete', 'Tab', 'Escape', 'Enter',
            'ArrowLeft', 'ArrowRight', 'ArrowUp', 'ArrowDown',
            'Home', 'End'
        ];
        if (allowedKeys.includes(e.key)) return;
        if (e.ctrlKey || e.metaKey) return;
        if (!/^[0-9]$/.test(e.key)) {
            e.preventDefault();
        }
    };

    const onPaste = (e) => {
        e.preventDefault();
        const pasted = (e.clipboardData || window.clipboardData).getData('text');
        const cleanPasted = window.parseRupiah(pasted);
        if (!cleanPasted) return;

        const start = el.selectionStart || 0;
        const end = el.selectionEnd || 0;
        const beforeDigits = window.parseRupiah(el.value.slice(0, start));
        const afterDigits = window.parseRupiah(el.value.slice(end));
        const combined = beforeDigits + cleanPasted + afterDigits;
        const clean = window.parseRupiah(combined);
        const formatted = window.formatRupiah(clean);

        el.value = formatted;
        const currentHidden = findHidden();
        if (currentHidden) {
            currentHidden.value = clean;
            currentHidden.dispatchEvent(new Event('input', { bubbles: true }));
            currentHidden.dispatchEvent(new Event('change', { bubbles: true }));
        }

        if (expression) {
            const evaluateSet = Alpine.evaluateLater(el, `${expression} = ${clean ? "'" + clean + "'" : "''"}`);
            evaluateSet();
        }

        const targetDigits = beforeDigits.length + cleanPasted.length;
        let newPos = 0;
        let digitCount = 0;
        for (let i = 0; i < formatted.length; i++) {
            if (/\d/.test(formatted[i])) digitCount++;
            if (digitCount === targetDigits) {
                newPos = i + 1;
                break;
            }
        }
        el.setSelectionRange(newPos, newPos);
    };

    el.addEventListener('input', onInput);
    el.addEventListener('keydown', onKeydown);
    el.addEventListener('paste', onPaste);

    // Form submit listener to ensure raw numeric value is synced
    if (el.form) {
        const onFormSubmit = () => {
            const currentHidden = findHidden();
            if (currentHidden) {
                currentHidden.value = window.parseRupiah(el.value);
            }
        };
        el.form.addEventListener('submit', onFormSubmit);
        cleanup(() => {
            if (el.form) el.form.removeEventListener('submit', onFormSubmit);
        });
    }

    cleanup(() => {
        el.removeEventListener('input', onInput);
        el.removeEventListener('keydown', onKeydown);
        el.removeEventListener('paste', onPaste);
    });
});

Alpine.data('currencyInput', (config = {}) => ({
    rawValue: '',
    displayValue: '',
    init() {
        const initVal = config.initialValue !== undefined && config.initialValue !== null ? config.initialValue : '';
        this.setRaw(initVal);
        this.$watch('rawValue', (val) => {
            const formatted = window.formatRupiah(val);
            if (this.displayValue !== formatted) {
                this.displayValue = formatted;
            }
        });
    },
    setRaw(val) {
        this.rawValue = window.parseRupiah(val);
        this.displayValue = window.formatRupiah(this.rawValue);
    },
    onInput(e) {
        const input = e.target;
        const cursorPos = input.selectionStart || 0;
        const oldVal = input.value;
        const digitsBefore = oldVal.slice(0, cursorPos).replace(/\D/g, '').length;

        const clean = window.parseRupiah(oldVal);
        this.rawValue = clean;
        this.displayValue = window.formatRupiah(clean);
        input.value = this.displayValue;

        let newPos = 0;
        let digitCount = 0;
        for (let i = 0; i < this.displayValue.length; i++) {
            if (/\d/.test(this.displayValue[i])) digitCount++;
            if (digitCount === digitsBefore) {
                newPos = i + 1;
                break;
            }
        }
        if (digitsBefore === 0) newPos = 0;
        if (digitCount < digitsBefore) newPos = this.displayValue.length;
        input.setSelectionRange(newPos, newPos);
    }
}));

/**
 * Dialog konfirmasi keluar (dipakai ulang oleh semua role/portal).
 *
 * Menjaga fokus keyboard di dalam popup, mengunci scroll halaman, menutup
 * dengan Esc/klik luar, dan menonaktifkan tombol setelah form dikirim.
 */
Alpine.data('logoutDialog', () => ({
    open: false,
    submitting: false,
    lastFocused: null,
    previousOverflow: '',

    openDialog() {
        if (this.open) return;

        this.lastFocused = document.activeElement;
        this.previousOverflow = document.body.style.overflow;
        this.open = true;
        this.submitting = false;
        document.body.style.overflow = 'hidden';

        this.$nextTick(() => {
            const panel = this.$refs.panel;
            const initial = panel?.querySelector('[data-logout-initial]')
                || panel?.querySelector('button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])');
            initial?.focus();
        });
    },

    closeDialog() {
        if (!this.open || this.submitting) return;

        this.open = false;
        document.body.style.overflow = this.previousOverflow;

        this.$nextTick(() => {
            this.lastFocused?.focus?.();
            this.lastFocused = null;
        });
    },

    trapFocus(event) {
        const panel = this.$refs.panel;
        if (!panel) return;

        const focusables = Array.from(panel.querySelectorAll(
            'button:not([disabled]), [href], input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])'
        )).filter((el) => el.offsetWidth > 0 || el.offsetHeight > 0 || el === document.activeElement);

        if (focusables.length === 0) {
            event.preventDefault();
            return;
        }

        const first = focusables[0];
        const last = focusables[focusables.length - 1];

        if (event.shiftKey && document.activeElement === first) {
            event.preventDefault();
            last.focus();
        } else if (!event.shiftKey && document.activeElement === last) {
            event.preventDefault();
            first.focus();
        }
    },
}));

window.Alpine = Alpine;
Alpine.start();

/**
 * BFCache (Back-Forward Cache) State Synchronization:
 * If the page is restored from browser in-memory cache after navigation,
 * ensure authentication state and dynamic data are refreshed.
 */
window.addEventListener('pageshow', (event) => {
    if (event.persisted) {
        window.location.reload();
    }
});

/**
 * PT. Zein Internasional — Interaction Engine
 * ============================================
 * Uses Intersection Observer for scroll-reveal, vanilla JS for interactions.
 *
 * Animation data attributes:
 *   data-reveal               (single element reveal)
 *   data-reveal-stagger="100" (parent: ms between children)
 *   data-reveal-child         (children inside stagger parent or standalone)
 */

document.addEventListener('DOMContentLoaded', () => {
    const prefersReducedMotion = window.matchMedia(
        '(prefers-reduced-motion: reduce)'
    ).matches;

    /* =============================================
       LAZY EMBEDS
       Load heavy third-party embeds (e.g. Google Maps) only when the
       section is about to enter the viewport. The iframe keeps its
       exact size, so the layout and final appearance are unchanged.
       ============================================= */
    const initLazyEmbeds = () => {
        const embeds = document.querySelectorAll('iframe[data-src]');
        if (!embeds.length) return;

        const loadEmbed = (embed) => {
            if (embed.dataset.loaded === 'true') return;
            embed.dataset.loaded = 'true';
            embed.src = embed.dataset.src;
        };

        if (!('IntersectionObserver' in window)) {
            embeds.forEach(loadEmbed);
            return;
        }

        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;
                    observer.unobserve(entry.target);
                    loadEmbed(entry.target);
                });
            },
            { rootMargin: '300px 0px', threshold: 0.01 }
        );

        embeds.forEach((embed) => observer.observe(embed));
    };

    initLazyEmbeds();

    // GSAP motion engine dimuat dinamis (lihat resources/js/motion.js) hanya
    // saat halaman benar-benar memakai atribut motion. Admin & portal jamaah
    // tidak mengunduh GSAP sama sekali.
    const revealAllFallback = () => {
        document
            .querySelectorAll('[data-reveal], [data-reveal-child]')
            .forEach((el) => {
                el.style.opacity = '1';
                el.style.transform = 'none';
                el.classList.add('revealed');
            });
    };

    let motionStarted = false;
    const startMotionEngine = () => {
        if (motionStarted) return;
        motionStarted = true;

        const dispatchLayoutChange = () => {
            window.dispatchEvent(new CustomEvent('zein:layoutchange'));
        };

        const hasMotionTargets = document.querySelector(
            '[data-reveal], [data-scroll-zoom], [data-hero-backdrop]'
        );

        if (!hasMotionTargets) {
            dispatchLayoutChange();
            return;
        }

        // Initialize motion only after the page has painted (window load), so
        // GSAP/ScrollTrigger setup never blocks first contentful paint.
        import('./motion.js')
            .then(({ initMotionEngine }) => {
                try {
                    initMotionEngine(prefersReducedMotion);
                } catch (error) {
                    // Safety net: never leave content stranded in a hidden state.
                    revealAllFallback();
                }
            })
            .catch(revealAllFallback)
            .finally(dispatchLayoutChange);
    };
    window.addEventListener('load', startMotionEngine, { once: true });
    // Fallback in case `load` is held up by a slow third-party asset.
    window.setTimeout(startMotionEngine, 1500);

    /* =============================================
       SHARED SCROLL SCHEDULER (one rAF per frame)
       ============================================= */
    const navbar = document.getElementById('navbar');
    const scrollTopBtn = document.getElementById('scroll-top');
    let isScrolled = false;

    const scrollTasks = [];
    const registerScrollTask = (fn) => {
        scrollTasks.push(fn);
        return fn;
    };

    let scrollTicking = false;
    const runScrollTasks = () => {
        scrollTicking = false;
        const scrollY = window.scrollY;
        for (let i = 0; i < scrollTasks.length; i++) {
            scrollTasks[i](scrollY);
        }
    };

    window.addEventListener('scroll', () => {
        if (scrollTicking) return;
        scrollTicking = true;
        window.requestAnimationFrame(runScrollTasks);
    }, { passive: true });

    const updateNavbar = (scrollY) => {
        if (navbar) {
            const shouldBeScrolled = scrollY > 30;
            if (shouldBeScrolled !== isScrolled) {
                isScrolled = shouldBeScrolled;
                navbar.classList.toggle('shadow-md', isScrolled);
            }
        }
        if (scrollTopBtn) {
            const show = scrollY > 400;
            scrollTopBtn.classList.toggle('opacity-0', !show);
            scrollTopBtn.classList.toggle('pointer-events-none', !show);
            scrollTopBtn.classList.toggle('translate-y-2', !show);
        }
    };

    registerScrollTask(updateNavbar);
    updateNavbar(window.scrollY);

    if (scrollTopBtn) {
        scrollTopBtn.addEventListener('click', () => {
            window.scrollTo({
                top: 0,
                behavior: prefersReducedMotion ? 'auto' : 'smooth',
            });
        });
    }

    /* =============================================
       LANDING PAGE SCROLLSPY
       Keep the primary navigation aligned with the section in view.
       ============================================= */
    const initLandingScrollSpy = () => {
        if (window.location.pathname !== '/') return;

        const navLinks = Array.from(document.querySelectorAll('#navbar [data-scrollspy-link][data-section]'));
        if (!navLinks.length) return;

        const serviceSections = new Set([
            'skema-pendaftaran', 'skema-perjalanan', 'layanan-saudi', 'hak-jamaah',
        ]);
        const sectionIds = [...new Set(navLinks
            .map((link) => link.dataset.section)
            .filter((id) => id && id !== 'layanan'))];
        const sections = sectionIds
            .map((id) => document.getElementById(id))
            .filter(Boolean);

        if (!sections.length) return;

        // Cache document-space offsets so scroll only does arithmetic — no
        // getBoundingClientRect() calls per section per frame.
        let marker = 112;
        let sectionOffsets = [];

        const measure = () => {
            const scrollY = window.scrollY;
            marker = (navbar ? navbar.offsetHeight : 64) + 48;
            sectionOffsets = sections.map((section) => ({
                id: section.id,
                top: section.getBoundingClientRect().top + scrollY,
            }));
        };

        const updateActiveSection = (scrollY) => {
            const y = typeof scrollY === 'number' ? scrollY : window.scrollY;
            let currentId = 'hero';
            let nearestSectionTop = -Infinity;

            for (let i = 0; i < sectionOffsets.length; i++) {
                const relativeTop = sectionOffsets[i].top - y;
                if (relativeTop <= marker && relativeTop > nearestSectionTop) {
                    currentId = sectionOffsets[i].id;
                    nearestSectionTop = relativeTop;
                }
            }

            const primarySection = serviceSections.has(currentId) ? 'layanan' : currentId;
            navLinks.forEach((link) => {
                const isActive = link.dataset.section === primarySection || link.dataset.section === currentId;
                link.dataset.active = isActive ? 'true' : 'false';
                link.setAttribute('aria-current', isActive ? 'page' : 'false');
            });
        };

        registerScrollTask(updateActiveSection);

        const remeasure = () => {
            measure();
            updateActiveSection();
        };

        let resizeTicking = false;
        window.addEventListener('resize', () => {
            if (resizeTicking) return;
            resizeTicking = true;
            window.requestAnimationFrame(() => {
                resizeTicking = false;
                remeasure();
            });
        }, { passive: true });

        window.addEventListener('load', remeasure, { once: true });
        window.addEventListener('zein:layoutchange', remeasure);
        if (document.fonts && document.fonts.ready) {
            document.fonts.ready.then(remeasure).catch(() => {});
        }

        // Recalculate offsets when images, accordions or dynamic content change
        // the document height (avoids the underline drifting after layout shifts).
        if (typeof ResizeObserver !== 'undefined') {
            const bodyObserver = new ResizeObserver(() => {
                measure();
                updateActiveSection();
            });
            bodyObserver.observe(document.body);
        }

        // Defer the first measurement until layout has settled so sections
        // inserted/loaded after DOMContentLoaded are already in place.
        measure();
        updateActiveSection();
        window.requestAnimationFrame(remeasure);
        window.setTimeout(remeasure, 400);
    };

    initLandingScrollSpy();

    /* =============================================
       SMOOTH SCROLL — Event Delegation
       ============================================= */
    document.addEventListener('click', (e) => {
        const link = e.target.closest('a[href^="#"]');
        if (!link) return;
        const href = link.getAttribute('href');
        if (href === '#' || href === '#hero') {
            e.preventDefault();
            window.scrollTo({ top: 0, behavior: prefersReducedMotion ? 'auto' : 'smooth' });
            window.dispatchEvent(new CustomEvent('close-mobile-menu'));
            return;
        }
        const id = href.substring(1);
        if (!id) return;
        const target = document.getElementById(id);
        if (target) {
            e.preventDefault();
            const navbar = document.getElementById('navbar');
            const navHeight = navbar ? navbar.getBoundingClientRect().height : 72;
            const top = target.getBoundingClientRect().top + window.scrollY - navHeight - 12;
            window.scrollTo({
                top,
                behavior: prefersReducedMotion ? 'auto' : 'smooth',
            });
            window.dispatchEvent(new CustomEvent('close-mobile-menu'));
        }
    });

    /* =============================================
       LIGHTBOX
       ============================================= */
    window.openLightbox = (src, caption) => {
        const savedScrollY = window.scrollY;
        const overlay = document.createElement('div');
        overlay.className =
            'fixed inset-0 z-[100] bg-black/90 flex items-center justify-center p-2 sm:p-4 md:p-6 lightbox-overlay cursor-pointer backdrop-blur-md';
        overlay.setAttribute('role', 'dialog');
        overlay.setAttribute('aria-modal', 'true');
        overlay.setAttribute('aria-label', caption || 'Pratinjau Gambar');
        overlay.innerHTML = `
            <button class="absolute top-3 right-3 md:top-6 md:right-6 text-white/80 hover:text-white text-3xl md:text-4xl leading-none cursor-pointer transition-colors z-20" aria-label="Tutup">&times;</button>
            <div class="max-w-[95vw] max-h-[92vh] flex flex-col items-center justify-center" onclick="event.stopPropagation()">
                <div class="rounded-2xl overflow-hidden shadow-2xl bg-black/50 border border-white/10 flex items-center justify-center p-1">
                    <img src="${src}" alt="${caption || ''}" class="max-w-[95vw] max-h-[90vh] w-auto h-auto object-contain rounded-xl mx-auto">
                </div>
                ${caption ? `<p class="text-white/90 text-center mt-3 text-xs sm:text-sm font-medium drop-shadow">${caption}</p>` : ''}
            </div>
        `;

        // Close on backdrop click
        overlay.addEventListener('click', (e) => {
            if (e.target === overlay) overlay.remove();
        });

        // Close button
        overlay
            .querySelector('button')
            .addEventListener('click', () => overlay.remove());

        // Close on Escape
        const escHandler = (e) => {
            if (e.key === 'Escape') {
                overlay.remove();
                document.removeEventListener('keydown', escHandler);
            }
        };
        document.addEventListener('keydown', escHandler);

        // Prevent body scroll
        document.body.style.overflow = 'hidden';
        const cleanup = () => {
            document.body.style.overflow = '';
            if (typeof savedScrollY === 'number') {
                window.scrollTo({ top: savedScrollY, behavior: 'instant' });
            }
        };
        const mo = new MutationObserver(() => {
            if (!document.body.contains(overlay)) {
                cleanup();
                mo.disconnect();
            }
        });
        mo.observe(document.body, { childList: true });

        document.body.appendChild(overlay);
    };

    /* =============================================
       GALLERY LIGHTBOX DIALOG (referensi Gallery Block)
       ============================================= */
    window.openGalleryDialog = (src, title, meta) => {
        const savedScrollY = window.scrollY;
        const escapeHtml = (value) =>
            String(value ?? '').replace(
                /[&<>"']/g,
                (char) =>
                    ({
                        '&': '&amp;',
                        '<': '&lt;',
                        '>': '&gt;',
                        '"': '&quot;',
                        "'": '&#39;',
                    })[char]
            );

        const overlay = document.createElement('div');
        overlay.className = 'fixed inset-0 z-[100] bg-black/80 lightbox-overlay';
        overlay.setAttribute('role', 'dialog');
        overlay.setAttribute('aria-modal', 'true');
        overlay.setAttribute('aria-label', title || 'Pratinjau Gambar');

        const hasCaption = Boolean(title || meta);
        overlay.innerHTML = `
            <div class="fixed left-1/2 top-1/2 z-[101] grid w-[calc(100%-2rem)] max-w-lg -translate-x-1/2 -translate-y-1/2 gap-4 overflow-hidden border border-border bg-white p-0 shadow-lg sm:max-w-2xl sm:rounded-lg">
                <button type="button" data-gallery-close class="absolute right-4 top-4 z-10 flex size-7 cursor-pointer items-center justify-center rounded-full bg-white/80 text-ink opacity-70 transition-opacity hover:opacity-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2" aria-label="Tutup">
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                </button>
                <div class="aspect-video w-full overflow-hidden bg-sage">
                    <img src="${escapeHtml(src)}" alt="${escapeHtml(title)}" class="size-full object-cover">
                </div>
                ${
                    hasCaption
                        ? `<div class="p-4 pt-0">
                            ${title ? `<h3 class="text-base font-semibold leading-none tracking-tight text-ink">${escapeHtml(title)}</h3>` : ''}
                            ${meta ? `<p class="mt-1 text-sm text-text-muted">${escapeHtml(meta)}</p>` : ''}
                        </div>`
                        : ''
                }
            </div>
        `;

        overlay.addEventListener('click', (e) => {
            if (e.target === overlay) overlay.remove();
        });

        overlay
            .querySelector('[data-gallery-close]')
            .addEventListener('click', () => overlay.remove());

        const escHandler = (e) => {
            if (e.key === 'Escape') overlay.remove();
        };
        document.addEventListener('keydown', escHandler);

        document.body.style.overflow = 'hidden';
        const cleanup = () => {
            document.removeEventListener('keydown', escHandler);
            document.body.style.overflow = '';
            if (typeof savedScrollY === 'number') {
                window.scrollTo({ top: savedScrollY, behavior: 'instant' });
            }
        };
        const mo = new MutationObserver(() => {
            if (!document.body.contains(overlay)) {
                cleanup();
                mo.disconnect();
            }
        });
        mo.observe(document.body, { childList: true });

        document.body.appendChild(overlay);
    };

    /* =============================================
       VIDEO MODAL (YOUTUBE EMBED LIGHTBOX)
       ============================================= */
    window.openVideoModal = (embedUrl, caption) => {
        const savedScrollY = window.scrollY;
        const overlay = document.createElement('div');
        overlay.className =
            'fixed inset-0 z-[100] bg-black/90 flex items-center justify-center p-3 sm:p-6 md:p-8 cursor-pointer backdrop-blur-md';
        overlay.setAttribute('role', 'dialog');
        overlay.setAttribute('aria-modal', 'true');
        overlay.setAttribute('aria-label', caption || 'Pemutar Video');
        
        // Append autoplay parameter if not present
        const urlSeparator = embedUrl.includes('?') ? '&' : '?';
        const finalUrl = embedUrl.includes('autoplay=') ? embedUrl : `${embedUrl}${urlSeparator}autoplay=1`;

        overlay.innerHTML = `
            <button class="absolute top-3 right-3 md:top-6 md:right-6 text-white/80 hover:text-white text-3xl md:text-4xl leading-none cursor-pointer transition-colors z-20" aria-label="Tutup">&times;</button>
            <div class="w-full max-w-4xl flex flex-col items-center justify-center" onclick="event.stopPropagation()">
                <div class="w-full aspect-video rounded-2xl overflow-hidden shadow-2xl bg-black border border-white/15">
                    <iframe src="${finalUrl}" title="${caption || 'Video Dokumentasi'}" class="w-full h-full" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                </div>
                ${caption ? `<p class="text-white/90 text-center mt-3 text-xs sm:text-sm font-medium drop-shadow">${caption}</p>` : ''}
            </div>
        `;

        // Close on backdrop click
        overlay.addEventListener('click', (e) => {
            if (e.target === overlay) overlay.remove();
        });

        // Close button
        overlay
            .querySelector('button')
            .addEventListener('click', () => overlay.remove());

        // Close on Escape
        const escHandler = (e) => {
            if (e.key === 'Escape') {
                overlay.remove();
                document.removeEventListener('keydown', escHandler);
            }
        };
        document.addEventListener('keydown', escHandler);

        // Prevent body scroll
        document.body.style.overflow = 'hidden';
        const cleanup = () => {
            document.body.style.overflow = '';
            if (typeof savedScrollY === 'number') {
                window.scrollTo({ top: savedScrollY, behavior: 'instant' });
            }
        };
        const mo = new MutationObserver(() => {
            if (!document.body.contains(overlay)) {
                cleanup();
                mo.disconnect();
            }
        });
        mo.observe(document.body, { childList: true });

        document.body.appendChild(overlay);
    };

    /* =============================================
       UNIVERSAL PDF VIEWER MODAL
       Allows instant viewing of PDF files in the browser
       without triggering an automatic download.
       ============================================= */
    window.openPdfViewer = (pdfUrl, title = 'Dokumen PDF', downloadUrl = null) => {
        const savedScrollY = window.scrollY;
        const downloadLink = downloadUrl || (pdfUrl + (pdfUrl.includes('?') ? '&' : '?') + 'download=1');
        const overlay = document.createElement('div');
        overlay.className =
            'fixed inset-0 z-[100] bg-black/85 flex items-center justify-center p-2 sm:p-4 md:p-6 backdrop-blur-md cursor-pointer';
        overlay.setAttribute('role', 'dialog');
        overlay.setAttribute('aria-modal', 'true');
        overlay.setAttribute('aria-label', title || 'Pratinjau Dokumen PDF');

        overlay.innerHTML = `
            <div class="relative bg-white rounded-2xl w-full max-w-5xl h-[92vh] max-h-[92vh] flex flex-col shadow-2xl overflow-hidden border border-border cursor-default" onclick="event.stopPropagation()">
                <!-- Header -->
                <div class="px-4 sm:px-6 py-3.5 bg-ink text-white flex items-center justify-between gap-3 shrink-0">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="w-8 h-8 rounded-lg bg-white/10 flex items-center justify-center text-accent shrink-0">
                            <svg class="w-4.5 h-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <h3 class="text-xs sm:text-sm md:text-base font-bold text-white truncate">${title}</h3>
                            <span class="text-[10px] sm:text-[11px] text-white/70 block">Pratinjau Dokumen PDF Resmi</span>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <a href="${pdfUrl}" target="_blank" rel="noopener noreferrer" title="Buka di Tab Baru" class="inline-flex items-center gap-1.5 px-2.5 sm:px-3 py-1.5 rounded-lg text-xs font-semibold bg-white/10 hover:bg-white/20 text-white transition-colors">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/></svg>
                            <span class="hidden sm:inline">Tab Baru</span>
                        </a>
                        <a href="${downloadLink}" download title="Unduh File PDF" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold bg-primary hover:bg-primary-hover text-white transition-colors shadow-xs">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                            <span>Unduh PDF</span>
                        </a>
                        <button type="button" class="p-1.5 rounded-lg bg-white/10 text-white/80 hover:text-white hover:bg-white/20 transition-colors cursor-pointer" aria-label="Tutup">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                </div>

                <!-- PDF Container with Native Browser PDF Viewer & Fallback -->
                <div class="flex-1 bg-ink overflow-hidden relative min-h-0 flex flex-col">
                    <object data="${pdfUrl}" type="application/pdf" class="w-full h-full border-0">
                        <iframe src="${pdfUrl}" class="w-full h-full border-0 bg-white">
                            <div class="p-8 text-center text-white/70 space-y-4 my-auto">
                                <div class="w-12 h-12 rounded-full bg-white/10 text-white/40 flex items-center justify-center mx-auto">
                                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                                </div>
                                <p class="text-sm font-medium">Dokumen PDF tidak dapat ditampilkan langsung di browser ini.</p>
                                <a href="${downloadLink}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-primary hover:bg-primary-hover text-white font-bold text-xs shadow-md">
                                    Unduh File PDF
                                </a>
                            </div>
                        </iframe>
                    </object>
                </div>

                <!-- Footer Toolbar -->
                <div class="px-4 sm:px-6 py-2.5 bg-canvas border-t border-border flex items-center justify-between text-xs text-text-muted shrink-0">
                    <span class="text-[11px] text-text-muted truncate mr-2">Gunakan kontrol bawaan browser di dalam layar PDF untuk zoom, scroll, atau navigasi halaman.</span>
                    <div class="flex items-center gap-2 shrink-0">
                        <a href="${downloadLink}" download class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold text-ink bg-sage hover:bg-sage-dark border border-border-strong transition-all">
                            <svg class="w-3.5 h-3.5 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                            <span>Download PDF</span>
                        </a>
                    </div>
                </div>
            </div>
        `;

        // Close on backdrop click
        overlay.addEventListener('click', (e) => {
            if (e.target === overlay) overlay.remove();
        });

        // Close button
        overlay
            .querySelector('button[aria-label="Tutup"]')
            .addEventListener('click', () => overlay.remove());

        // Close on Escape
        const escHandler = (e) => {
            if (e.key === 'Escape') {
                overlay.remove();
                document.removeEventListener('keydown', escHandler);
            }
        };
        document.addEventListener('keydown', escHandler);

        // Prevent body scroll & restore scroll position on close
        document.body.style.overflow = 'hidden';
        const cleanup = () => {
            document.body.style.overflow = '';
            if (typeof savedScrollY === 'number') {
                window.scrollTo({ top: savedScrollY, behavior: 'instant' });
            }
        };
        const mo = new MutationObserver(() => {
            if (!document.body.contains(overlay)) {
                cleanup();
                mo.disconnect();
            }
        });
        mo.observe(document.body, { childList: true });

        document.body.appendChild(overlay);
    };

    /* =============================================
       UNIVERSAL PARALLAX ENGINE
       Supports Desktop, Tablets (iPad, Surface, Nest Hub) & Mobile
       ============================================= */
    const initParallax = () => {
        const sections = Array.from(document.querySelectorAll('.fixed-bg-section'));
        if (!sections.length) return;

        // Desktop with mouse/pointer and screen >= 1025px uses native CSS background-attachment: fixed
        const isDesktopFixed = () => {
            return (
                window.innerWidth >= 1025 &&
                window.matchMedia &&
                window.matchMedia('(hover: hover) and (pointer: fine)').matches
            );
        };

        // Cache offsets once; scroll then only derives the translate value.
        let viewportHeight = window.innerHeight;
        let metrics = [];

        const measure = () => {
            viewportHeight = window.innerHeight;
            metrics = sections.map((section) => ({
                top: section.getBoundingClientRect().top + window.scrollY,
                height: section.offsetHeight,
                img: section.querySelector('.parallax-bg-img, .mobile-parallax-img'),
            }));
        };

        const updateParallax = (scrollY) => {
            if (prefersReducedMotion) return;

            // If desktop is using native CSS fixed background, let CSS handle it with 0 JS overhead
            if (isDesktopFixed()) {
                for (let i = 0; i < metrics.length; i++) {
                    const img = metrics[i].img;
                    if (img && img.style.transform) img.style.transform = '';
                }
                return;
            }

            const y = typeof scrollY === 'number' ? scrollY : window.scrollY;
            const min = y - 50;
            const max = y + viewportHeight + 50;

            for (let i = 0; i < metrics.length; i++) {
                const m = metrics[i];
                if (!m.img) continue;
                // Only touch sections in or near the viewport.
                if (m.top + m.height >= min && m.top <= max) {
                    m.img.style.transform = `translate3d(0, ${y - m.top}px, 0)`;
                }
            }
        };

        registerScrollTask(updateParallax);

        let resizeTicking = false;
        const onResize = () => {
            if (resizeTicking) return;
            resizeTicking = true;
            window.requestAnimationFrame(() => {
                resizeTicking = false;
                measure();
                updateParallax();
            });
        };
        window.addEventListener('resize', onResize, { passive: true });
        window.addEventListener('load', measure, { once: true });
        window.addEventListener('zein:layoutchange', () => {
            measure();
            updateParallax();
        });

        // Initial alignment
        measure();
        updateParallax();
    };

    /* =============================================
       JOURNEY TIMELINE (SECTION #skema-pendaftaran)
       Layar ditahan (sticky) lalu jalan bergeser ke samping
       mengikuti scroll. Fallback: timeline vertikal biasa.
       ============================================= */
    const initJourney = () => {
        const journey = document.querySelector('[data-journey]');
        const track = journey ? journey.querySelector('[data-journey-track]') : null;
        if (!journey || !track) return;

        const desktopQuery = window.matchMedia('(min-width: 1024px)');
        // 1 px gulir = 0,9 px geser horizontal (sedikit lebih responsif dari 1:1).
        const GLIDE_RATIO = 0.9;
        let active = false;
        let distance = 0;
        let travel = 0;

        const update = () => {
            if (!active || travel <= 0) return;
            // Saat sticky, tepi atas journey bergerak dari 0 ke -travel relatif viewport.
            const top = journey.getBoundingClientRect().top;
            const progress = Math.min(1, Math.max(0, -top / travel));
            track.style.transform = `translate3d(${(-distance * progress).toFixed(2)}px, 0, 0)`;
        };

        const measure = () => {
            active = desktopQuery.matches && !prefersReducedMotion;
            journey.classList.toggle('is-journey-active', active);

            if (!active) {
                journey.style.height = '';
                track.style.transform = '';
                travel = 0;
                return;
            }

            // Ukur tanpa transform agar lebar alami track terbaca.
            track.style.transform = '';
            distance = Math.max(0, track.scrollWidth - journey.clientWidth);
            travel = Math.round(distance * GLIDE_RATIO);

            // Tinggi ekstra = panjang gulir yang dibutuhkan untuk menggeser track penuh.
            journey.style.height = travel > 0 ? `${window.innerHeight + travel}px` : '';
            update();
        };

        registerScrollTask(update);

        let resizeTicking = false;
        window.addEventListener('resize', () => {
            if (resizeTicking) return;
            resizeTicking = true;
            window.requestAnimationFrame(() => {
                resizeTicking = false;
                measure();
            });
        }, { passive: true });

        window.addEventListener('load', measure, { once: true });
        window.addEventListener('zein:layoutchange', measure);
        if (document.fonts && document.fonts.ready) {
            document.fonts.ready.then(measure).catch(() => {});
        }

        measure();
    };

    initParallax();
    initJourney();
});

