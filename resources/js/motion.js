/**
 * PT. Zein Internasional — GSAP Scroll Choreography
 * ==================================================
 * Dimuat hanya di halaman publik yang memakai atribut motion
 * (data-reveal, data-scroll-zoom, data-hero-backdrop). Admin dan portal
 * jamaah tidak mengimpor modul ini sehingga GSAP tidak ikut terunduh.
 *
 * Perilaku animasi identik dengan implementasi sebelumnya.
 */

import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

export function initMotionEngine(prefersReducedMotion) {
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
}
