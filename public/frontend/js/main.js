(function ($) {
    "use strict";

    // Close the mobile navigation after a menu link is selected.
    var navbarCollapse = document.getElementById('navbarCollapse');
    var navbarToggler = document.querySelector('.school-navbar-toggler');
    if (navbarCollapse && navbarToggler && window.bootstrap) {
        navbarCollapse.querySelectorAll('.nav-link:not(.dropdown-toggle), .dropdown-item').forEach(function (link) {
            link.addEventListener('click', function () {
                if (window.innerWidth < 992) {
                    if (typeof bootstrap.Collapse.getOrCreateInstance === 'function') {
                        bootstrap.Collapse.getOrCreateInstance(navbarCollapse).hide();
                    } else {
                        navbarCollapse.classList.remove('show');
                        navbarToggler.setAttribute('aria-expanded', 'false');
                    }
                }
            });
        });
    }

    // Spinner
    var spinner = function () {
        setTimeout(function () {
            if ($('#spinner').length > 0) {
                $('#spinner').removeClass('show');
            }
        }, 1);
    };
    spinner();
    
    
    // Initiate the wowjs
    new WOW().init();

    var schoolIntroVideo = document.getElementById('schoolIntroVideo');
    var schoolVideoIntro = document.getElementById('schoolVideoIntro');
    if (schoolIntroVideo && schoolVideoIntro) {
        var videoErrorMessage = schoolVideoIntro.querySelector('.school-video-error');

        schoolIntroVideo.addEventListener('playing', function () {
            schoolVideoIntro.classList.add('is-dismissed');
            videoErrorMessage.hidden = true;
        });

        schoolIntroVideo.addEventListener('ended', function () {
            schoolVideoIntro.classList.remove('is-dismissed');
        });

        schoolVideoIntro.querySelector('button').addEventListener('click', function () {
            var playRequest = schoolIntroVideo.play();

            if (playRequest && typeof playRequest.catch === 'function') {
                playRequest.catch(function (error) {
                    console.error('Video sekolah gagal diputar.', error);
                    videoErrorMessage.textContent = 'Video belum bisa diputar. Silakan coba kembali.';
                    videoErrorMessage.hidden = false;
                });
            }
        });

        schoolVideoIntro.hidden = false;
    }


    // Sticky Navbar
    var $schoolNavbar = $('.school-navbar');
    var updateSchoolNavbar = function () {
        $schoolNavbar.toggleClass('is-scrolled', $(window).scrollTop() > 40);
    };

    $(window).on('scroll', updateSchoolNavbar);
    updateSchoolNavbar();
    
    
    // Back to top button
    $(window).scroll(function () {
        if ($(this).scrollTop() > 300) {
            $('.back-to-top').fadeIn('slow');
        } else {
            $('.back-to-top').fadeOut('slow');
        }
    });
    $('.back-to-top').click(function () {
        $('html, body').animate({scrollTop: 0}, 1500, 'easeInOutExpo');
        return false;
    });


    // Facts counter
    $('[data-toggle="counter-up"]').counterUp({
        delay: 10,
        time: 2000
    });

    var schoolFactItems = document.querySelectorAll('.school-facts-item');
    if (schoolFactItems.length) {
        var reducedMotion = window.matchMedia
            && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        if (!('IntersectionObserver' in window) || reducedMotion) {
            schoolFactItems.forEach(function (item) {
                item.classList.add('is-visible');
            });
        } else {
            var schoolFacts = document.querySelector('.school-facts');
            schoolFacts.classList.add('is-observing');

            var schoolFactsObserver = new IntersectionObserver(function (entries, observer) {
                entries.forEach(function (entry) {
                    if (!entry.isIntersecting) {
                        return;
                    }

                    var item = entry.target;
                    var value = item.querySelector('.school-facts-value');
                    var target = Number(value.getAttribute('data-count'));

                    item.classList.add('is-visible');
                    observer.unobserve(item);

                    if (!Number.isFinite(target)) {
                        return;
                    }

                    var startTime = null;
                    var duration = 1800;
                    var updateCounter = function (timestamp) {
                        if (startTime === null) {
                            startTime = timestamp;
                        }

                        var progress = Math.min((timestamp - startTime) / duration, 1);
                        var easedProgress = 1 - Math.pow(1 - progress, 3);
                        value.textContent = String(Math.floor(target * easedProgress));

                        if (progress < 1) {
                            window.requestAnimationFrame(updateCounter);
                        } else {
                            value.textContent = String(target);
                        }
                    };

                    value.textContent = '0';
                    window.requestAnimationFrame(updateCounter);
                });
            }, { threshold: 0.2 });

            schoolFactItems.forEach(function (item) {
                schoolFactsObserver.observe(item);
            });
        }
    }


    // Project carousel
    var projectCarouselOptions = {
        autoplay: true,
        smartSpeed: 1000,
        loop: true,
        center: true,
        dots: false,
        nav: true,
        navText: [
            '<i class="bi bi-chevron-left"></i>',
            '<i class="bi bi-chevron-right"></i>'
        ],
        responsive: {
            0: {
                items: 1
            },
            576: {
                items: 2
            },
            768: {
                items: 2
            },
            992: {
                items: 3
            },
            1200: {
                items: 3
            }
        }
    };

    $('.project-carousel:not(.program-carousel)').owlCarousel(projectCarouselOptions);

    var prefersReducedMotion = window.matchMedia
        && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var programCarouselOptions = $.extend({}, projectCarouselOptions, {
        autoplay: !prefersReducedMotion,
        autoplayTimeout: 5500,
        autoplayHoverPause: true,
        smartSpeed: prefersReducedMotion ? 0 : 750,
        navSpeed: prefersReducedMotion ? 0 : 650,
        dots: true
    });

    $('.program-carousel').owlCarousel(programCarouselOptions);


    // Testimonials carousel
    $(".testimonial-carousel").owlCarousel({
        autoplay: true,
        smartSpeed: 1000,
        center: true,
        dots: false,
        loop: true,
        nav : true,
        navText : [
            '<i class="bi bi-arrow-left"></i>',
            '<i class="bi bi-arrow-right"></i>'
        ],
        responsive: {
            0:{
                items:1
            },
            768:{
                items:2
            }
        }
    });

    
})(jQuery);

