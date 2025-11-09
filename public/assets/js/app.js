(function ($) {
    'use strict';

    const slider = document.querySelector('[data-slider]');
    if (slider) {
        const slides = Array.from(slider.querySelectorAll('.hero-slide'));
        if (!slides.length) {
            return;
        }
        const dotsContainer = slider.querySelector('[data-slider-dots]');
        let current = 0;
        const activate = (index) => {
            slides.forEach((slide, idx) => {
                slide.classList.toggle('is-active', idx === index);
            });
            if (dotsContainer) {
                dotsContainer.querySelectorAll('.hero-dot').forEach((dot, idx) => {
                    dot.classList.toggle('is-active', idx === index);
                });
            }
        };
        slides.forEach((_slide, idx) => {
            if (!dotsContainer) {
                return;
            }
            const dot = document.createElement('button');
            dot.type = 'button';
            dot.className = 'hero-dot';
            dot.addEventListener('click', () => {
                current = idx;
                activate(current);
            });
            dotsContainer.appendChild(dot);
        });
        const tick = () => {
            current = (current + 1) % slides.length;
            activate(current);
        };
        activate(0);
        if (slides.length > 1) {
            setInterval(tick, 5000);
        }
    }

    const mobileNav = document.querySelector('[data-mobile-nav]');
    const toggleMobileNav = document.querySelector('[data-toggle-mobile-nav]');
    if (mobileNav && toggleMobileNav) {
        const toggle = () => mobileNav.classList.toggle('is-open');
        toggleMobileNav.addEventListener('click', toggle);
        mobileNav.addEventListener('click', (event) => {
            if (event.target === mobileNav) {
                toggle();
            }
        });
        mobileNav.addEventListener('touchstart', (event) => {
            const startX = event.touches[0].clientX;
            const handleMove = (moveEvent) => {
                const diff = moveEvent.touches[0].clientX - startX;
                if (diff < -70) {
                    toggle();
                    mobileNav.removeEventListener('touchmove', handleMove);
                }
            };
            mobileNav.addEventListener('touchmove', handleMove);
            mobileNav.addEventListener('touchend', () => mobileNav.removeEventListener('touchmove', handleMove), { once: true });
        });
    }

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                const target = entry.target;
                target.classList.remove('skeleton', 'shimmer');
                observer.unobserve(target);
            }
        });
    }, { threshold: 0.35 });

    document.querySelectorAll('.skeleton').forEach((el) => observer.observe(el));

    const commentsBox = document.querySelector('[data-comments]');
    if (commentsBox && window.EventSource) {
        try {
            const stream = new EventSource(lang_path('api/comments/stream'));
            stream.addEventListener('comment', (event) => {
                const payload = JSON.parse(event.data);
                console.debug('Live comment:', payload);
            });
        } catch (_e) {
            $.getJSON(lang_path('api/comments'), { since_id: 0 });
        }
    }
})(jQuery);
