(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('[data-home-carousel]').forEach(function (carousel) {
            const slides = Array.from(carousel.querySelectorAll('[data-home-carousel-slide]'));
            const indicators = Array.from(carousel.querySelectorAll('[data-home-carousel-to]'));
            const status = carousel.querySelector('[data-home-carousel-status]');
            const previous = carousel.querySelector('[data-home-carousel-previous]');
            const next = carousel.querySelector('[data-home-carousel-next]');
            const rotation = carousel.querySelector('[data-home-carousel-rotation]');

            if (slides.length < 2 || !previous || !next) {
                return;
            }

            let activeIndex = 0;
            let autoplayPaused = false;
            let autoplayTimer = null;
            const prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            function showSlide(index) {
                activeIndex = (index + slides.length) % slides.length;

                slides.forEach(function (slide, slideIndex) {
                    const isActive = slideIndex === activeIndex;
                    slide.classList.toggle('is-active', isActive);
                    slide.setAttribute('aria-hidden', String(!isActive));
                });

                indicators.forEach(function (indicator, indicatorIndex) {
                    const isActive = indicatorIndex === activeIndex;
                    indicator.classList.toggle('is-active', isActive);
                    indicator.setAttribute('aria-current', String(isActive));
                });

                if (status) {
                    status.textContent = (activeIndex + 1) + ' / ' + slides.length;
                }
            }

            function stopAutoplay() {
                if (autoplayTimer !== null) {
                    window.clearInterval(autoplayTimer);
                    autoplayTimer = null;
                }
            }

            function startAutoplay(forceStart) {
                stopAutoplay();
                const shouldPauseForInteraction = carousel.matches(':hover') || carousel.contains(document.activeElement);
                if (prefersReducedMotion || autoplayPaused || document.hidden || (!forceStart && shouldPauseForInteraction)) {
                    return;
                }

                autoplayTimer = window.setInterval(function () {
                    showSlide(activeIndex + 1);
                }, 7000);
            }

            function updateRotationButton() {
                if (!rotation) {
                    return;
                }

                const icon = rotation.querySelector('.glyphicon');
                const label = rotation.querySelector('.sr-only');
                const actionLabel = autoplayPaused ? 'Resume automatic rotation' : 'Pause automatic rotation';
                rotation.setAttribute('aria-label', actionLabel);
                if (label) {
                    label.textContent = actionLabel;
                }
                if (icon) {
                    icon.classList.toggle('glyphicon-play', autoplayPaused);
                    icon.classList.toggle('glyphicon-pause', !autoplayPaused);
                }
            }

            previous.addEventListener('click', function () {
                showSlide(activeIndex - 1);
            });

            next.addEventListener('click', function () {
                showSlide(activeIndex + 1);
            });

            indicators.forEach(function (indicator) {
                indicator.addEventListener('click', function () {
                    showSlide(Number(indicator.dataset.homeCarouselTo));
                });
            });

            if (rotation) {
                rotation.addEventListener('click', function () {
                    autoplayPaused = !autoplayPaused;
                    updateRotationButton();
                    if (autoplayPaused) {
                        stopAutoplay();
                    } else {
                        startAutoplay(true);
                    }
                });
                rotation.hidden = prefersReducedMotion;
            }

            carousel.addEventListener('keydown', function (event) {
                if (event.key === 'ArrowLeft') {
                    event.preventDefault();
                    showSlide(activeIndex - 1);
                } else if (event.key === 'ArrowRight') {
                    event.preventDefault();
                    showSlide(activeIndex + 1);
                }
            });

            carousel.addEventListener('mouseenter', stopAutoplay);
            carousel.addEventListener('mouseleave', function () {
                startAutoplay(false);
            });
            carousel.addEventListener('focusin', stopAutoplay);
            carousel.addEventListener('focusout', function (event) {
                if (!carousel.contains(event.relatedTarget)) {
                    startAutoplay(false);
                }
            });

            document.addEventListener('visibilitychange', function () {
                if (document.hidden) {
                    stopAutoplay();
                } else {
                    startAutoplay(false);
                }
            });

            showSlide(0);
            updateRotationButton();
            startAutoplay(false);
        });
    });
}());
