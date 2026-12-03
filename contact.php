<?php
/*
 * Contact page
 * The form is sent with AJAX (assets/js/contact.js) to ajax/send-message.php
 */

require_once 'includes/functions.php';

$page_title = 'Contact | Solitary Studios';
$active_page = 'contact';
$page_scripts = ['assets/js/contact.js'];

include 'includes/header.php';
?>

<section class="page-banner">
    <div class="container">
        <p class="eyebrow">Get in touch</p>
        <h1 class="page-title">Contact us</h1>
        <p class="page-text">Have a project, a question or feedback about one of our games? Send us a message.</p>
    </div>
</section>

<section class="section">
    <div class="container contact-layout">

        <!-- ===== Contact form ===== -->
        <form class="card contact-form" id="contact-form" novalidate>
            <h2 class="card-title">Send a message</h2>

            <div class="form-row">
                <div class="form-group">
                    <label for="full_name">Full name</label>
                    <input type="text" id="full_name" name="full_name" placeholder="Juan Dela Cruz" required>
                </div>
                <div class="form-group">
                    <label for="email">Email address</label>
                    <input type="email" id="email" name="email" placeholder="you@example.com" required>
                </div>
            </div>

            <div class="form-group">
                <label for="mobile">Mobile number <span class="optional">(optional)</span></label>
                <input type="text" id="mobile" name="mobile" placeholder="09XX XXX XXXX">
            </div>

            <div class="form-group">
                <label for="message">Project details</label>
                <textarea id="message" name="message" rows="6" placeholder="Tell us about your project..." required></textarea>
            </div>

            <!-- Hidden field to catch spam bots. Real people leave it empty. -->
            <input type="text" name="website" class="hidden-field" tabindex="-1" autocomplete="off">

            <div class="form-message" id="form-message"></div>

            <button type="submit" class="button button--primary" id="contact-submit">Send message</button>
        </form>

        <!-- ===== Contact details ===== -->
        <aside class="contact-details">
            <div class="card">
                <h3 class="card-title">Business email</h3>
                <p class="detail-line"><span>Company</span> Solitary Games</p>
                <p class="detail-line"><span>CEO</span> Keneth Agar</p>
                <p class="detail-line"><span>Email</span> <a href="mailto:kenethagar@gmail.com">kenethagar@gmail.com</a></p>
            </div>

            <div class="card">
                <h3 class="card-title">Publisher</h3>
                <p class="detail-line"><span>Company</span> Lamina Studios</p>
                <p class="detail-line"><span>CEO</span> April Gianan</p>
                <p class="detail-line"><span>Email</span> <a href="mailto:laminastudios@gmail.com">laminastudios@gmail.com</a></p>
            </div>

            <div class="card card--highlight">
                <h3 class="card-title">Support us</h3>
                <p>Enjoying our games? You can help us keep making them with a donation.</p>
                <a href="https://www.paypal.com/paypalme/kenethagar" class="button button--ghost" target="_blank" rel="noopener">
                    <i class="fa-brands fa-paypal"></i> Donate with PayPal
                </a>
            </div>
        </aside>

    </div>
</section>

<?php include 'includes/partners.php'; ?>

<?php include 'includes/footer.php'; ?>
