/*
 * Admin panel JavaScript (uses jQuery)
 *   1. Sidebar toggle on small screens
 *   2. Game form: auto url name + image preview
 *   3. Delete a game (AJAX)
 *   4. Delete a screenshot (AJAX)
 *   5. Messages: open, mark read/unread, delete (AJAX)
 *
 * CSRF_TOKEN is set in includes/admin-footer.php
 */

$(document).ready(function () {

    /* ---------- Helper: send a POST request to one of the files in admin/ajax ---------- */
    function sendRequest(file, data, onSuccess) {
        data.csrf_token = CSRF_TOKEN;

        $.ajax({
            url: 'ajax/' + file,
            type: 'POST',
            data: data,
            dataType: 'json',
            success: function (response) {
                if (response.success) {
                    onSuccess(response);
                } else {
                    alert(response.message);
                }
            },
            error: function () {
                alert('Something went wrong. Please try again.');
            }
        });
    }

    // Update the red number next to "Messages" in the sidebar
    function updateUnreadBadge(count) {
        var badge = $('#unread-badge');

        if (count > 0) {
            if (badge.length === 0) {
                badge = $('<span class="badge badge--accent" id="unread-badge"></span>');
                $('.sidebar-nav a[href="messages.php"]').append(badge);
            }
            badge.text(count);
        } else {
            badge.remove();
        }
    }


    /* ---------- 1. Sidebar toggle ---------- */
    $('#sidebar-toggle').on('click', function () {
        $('#sidebar').toggleClass('is-open');
    });


    /* ---------- 2. Game form ---------- */

    // Fill in the url name from the title, until the admin types their own
    $('#title').on('input', function () {
        var slugInput = $('#slug');
        if (slugInput.data('edited') == 1) {
            return;
        }

        var slug = $(this).val()
            .toLowerCase()
            .replace(/[^a-z0-9]+/g, '-')
            .replace(/^-+|-+$/g, '');

        slugInput.val(slug);
    });

    $('#slug').on('input', function () {
        $(this).data('edited', 1);
    });

    // Show a preview of a chosen image before uploading
    $('input[type="file"][data-preview]').on('change', function () {
        var file = this.files[0];
        var preview = $($(this).data('preview'));

        if (!file) {
            return;
        }

        var reader = new FileReader();
        reader.onload = function (event) {
            preview.attr('src', event.target.result).removeClass('is-hidden');
        };
        reader.readAsDataURL(file);
    });


    /* ---------- 3. Delete a game ---------- */
    $('.js-delete-game').on('click', function () {
        var button = $(this);
        var title = button.data('title');

        if (!confirm('Delete "' + title + '"? This also deletes its screenshots and cannot be undone.')) {
            return;
        }

        sendRequest('delete-game.php', { id: button.data('id') }, function () {
            $('#game-row-' + button.data('id')).fadeOut(300, function () {
                $(this).remove();
            });
        });
    });


    /* ---------- 4. Delete a screenshot ---------- */
    $('.js-delete-screenshot').on('click', function () {
        var id = $(this).data('id');

        if (!confirm('Delete this screenshot?')) {
            return;
        }

        sendRequest('delete-screenshot.php', { id: id }, function () {
            $('#screenshot-' + id).fadeOut(300, function () {
                $(this).remove();
            });
        });
    });


    /* ---------- 5. Messages ---------- */

    // Open / close a message. Opening an unread message marks it as read.
    $('.js-open-message').on('click', function () {
        var message = $(this).closest('.message');
        message.toggleClass('is-open');
        message.find('.message-body').slideToggle(200);

        if (message.hasClass('is-open') && message.hasClass('is-unread')) {
            setRead(message, true);
        }
    });

    function setRead(message, isRead) {
        sendRequest('set-message-read.php', { id: message.data('id'), is_read: isRead ? 1 : 0 }, function (response) {
            message.toggleClass('is-unread', !isRead);
            message.find('.js-toggle-read').text(isRead ? 'Mark as unread' : 'Mark as read');
            updateUnreadBadge(response.unread);
        });
    }

    $('.js-toggle-read').on('click', function () {
        var message = $(this).closest('.message');
        setRead(message, message.hasClass('is-unread'));
    });

    $('.js-delete-message').on('click', function () {
        var message = $(this).closest('.message');

        if (!confirm('Delete this message? This cannot be undone.')) {
            return;
        }

        sendRequest('delete-message.php', { id: message.data('id') }, function (response) {
            message.slideUp(200, function () {
                $(this).remove();
            });
            updateUnreadBadge(response.unread);
        });
    });

});
