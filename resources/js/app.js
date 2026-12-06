import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import './scroll-preservation';

gsap.registerPlugin(ScrollTrigger);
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

    /* =============================================
       GSAP SCROLL CHOREOGRAPHY (GPU-accelerated, deterministic)
       ============================================= */
    const initMotionEngine = () => {
        const isMobile =
            window.matchMedia('(max-width: 767px)').matches ||
            (window.matchMedia('(pointer: coarse)').matches && window.innerWidth < 1024);

        const revealAll = () => {
            document
                .querySelectorAll('[data-reveal], [data-reveal-child]')
                .forEach((el) => {
                    el.style.opacity = '1';
                    el.style.transform = 'none';
                    el.classList.add('revealed');
                });
        };

        // Respect the OS setting: no scroll choreography at all.
        if (prefersReducedMotion) {
            revealAll();
            return;
        }

        // Group animated units by their owning section so a whole section
        // shares ONE ScrollTrigger instead of one per element/group.
        const groups = new Map();
        const getGroup = (el) => {
            const host = el.closest('section, header, footer') || document.body;
            if (!groups.has(host)) groups.set(host, []);
            return groups.get(host);
        };

        // Staggered parent groups
        document.querySelectorAll('[data-reveal-stagger]').forEach((parent) => {
            const children = Array.from(
                parent.querySelectorAll('[data-reveal-child]')
            );
            if (!children.length) return;
            const step = Math.min(
                0.09,
                (parseInt(parent.dataset.revealStagger, 10) || 70) / 1000
            );
            getGroup(parent).push({
                targets: children,
                stagger: isMobile ? Math.min(step, 0.05) : step,
                delay: 0,
                y: isMobile ? 8 : 18,
            });
        });

        // Standalone reveal blocks
        document.querySelectorAll('[data-reveal]').forEach((el) => {
            if (el.closest('[data-reveal-stagger]')) return;
            getGroup(el).push({
                targets: [el],
                stagger: 0,
                delay: (parseInt(el.dataset.revealDelay, 10) || 0) / 1000,
                y: isMobile ? 8 : 18,
            });
        });

        const viewportHeight = window.innerHeight;

        groups.forEach((units, host) => {
            const hostTop = host.getBoundingClientRect().top;

            // Already on screen: never hide it (prevents flicker/hidden content).
            // It simply stays visible, exactly as it was before motion init.
            if (hostTop <= viewportHeight * 0.82) {
                units.forEach((unit) => {
                    unit.targets.forEach((el) => el.classList.add('revealed'));
                });
                return;
            }

            const allTargets = [];
            units.forEach((unit) => {
                gsap.set(unit.targets, { autoAlpha: 0, y: unit.y });
                allTargets.push(...unit.targets);
            });

            const tl = gsap.timeline({
                scrollTrigger: {
                    trigger: host,
                    start: 'top 88%',
                    once: true,
                },
                onComplete: () => {
                    allTargets.forEach((el) => el.classList.add('revealed'));
                },
            });

            let position = 0;
            units.forEach((unit) => {
                tl.to(
                    unit.targets,
                    {
                        autoAlpha: 1,
                        y: 0,
                        duration: isMobile ? 0.4 : 0.6,
                        stagger: unit.stagger,
                        ease: 'power3.out',
                        clearProps: 'transform,opacity,visibility',
                    },
                    position
                );
                position += (unit.delay || 0) + 0.08;
            });
        });

        // Scrub effects are desktop-only: on mobile they add per-frame work
        // without improving the (smaller) visual payoff.
        if (!isMobile) {
            // Subtle editorial media zoom on scroll
            document.querySelectorAll('[data-scroll-zoom]').forEach((media) => {
                gsap.fromTo(
                    media,
                    { scale: 0.96 },
                    {
                        scale: 1,
                        ease: 'none',
                        scrollTrigger: {
                            trigger: media,
                            start: 'top 92%',
                            end: 'top 35%',
                            scrub: 0.6,
                        },
                    }
                );
            });

            // Hero backdrop subtle depth scrub
            const heroBackdrop = document.querySelector('[data-hero-backdrop]');
            if (heroBackdrop) {
                gsap.to(heroBackdrop, {
                    scale: 1.06,
                    yPercent: 4,
                    ease: 'none',
                    scrollTrigger: {
                        trigger: '#hero',
                        start: 'top top',
                        end: 'bottom top',
                        scrub: true,
                    },
                });
            }
        }
    };

    // Initialize motion only after the page has painted (window load), so
    // GSAP/ScrollTrigger setup never blocks first contentful paint.
    let motionStarted = false;
    const startMotionEngine = () => {
        if (motionStarted) return;
        motionStarted = true;
        try {
            initMotionEngine();
        } catch (error) {
            // Safety net: never leave content stranded in a hidden state.
            document
                .querySelectorAll('[data-reveal], [data-reveal-child]')
                .forEach((el) => {
                    el.style.opacity = '1';
                    el.style.transform = 'none';
                    el.classList.add('revealed');
                });
        }
        window.dispatchEvent(new CustomEvent('zein:layoutchange'));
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

        measure();
        updateActiveSection();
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

    initParallax();
});

