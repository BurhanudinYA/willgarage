document.addEventListener('DOMContentLoaded', function () {
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (prefersReducedMotion) return;

    if (typeof Lenis !== 'undefined' && typeof gsap !== 'undefined') {
        gsap.registerPlugin(ScrollTrigger);

        const lenis = new Lenis({
            duration: 1.15,
            easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
            smoothWheel: true,
            wheelMultiplier: 1,
            touchMultiplier: 1.5,
        });

        lenis.on('scroll', ScrollTrigger.update);

        gsap.ticker.add((time) => {
            lenis.raf(time * 1000);
        });

        gsap.ticker.lagSmoothing(0);
        window.wgLenis = lenis;
    }

    if (typeof gsap !== 'undefined') {
        const authCard = document.querySelector('.wg-auth-card');

        if (authCard) {
            const tl = gsap.timeline({ defaults: { ease: 'power3.out' } });

            tl.from(authCard, {
                y: 28,
                opacity: 0,
                scale: 0.98,
                duration: 0.55,
                clearProps: 'transform',
            })
            .from('.wg-auth-logo-box', {
                y: -14,
                opacity: 0,
                scale: 0.9,
                duration: 0.4,
                clearProps: 'transform',
            }, '-=0.32')
            .from('.wg-auth-tabs', {
                y: 12,
                opacity: 0,
                duration: 0.35,
                clearProps: 'transform',
            }, '-=0.25')
            .from('.wg-auth-card form .mb-3, .wg-auth-options', {
                y: 14,
                opacity: 0,
                duration: 0.35,
                stagger: 0.07,
                clearProps: 'transform',
            }, '-=0.2')

            .from('.wg-auth-submit-box, .wg-auth-footer-text', {
                y: 12,
                opacity: 0,
                duration: 0.35,
                stagger: 0.06,
                clearProps: 'transform',
            }, '-=0.18');
        }

        gsap.utils.toArray('[data-wg-reveal]').forEach((el) => {
            gsap.from(el, {
                y: 32,
                opacity: 0,
                duration: 0.65,
                ease: 'power3.out',
                clearProps: 'transform',
                scrollTrigger: {
                    trigger: el,
                    start: 'top 88%',
                    once: true,
                },
            });
        });

        // Universal Stagger Group untuk daftar kartu / grid
        gsap.utils.toArray('[data-wg-stagger]').forEach((group) => {
            const items = group.children;
            if (!items.length) return;

            gsap.from(items, {
                y: 24,
                opacity: 0,
                duration: 0.55,
                stagger: 0.09,
                ease: 'power3.out',
                clearProps: 'transform',
                scrollTrigger: {
                    trigger: group,
                    start: 'top 86%',
                    once: true,
                },
            });
        });
    }

    if (window.Motion && typeof window.Motion.animate === 'function') {
        const { animate, spring } = window.Motion;

        document.querySelectorAll('.btn-wg-orange').forEach((btn) => {
            btn.addEventListener('pointerenter', () => {
                if (btn.disabled) return;
                animate(btn, { scale: 1.03 }, { easing: spring({ stiffness: 420, damping: 22 }) });
            });

            btn.addEventListener('pointerleave', () => {
                animate(btn, { scale: 1 }, { easing: spring({ stiffness: 420, damping: 25 }) });
            });

            btn.addEventListener('pointerdown', () => {
                if (btn.disabled) return;
                animate(btn, { scale: 0.96 }, { easing: spring({ stiffness: 500, damping: 20 }) });
            });

            btn.addEventListener('pointerup', () => {
                if (btn.disabled) return;
                animate(btn, { scale: 1.03 }, { easing: spring({ stiffness: 420, damping: 22 }) });
            });
        });

        document.querySelectorAll('.wg-auth-tab, .wg-password-toggle').forEach((el) => {
            el.addEventListener('pointerdown', () => {
                animate(el, { scale: 0.93 }, { easing: spring({ stiffness: 480, damping: 22 }) });
            });

            el.addEventListener('pointerup', () => {
                animate(el, { scale: 1 }, { easing: spring({ stiffness: 450, damping: 24 }) });
            });

            el.addEventListener('pointerleave', () => {
                animate(el, { scale: 1 }, { easing: spring({ stiffness: 450, damping: 24 }) });
            });
        });

        const alertBox = document.querySelector('.wg-auth-alert');
        if (alertBox) {
            animate(
                alertBox,
                { x: [-6, 6, -4, 4, 0] },
                { duration: 0.38, easing: 'ease-out' }
            );
        }
    }
});
