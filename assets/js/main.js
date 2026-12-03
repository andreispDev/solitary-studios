/*
 * Code used on every page:
 *   1. Mobile menu (hamburger button)
 *   2. Header background when the page is scrolled
 *   3. Video popup (any button with a data-video attribute)
 */

$(document).ready(function () {

    /* ---------- 1. Mobile menu ---------- */
    $('#menu-toggle').on('click', function () {
        var nav = $('#main-nav');
        nav.toggleClass('is-open');

        var isOpen = nav.hasClass('is-open');
        $(this).attr('aria-expanded', isOpen);
        $(this).find('i').toggleClass('fa-bars', !isOpen).toggleClass('fa-xmark', isOpen);
    });


    /* ---------- 2. Header background on scroll ---------- */
    function updateHeader() {
        if ($(window).scrollTop() > 40) {
            $('.site-header').addClass('is-scrolled');
        } else {
            $('.site-header').removeClass('is-scrolled');
        }
    }

    $(window).on('scroll', updateHeader);
    updateHeader();


    /* ---------- 3. Video popup ---------- */
    var videoModal = $('#video-modal');
    var modalVideo = videoModal.find('video');

    $('[data-video]').on('click', function () {
        modalVideo.attr('src', $(this).data('video'));
        videoModal.addClass('is-open');
        modalVideo.get(0).play();
    });

    function closeVideo() {
        modalVideo.get(0).pause();
        modalVideo.attr('src', '');
        videoModal.removeClass('is-open');
    }

    videoModal.find('.modal-close').on('click', closeVideo);

    // Click on the dark area around the video also closes it
    videoModal.on('click', function (event) {
        if (event.target === this) {
            closeVideo();
        }
    });

    // Close with the Escape key
    $(document).on('keydown', function (event) {
        if (event.key === 'Escape' && videoModal.hasClass('is-open')) {
            closeVideo();
        }
    });

});
