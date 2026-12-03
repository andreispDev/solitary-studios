/*
 * Screenshot gallery on the game page.
 * Click a screenshot to open it big. Use the arrows (or keyboard) to move.
 */

$(document).ready(function () {

    var lightbox = $('#lightbox');
    var lightboxImage = lightbox.find('.lightbox-image');
    var counter = lightbox.find('.lightbox-counter');
    var screenshots = $('.screenshot img');
    var currentIndex = 0;

    // Show the screenshot at position "index"
    function showScreenshot(index) {
        // Loop around at the start and the end
        if (index < 0) {
            index = screenshots.length - 1;
        }
        if (index >= screenshots.length) {
            index = 0;
        }

        currentIndex = index;
        lightboxImage.attr('src', screenshots.eq(index).attr('src'));
        counter.text((index + 1) + ' / ' + screenshots.length);
    }

    function openLightbox(index) {
        showScreenshot(index);
        lightbox.addClass('is-open');
    }

    function closeLightbox() {
        lightbox.removeClass('is-open');
    }

    $('.screenshot').on('click', function () {
        openLightbox($(this).data('index'));
    });

    lightbox.find('.lightbox-prev').on('click', function () {
        showScreenshot(currentIndex - 1);
    });

    lightbox.find('.lightbox-next').on('click', function () {
        showScreenshot(currentIndex + 1);
    });

    lightbox.find('.modal-close').on('click', closeLightbox);

    // Click on the dark background closes the popup
    lightbox.on('click', function (event) {
        if (event.target === this) {
            closeLightbox();
        }
    });

    // Keyboard: Escape, left arrow, right arrow
    $(document).on('keydown', function (event) {
        if (!lightbox.hasClass('is-open')) {
            return;
        }

        if (event.key === 'Escape') {
            closeLightbox();
        } else if (event.key === 'ArrowLeft') {
            showScreenshot(currentIndex - 1);
        } else if (event.key === 'ArrowRight') {
            showScreenshot(currentIndex + 1);
        }
    });

});
