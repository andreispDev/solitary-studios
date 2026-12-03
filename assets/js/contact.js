/*
 * Contact form: check the fields, then send them with AJAX
 * to ajax/send-message.php without reloading the page.
 */

$(document).ready(function () {

    var form = $('#contact-form');
    var submitButton = $('#contact-submit');
    var formMessage = $('#form-message');

    // Show a green (success) or red (error) message above the button
    function showMessage(text, type) {
        formMessage
            .removeClass('is-success is-error')
            .addClass(type === 'success' ? 'is-success' : 'is-error')
            .text(text)
            .show();
    }

    form.on('submit', function (event) {
        event.preventDefault(); // stop the normal page reload

        var fullName = $('#full_name').val().trim();
        var email = $('#email').val().trim();
        var message = $('#message').val().trim();

        // Simple checks before sending
        if (fullName === '' || email === '' || message === '') {
            showMessage('Please fill in your name, email and message.', 'error');
            return;
        }

        var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailPattern.test(email)) {
            showMessage('Please enter a valid email address.', 'error');
            return;
        }

        submitButton.prop('disabled', true).text('Sending...');

        $.ajax({
            url: 'ajax/send-message.php',
            type: 'POST',
            data: form.serialize(),
            dataType: 'json',

            success: function (response) {
                if (response.success) {
                    showMessage(response.message, 'success');
                    form.get(0).reset();
                } else {
                    showMessage(response.message, 'error');
                }
            },

            error: function () {
                showMessage('Something went wrong. Please try again later.', 'error');
            },

            complete: function () {
                submitButton.prop('disabled', false).text('Send message');
            }
        });
    });

});
