/**
 * PT. Zein Internasional — Universal Scroll & Element Preservation Engine
 * =====================================================================
 * Mempertahankan posisi scroll, active tab, dan target element viewport
 * di seluruh aksi verifikasi dokumen (upload, update, approve, reject, modal close).
 */

const STORAGE_KEY = 'zein_scroll_preserve';
const MAX_STALE_MS = 60000; // 60 detik batas kadaluarsa snapshot

/**
 * Simpan snapshot scroll saat ini ke sessionStorage
 */
export function saveScrollState(targetCardId = null, extraData = {}) {
    try {
        const state = {
            scrollY: window.scrollY,
            scrollX: window.scrollX,
            pathname: window.location.pathname,
            timestamp: Date.now(),
            targetCardId: targetCardId || null,
            ...extraData
        };
        sessionStorage.setItem(STORAGE_KEY, JSON.stringify(state));
    } catch (e) {
        // Fallback jika quota storage penuh atau di mode incognito khusus
    }
}

/**
 * Ambil snapshot yang masih valid untuk halaman saat ini
 */
export function getSavedScrollState() {
    try {
        const raw = sessionStorage.getItem(STORAGE_KEY);
        if (!raw) return null;
        const state = JSON.parse(raw);
        if (!state || typeof state !== 'object') return null;

        // Pastikan snapshot berasal dari pathname yang sama dan belum kadaluarsa
        if (state.pathname === window.location.pathname && (Date.now() - state.timestamp < MAX_STALE_MS)) {
            return state;
        }
        // Jika beda halaman atau sudah basi, bersihkan
        sessionStorage.removeItem(STORAGE_KEY);
    } catch (e) {
        sessionStorage.removeItem(STORAGE_KEY);
    }
    return null;
}

/**
 * Bersihkan snapshot
 */
export function clearSavedScrollState() {
    try {
        sessionStorage.removeItem(STORAGE_KEY);
    } catch (e) {}
}

/**
 * Eksekusi restorasi scroll dan penataan viewport ke card target
 */
export function restoreScrollPosition() {
    const state = getSavedScrollState();
    if (!state) return;

    // Matikan scrollRestoration otomatis bawaan browser agar tidak konflik
    if ('scrollRestoration' in history) {
        history.scrollRestoration = 'manual';
    }

    const html = document.documentElement;
    const hadScrollSmooth = html.classList.contains('scroll-smooth');
    if (hadScrollSmooth) {
        html.classList.remove('scroll-smooth');
    }

    let highlightDone = false;

    const doScroll = () => {
        let restoredByTarget = false;

        if (state.targetCardId) {
            const targetEl = document.getElementById(state.targetCardId);
            if (targetEl) {
                // Periksa apakah elemen visible
                const rect = targetEl.getBoundingClientRect();
                if (rect.height > 0 || rect.width > 0 || targetEl.offsetHeight > 0) {
                    targetEl.scrollIntoView({
                        block: 'center',
                        inline: 'nearest',
                        behavior: 'instant'
                    });
                    restoredByTarget = true;

                    // Efek highlight visual halus agar pengguna langsung mengetahui card yang baru diproses
                    if (!highlightDone && !targetEl.dataset.preservedHighlight) {
                        targetEl.dataset.preservedHighlight = 'true';
                        targetEl.classList.add('ring-2', 'ring-[#1B3B2B]/40', 'transition-all', 'duration-500');
                        setTimeout(() => {
                            targetEl.classList.remove('ring-2', 'ring-[#1B3B2B]/40');
                            delete targetEl.dataset.preservedHighlight;
                        }, 1800);
                        highlightDone = true;
                    }
                }
            }
        }

        // Jika card target tidak ditemukan atau belum visible, kembalikan posisi scroll Y presisi
        if (!restoredByTarget && typeof state.scrollY === 'number') {
            window.scrollTo({
                top: state.scrollY,
                left: state.scrollX || 0,
                behavior: 'instant'
            });
        }
    };

    // Multi-phase execution:
    // Menjamin scroll tetap presisi walau Alpine, gambar, atau font merender ulang tinggi halaman
    doScroll();

    if (window.requestAnimationFrame) {
        requestAnimationFrame(doScroll);
    }

    const timeouts = [40, 120, 250, 450];
    timeouts.forEach((delay) => setTimeout(doScroll, delay));

    // Cleanup setelah layout benar-benar stabil
    setTimeout(() => {
        if (hadScrollSmooth) {
            html.classList.add('scroll-smooth');
        }
        if ('scrollRestoration' in history) {
            history.scrollRestoration = 'auto';
        }
        clearSavedScrollState();
    }, 700);
}

// Inisialisasi event listener otomatis saat DOM dimuat
export function initScrollPreservation() {
    // 1. Tangkap seluruh form submission di halaman verifikasi dokumen
    document.addEventListener('submit', (e) => {
        const form = e.target;
        if (!form || !(form instanceof HTMLFormElement)) return;

        // Cari anchor target:
        // Prioritas 1: data-scroll-anchor eksplisit pada form
        // Prioritas 2: submitter button dengan data-scroll-anchor
        // Prioritas 3: Card induk terdekat ([id^="doc-card-"], [id^="departure-doc-"], [id^="jamaah-doc-"], dll)
        let anchorId = form.dataset.scrollAnchor || null;

        if (!anchorId && e.submitter && e.submitter.dataset && e.submitter.dataset.scrollAnchor) {
            anchorId = e.submitter.dataset.scrollAnchor;
        }

        if (!anchorId) {
            const cardEl = form.closest('[id^="doc-card-"], [id^="departure-doc-"], [id^="jamaah-doc-"], [id^="member-card-"]');
            if (cardEl && cardEl.id) {
                anchorId = cardEl.id;
            }
        }

        saveScrollState(anchorId);
    }, true);

    // 2. Cek apakah ada snapshot tersimpan segera saat script berjalan
    if (getSavedScrollState()) {
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', restoreScrollPosition);
        } else {
            restoreScrollPosition();
        }

        window.addEventListener('load', restoreScrollPosition);
        document.addEventListener('alpine:initialized', restoreScrollPosition);
    }
}

// Daftarkan global helper ke window
if (typeof window !== 'undefined') {
    window.ZeinScrollPreserve = {
        save: saveScrollState,
        restore: restoreScrollPosition,
        clear: clearSavedScrollState,
        get: getSavedScrollState
    };
    initScrollPreservation();
}
