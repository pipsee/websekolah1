(function () {
    'use strict';

    const section = document.querySelector('#organizations');
    const reduceMotion = window.matchMedia
        && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (!section || reduceMotion || !('IntersectionObserver' in window)) {
        return;
    }

    const revealElements = section.querySelectorAll('.organization-reveal');

    if (revealElements.length === 0) {
        return;
    }

    section.classList.add('organization-reveal-ready');

    const revealObserver = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            entry.target.classList.toggle('is-visible', entry.isIntersecting);
        });
    }, {
        threshold: 0.12,
        rootMargin: '0px 0px -8% 0px'
    });

    revealElements.forEach(function (element) {
        revealObserver.observe(element);
    });
})();
