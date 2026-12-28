/**
 * Mobile animated tab bar
 * -----------------------
 * Reproduces the curved cut-out indicator, raised active bubble, icon stroke
 * draw-in and dynamic page tint. Tabs are real links: on tap the animation
 * plays first, then the browser navigates to the tab's URL.
 */
const TAB_DURATION = 560;

function initMobileTabBar() {
    const root = document.querySelector('[data-mobile-tabbar]');
    if (!root || root.dataset.tabbarReady === 'true') return;

    const menu = root.querySelector('[data-tabbar-menu]');
    const border = root.querySelector('[data-tabbar-border]');
    const items = Array.from(root.querySelectorAll('[data-tabbar-item]'));
    if (!menu || !border || items.length === 0) return;

    root.dataset.tabbarReady = 'true';

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    let activeIndex = Math.max(0, items.findIndex((item) => item.classList.contains('is-active')));
    let navigating = false;

    const offsetBorder = (index) => {
        const activeItem = items[index];
        if (!activeItem) return;
        const itemRect = activeItem.getBoundingClientRect();
        const menuRect = menu.getBoundingClientRect();
        const left = Math.floor(
            itemRect.left - menuRect.left - (border.offsetWidth - itemRect.width) / 2
        );
        border.style.transform = `translate3d(${left}px, 0, 0)`;
    };

    const setActiveTab = (index, withTransition = true, tintPage = false) => {
        activeIndex = index;

        if (withTransition) {
            menu.classList.remove('is-instant');
        } else {
            menu.classList.add('is-instant');
        }

        items.forEach((item, idx) => {
            const isActive = idx === index;
            item.classList.toggle('is-active', isActive);
            if (isActive) {
                item.setAttribute('aria-current', 'page');
            } else {
                item.removeAttribute('aria-current');
            }
        });

        offsetBorder(index);

        if (tintPage) {
            const tint = items[index]?.dataset.tint;
            if (tint) {
                document.body.classList.add('mtb-page-tint');
                document.body.style.backgroundColor = tint;
            }
        }

        if (!withTransition) {
            // Re-enable transitions on the next frame so the first paint settles in place.
            window.requestAnimationFrame(() => {
                window.requestAnimationFrame(() => {
                    menu.classList.remove('is-instant');
                    root.classList.add('is-ready');
                });
            });
        } else {
            root.classList.add('is-ready');
        }
    };

    items.forEach((item, index) => {
        item.addEventListener('click', (event) => {
            if (
                event.defaultPrevented ||
                event.button !== 0 ||
                event.metaKey ||
                event.ctrlKey ||
                event.shiftKey ||
                event.altKey
            ) {
                return;
            }

            // Already on this tab: let the browser follow the link normally.
            if (index === activeIndex && !navigating) return;

            const href = item.getAttribute('href');
            if (!href) return;

            event.preventDefault();
            if (navigating) return;
            navigating = true;

            setActiveTab(index, true, true);

            const go = () => {
                window.location.href = href;
            };

            if (prefersReducedMotion) {
                go();
                return;
            }

            window.setTimeout(go, TAB_DURATION);
        });
    });

    let resizeTicking = false;
    window.addEventListener('resize', () => {
        if (resizeTicking) return;
        resizeTicking = true;
        window.requestAnimationFrame(() => {
            resizeTicking = false;
            menu.classList.add('is-instant');
            offsetBorder(activeIndex);
            window.requestAnimationFrame(() => {
                if (!navigating) menu.classList.remove('is-instant');
            });
        });
    }, { passive: true });

    window.addEventListener('load', () => {
        offsetBorder(activeIndex);
    }, { once: true });

    // Initial positioning without animation.
    setActiveTab(activeIndex, false, false);
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initMobileTabBar, { once: true });
} else {
    initMobileTabBar();
}
