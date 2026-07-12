import { animate, stagger } from 'framer-motion/dom';
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

const EASE_OUT = [0.16, 1, 0.3, 1];
const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

// Business hours: open 09:00, close 22:00, hourly slots. Kept in sync with
// the matching PHP constants in BookingController (OPEN_TIME / CLOSE_TIME).
const OPEN_MINUTES = 9 * 60;
const CLOSE_MINUTES = 22 * 60;
const SLOT_INTERVAL_MINUTES = 60;

function timeToMinutes(hhmm) {
    const [hours, minutes] = hhmm.split(':').map(Number);
    return hours * 60 + minutes;
}

function minutesToTime(totalMinutes) {
    const hours = String(Math.floor(totalMinutes / 60)).padStart(2, '0');
    const minutes = String(totalMinutes % 60).padStart(2, '0');
    return `${hours}:${minutes}`;
}

function todayIso() {
    const now = new Date();
    return `${now.getFullYear()}-${String(now.getMonth() + 1).padStart(2, '0')}-${String(now.getDate()).padStart(2, '0')}`;
}

/**
 * Booking form state, read from the #booking-form-data <script type="application/json">
 * tag rendered by book.blade.php. Kept out of any HTML attribute entirely so the
 * (fairly large) service/barber payload can never collide with attribute-quote parsing.
 */
document.addEventListener('alpine:init', () => {
    window.Alpine.data('bookingForm', () => {
        const dataEl = document.getElementById('booking-form-data');
        const payload = dataEl ? JSON.parse(dataEl.textContent) : { services: [], barbers: [], old: {} };

        return {
            serviceId: payload.old.serviceId || '',
            barberId: payload.old.barberId || '',
            date: payload.old.date || '',
            time: payload.old.time || '',
            services: payload.services,
            barbers: payload.barbers,
            bookedRanges: [],
            loadingSlots: false,

            init() {
                this.$watch('barberId', () => this.fetchAvailability());
                this.$watch('date', () => this.fetchAvailability());
                // Switching services changes each slot's duration/fit, so a
                // previously valid time can become invalid without needing
                // a fresh fetch - just re-check it against the new slots.
                this.$watch('serviceId', () => this.pruneInvalidTime());
                if (this.barberId && this.date) this.fetchAvailability();
            },

            /** Clears the selected time if it's no longer among the currently valid, non-disabled slots. */
            pruneInvalidTime() {
                if (this.time && !this.timeSlots.some((slot) => slot.value === this.time && !slot.disabled)) {
                    this.time = '';
                }
            },

            /** Pulls existing bookings for the chosen barber + date so already-booked hours can be greyed out. */
            async fetchAvailability() {
                if (!this.barberId || !this.date) {
                    this.bookedRanges = [];
                    return;
                }

                this.loadingSlots = true;
                try {
                    const params = new URLSearchParams({ barber_id: this.barberId, date: this.date });
                    const response = await fetch(`/booking/availability?${params}`, {
                        headers: { Accept: 'application/json' },
                    });
                    const data = await response.json();
                    this.bookedRanges = (data.bookings || []).map((booking) => ({
                        start: timeToMinutes(booking.start),
                        end: timeToMinutes(booking.end),
                    }));
                } catch (error) {
                    console.error('Gagal memuat jadwal tersedia', error);
                    this.bookedRanges = [];
                } finally {
                    this.loadingSlots = false;
                    this.pruneInvalidTime();
                }
            },

            /**
             * Hourly slots from open to close, trimmed so the selected
             * service's duration always fits before closing time, and
             * marked disabled where they'd overlap an existing booking or
             * (for today's date) have already passed.
             */
            get timeSlots() {
                const duration = this.selectedService ? this.selectedService.duration : 60;
                const isToday = this.date === todayIso();
                const now = new Date();
                const nowMinutes = now.getHours() * 60 + now.getMinutes();

                const slots = [];
                for (
                    let start = OPEN_MINUTES;
                    start + duration <= CLOSE_MINUTES && start <= CLOSE_MINUTES - SLOT_INTERVAL_MINUTES;
                    start += SLOT_INTERVAL_MINUTES
                ) {
                    const end = start + duration;
                    const overlapsBooking = this.bookedRanges.some((range) => start < range.end && end > range.start);
                    const isPast = isToday && start <= nowMinutes;
                    slots.push({
                        value: minutesToTime(start),
                        label: minutesToTime(start),
                        disabled: overlapsBooking || isPast,
                    });
                }
                return slots;
            },

            selectTime(slot) {
                if (slot.disabled) return;
                this.time = slot.value;
            },

            get selectedService() {
                return this.services.find((s) => s.id === this.serviceId) || null;
            },
            get selectedBarber() {
                return this.barbers.find((b) => b.id === this.barberId) || null;
            },
            get formattedPrice() {
                return this.selectedService ? 'Rp' + this.selectedService.price.toLocaleString('id-ID') : '—';
            },
        };
    });
});

/**
 * Black curtain wipe played between page loads. Since this site is
 * server-rendered Blade (no SPA router), "page transition" means:
 * animate the curtain away on load, and animate it back in over a real
 * <a> navigation before letting the browser follow the link.
 */
function initPageCurtain() {
    const curtain = document.getElementById('page-curtain');
    if (!curtain) return;

    if (prefersReducedMotion) {
        curtain.style.transform = 'translateY(-100%)';
    } else {
        animate(curtain, { y: ['0%', '-100%'] }, { duration: 0.65, ease: EASE_OUT, delay: 0.05 });
    }

    document.addEventListener('click', (event) => {
        if (event.defaultPrevented || event.button !== 0) return;
        if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;

        const link = event.target.closest('a[href]');
        if (!link) return;

        const url = new URL(link.href, window.location.href);
        const isSamePage = url.pathname === window.location.pathname && url.search === window.location.search;
        const isInternal = url.origin === window.location.origin;
        const opensNewContext = link.target && link.target !== '_self';
        const isSpecialLink = link.hasAttribute('download') || url.protocol === 'mailto:' || url.protocol === 'tel:' || link.getAttribute('href').startsWith('#');

        if (!isInternal || opensNewContext || isSpecialLink || isSamePage) return;

        event.preventDefault();

        if (prefersReducedMotion) {
            window.location.href = link.href;
            return;
        }

        animate(curtain, { y: ['-100%', '0%'] }, { duration: 0.4, ease: EASE_OUT }).finished.then(() => {
            window.location.href = link.href;
        });
    });
}

/** Generic scroll-reveal for any element marked data-reveal, staggered within data-reveal-group containers. */
function initScrollReveal() {
    const groups = document.querySelectorAll('[data-reveal-group]');
    const standalone = document.querySelectorAll('[data-reveal]:not([data-reveal-group] [data-reveal])');

    if (prefersReducedMotion) {
        document.querySelectorAll('[data-reveal]').forEach((el) => { el.style.opacity = 1; });
        return;
    }

    const revealItems = (items) => {
        animate(items, { opacity: [0, 1], y: [28, 0] }, { duration: 0.7, delay: stagger(0.08), ease: EASE_OUT });
    };

    const observer = new IntersectionObserver((entries, obs) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            const container = entry.target;
            const items = container.hasAttribute('data-reveal-group')
                ? container.querySelectorAll('[data-reveal]')
                : [container];
            revealItems(items);
            obs.unobserve(container);
        });
    }, { threshold: 0.15, rootMargin: '0px 0px -10% 0px' });

    groups.forEach((el) => observer.observe(el));
    standalone.forEach((el) => observer.observe(el));
}

/** Subtle magnetic pull for the 1-2 focal CTAs marked data-magnetic. Desktop precise-pointer only. */
function initMagnetic() {
    if (prefersReducedMotion || !window.matchMedia('(pointer: fine)').matches) return;

    document.querySelectorAll('[data-magnetic]').forEach((el) => {
        const strength = 0.35;

        el.addEventListener('mousemove', (event) => {
            const rect = el.getBoundingClientRect();
            const x = (event.clientX - rect.left - rect.width / 2) * strength;
            const y = (event.clientY - rect.top - rect.height / 2) * strength;
            animate(el, { transform: `translate(${x}px, ${y}px)` }, { duration: 0.4, ease: EASE_OUT });
        });

        el.addEventListener('mouseleave', () => {
            animate(el, { transform: 'translate(0px, 0px)' }, { duration: 0.5, ease: EASE_OUT });
        });
    });
}

/**
 * GSAP treatment for the hero's scissors photo, layered so each animation
 * owns a distinct transform property on [data-hero-photo] and none fight
 * each other: `y` for scroll parallax, `rotation` for idle wobble + the
 * hover "snip", `rotationX`/`rotationY` for pointer tilt. Entrance
 * (opacity/scale/y) lives on the [data-hero-bg] wrapper instead, since
 * that also owns `y` during its one-time intro.
 */
function initHeroPhoto(hero) {
    const wrapper = hero.querySelector('[data-hero-bg]');
    const photo = hero.querySelector('[data-hero-photo]');
    const cta = hero.querySelector('[data-hero-cta]');
    if (!wrapper || !photo) return;

    if (prefersReducedMotion) {
        gsap.set(wrapper, { opacity: 1 });
        return;
    }

    gsap.set(wrapper, { perspective: 1200 });

    // Gentle continuous sway once the entrance settles - keeps a static
    // photo feeling alive. Paused/resumed around the hover "snip" below so
    // the two never write conflicting values to `rotation` at once.
    let wobbleTween = null;
    function startWobble() {
        wobbleTween = gsap.to(photo, { rotation: 2, duration: 2.8, ease: 'sine.inOut', yoyo: true, repeat: -1 });
    }

    gsap.fromTo(
        wrapper,
        { opacity: 0, scale: 1.08, y: 24 },
        { opacity: 1, scale: 1, y: 0, duration: 1.4, delay: 0.2, ease: 'power3.out', onComplete: startWobble }
    );

    // Scroll-linked parallax: as the hero scrolls out of view, the photo
    // drifts upward slightly - scrubbed to scroll position, not time.
    gsap.to(photo, {
        y: -40,
        ease: 'none',
        scrollTrigger: { trigger: hero, start: 'top top', end: 'bottom top', scrub: 0.6 },
    });

    // Pointer-driven 3D tilt for depth, desktop precise-pointer only.
    if (window.matchMedia('(pointer: fine)').matches) {
        const setTiltY = gsap.quickTo(photo, 'rotationX', { duration: 0.6, ease: 'power3.out' });
        const setTiltX = gsap.quickTo(photo, 'rotationY', { duration: 0.6, ease: 'power3.out' });

        wrapper.addEventListener('pointermove', (event) => {
            const rect = wrapper.getBoundingClientRect();
            const px = (event.clientX - rect.left) / rect.width - 0.5;
            const py = (event.clientY - rect.top) / rect.height - 0.5;
            setTiltX(px * 16);
            setTiltY(py * -16);
        });

        wrapper.addEventListener('pointerleave', () => {
            setTiltX(0);
            setTiltY(0);
        });
    }

    // Quick "snip" gesture when hovering the booking CTA - ties the photo
    // to the page's primary action, echoing the old 3D model's behaviour.
    if (cta) {
        cta.addEventListener('pointerenter', () => {
            if (wobbleTween) wobbleTween.pause();
            gsap.timeline({ onComplete: () => { if (wobbleTween) wobbleTween.resume(); } })
                .to(photo, { rotation: -6, duration: 0.12, ease: 'power1.in' })
                .to(photo, { rotation: 6, duration: 0.12, ease: 'power1.inOut' })
                .to(photo, { rotation: 0, duration: 0.25, ease: 'back.out(2)' });
        });
    }
}

/**
 * Hero entrance, driven by GSAP: the scissors photo gets its own treatment
 * in initHeroPhoto() above, and this text/CTA reveal is timed to unfold
 * alongside it.
 */
function initHero() {
    const hero = document.querySelector('[data-hero]');
    if (!hero) return;

    initHeroPhoto(hero);

    const eyebrows = hero.querySelectorAll('[data-hero-eyebrow]');
    const lines = hero.querySelectorAll('[data-hero-line]');
    const sub = hero.querySelector('[data-hero-sub]');
    const cta = hero.querySelector('[data-hero-cta]');
    const scrollCue = hero.querySelector('[data-hero-scroll]');
    const animated = [...eyebrows, ...lines, sub, cta, scrollCue].filter(Boolean);

    if (prefersReducedMotion) {
        gsap.set(animated, { opacity: 1 });
        return;
    }

    const tl = gsap.timeline({ defaults: { ease: 'expo.out' } });
    if (eyebrows.length) tl.fromTo(eyebrows, { opacity: 0, y: 12 }, { opacity: 1, y: 0, duration: 0.6, stagger: 0.1 }, 0.5);
    if (lines.length) tl.fromTo(lines, { opacity: 0, y: 48 }, { opacity: 1, y: 0, duration: 0.9, stagger: 0.12 }, 0.65);
    if (sub) tl.fromTo(sub, { opacity: 0, y: 24 }, { opacity: 1, y: 0, duration: 0.8 }, 1.1);
    if (cta) tl.fromTo(cta, { opacity: 0, y: 24 }, { opacity: 1, y: 0, duration: 0.8 }, 1.25);
    if (scrollCue) tl.fromTo(scrollCue, { opacity: 0 }, { opacity: 1, duration: 0.6 }, 1.5);

    if (cta) {
        cta.addEventListener('pointerenter', () => gsap.to(cta, { scale: 1.04, duration: 0.3, ease: 'power2.out' }));
        cta.addEventListener('pointerleave', () => gsap.to(cta, { scale: 1, duration: 0.3, ease: 'power2.out' }));
    }
}

document.addEventListener('DOMContentLoaded', () => {
    initPageCurtain();
    initHero();
    initScrollReveal();
    initMagnetic();
});
