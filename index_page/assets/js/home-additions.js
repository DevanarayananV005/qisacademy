/*
 * home-additions.js
 * Handles ONLY the new sections added to the home page.
 * Existing app.js is untouched — this file only extends it.
 */

$(document).ready(function () {

    /* ============================================================
       AOS init (if not already done in app.js)
       ============================================================ */
    if (typeof AOS !== 'undefined') {
        AOS.init({ duration: 700, once: true, offset: 80 });
    }

    /* ============================================================
       TESTIMONIAL SLIDER (original owl config preserved)
       ============================================================ */
    if ($('.testimonialSlider').length) {
        $('.testimonialSlider').owlCarousel({
            loop: true,
            rewind: false,
            autoplay: true,
            smartSpeed: 500,
            autoplayTimeout: 3500,
            autoplayHoverPause: true,
            responsiveClass: true,
            nav: false,
            dots: true,
            items: 1,
            margin: 50,
            dotsEach: 3,
            stagePadding: 20,
            responsive: {
                468:  { items: 1.2, margin: 70 },
                568:  { items: 2,   margin: 80 },
                992:  { items: 2.5, margin: 80 },
                1200: { items: 3,   margin: 113 }
            }
        });
    }

    /* ============================================================
       BLOG SLIDER (new)
       ============================================================ */
    if ($('.blogSlider').length) {
        $('.blogSlider').owlCarousel({
            loop: true,
            rewind: false,
            autoplay: true,
            smartSpeed: 600,
            autoplayTimeout: 4500,
            autoplayHoverPause: true,
            responsiveClass: true,
            nav: false,
            dots: true,
            margin: 20,
            responsive: {
                0:    { items: 1 },
                576:  { items: 1.2 },
                768:  { items: 2 },
                992:  { items: 2.5 },
                1200: { items: 3 }
            }
        });
    }

    /* ============================================================
       ANIMATED COUNTERS — existing logic from app.js preserved;
       this re-runs it for the #best section counters.
       ============================================================ */
    function animateCounter($el) {
        if ($el.data('animated')) return;
        $el.data('animated', true);
        var target = parseInt($el.attr('data-count'), 10);
        $({ val: 0 }).animate({ val: target }, {
            duration: 2000,
            easing: 'swing',
            step: function () { $el.text(Math.floor(this.val).toLocaleString()); },
            complete: function () { $el.text(target.toLocaleString()); }
        });
    }

    // Year box counter (same as original)
    function animateYear($el) {
        if ($el.data('animated')) return;
        $el.data('animated', true);
        var target = parseInt($el.attr('data-count'), 10);
        $({ val: 0 }).animate({ val: target }, {
            duration: 2000,
            easing: 'linear',
            step: function () { $el.text(Math.floor(this.val)); },
            complete: function () { $el.text(this.val); }
        });
    }

    if ('IntersectionObserver' in window) {
        var obs = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (!entry.isIntersecting) return;
                $(entry.target).find('[data-count]').each(function () {
                    animateCounter($(this));
                });
                $(entry.target).find('.year[data-count]').each(function () {
                    animateYear($(this));
                });
            });
        }, { threshold: 0.35 });

        var bestSec = document.querySelector('#best');
        if (bestSec) obs.observe(bestSec);
    }

    /* ============================================================
       CENTRE MAP TAB SWITCHING
       ============================================================ */
    $(document).on('click', '.centreTab', function () {
        $('.centreTab').removeClass('active');
        $(this).addClass('active');

        var query = $(this).data('query') || 'QIS+Academy+Kerala';
        var zoom  = $(this).data('zoom')  || 14;
        var src   = 'https://maps.google.com/maps?q=' + query +
                    '&t=&z=' + zoom + '&ie=UTF8&iwloc=&output=embed';

        $('#centreMap').attr('src', src);
    });

    /* ============================================================
       SCROLL-BASED COUNTER FALLBACK (for browsers without IO)
       ============================================================ */
    if (!('IntersectionObserver' in window)) {
        $(window).on('scroll.addCounters', function () {
            if (!$('#best').length) return;
            var top = $('#best .countSec').offset().top;
            if ($(window).scrollTop() + $(window).height() > top + 100) {
                $('#best [data-count]').each(function () { animateCounter($(this)); });
                $('#best .year[data-count]').each(function () { animateYear($(this)); });
                $(window).off('scroll.addCounters');
            }
        });
    }

});

/* ============================================================
   NEW: Testimonials Stories/Videos switch + Instagram Reels slider
   ============================================================ */
$(function () {
    var $vids = $('.videoTestiSlider');
    var vidsInit = false;
    function initVideoSlider(){
        if (vidsInit) return;
        vidsInit = true;
        $vids.owlCarousel({
            loop: true,
            autoplay: true,
            autoplayTimeout: 5000,
            autoplayHoverPause: true,
            smartSpeed: 600,
            nav: false,
            dots: true,
            margin: 16,
            responsive: {
                0:    { items: 1,   stagePadding: 30 },
                576:  { items: 1.5, stagePadding: 20 },
                768:  { items: 2,   stagePadding: 30 },
                992:  { items: 3,   stagePadding: 30 },
                1200: { items: 4,   stagePadding: 40 }
            }
        });
    }

    $(document).on('click', '.tsBtn', function(){
        var tab = $(this).data('tab');
        $('.tsBtn').removeClass('active');
        $(this).addClass('active');
        if (tab === 'videos') {
            $('.testimonialSlider').closest('#testimonial').find('.testimonialSlider').hide();
            $('.videoTestiWrap').removeAttr('hidden').show();
            initVideoSlider();
            setTimeout(function(){ $(window).trigger('resize'); }, 30);
        } else {
            $('.videoTestiWrap').attr('hidden', true).hide();
            $('.testimonialSlider').show();
        }
    });

    /* ============================================================
       NEW: Certificate slider
       ============================================================ */
    if ($('.certSlider').length) {
        $('.certSlider').owlCarousel({
            loop: true, autoplay: true, autoplayTimeout: 3500,
            autoplayHoverPause: true, smartSpeed: 600,
            nav: true, dots: true, margin: 20,
            navText: ['<i class="fa fa-angle-left"></i>', '<i class="fa fa-angle-right"></i>'],
            responsive: {
                0:   { items: 1.1, stagePadding: 10 },
                576: { items: 1.6, stagePadding: 20 },
                768: { items: 2.2, stagePadding: 30 },
                992: { items: 3,   stagePadding: 40 },
                1200:{ items: 3.4, stagePadding: 60 }
            }
        });
    }

    /* ============================================================
       NEW: Smooth-scroll + highlight for "New in curriculum" link
       ============================================================ */
    $(document).on('click', '.newCourseLink', function(e){
        var $target = $('#aiEngineeringCard');
        if (!$target.length) return;
        e.preventDefault();
        $('html, body').animate({ scrollTop: $target.offset().top - 90 }, 700);
        var $card = $target.find('.courseCard');
        $card.addClass('highlight');
        setTimeout(function(){ $card.removeClass('highlight'); }, 2200);
    });

    /* ============================================================
       TOOLS FOR TRAINING — tab switching
       ============================================================ */
    $(document).on('click', '.ttTab', function () {
        var idx = $(this).data('track');
        // update tabs
        $('.ttTab').removeClass('active');
        $(this).addClass('active');
        // swap panels with a quick fade
        var $next = $('.ttPanelTrack[data-panel="' + idx + '"]');
        $('.ttPanelTrack.active').fadeOut(150, function () {
            $(this).removeClass('active');
            $next.addClass('active').hide().fadeIn(200);
        });
    });
});
