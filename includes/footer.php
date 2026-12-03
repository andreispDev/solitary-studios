<?php
/*
 * Bottom of every public page: footer, scripts and closing tags.
 * A page can set $page_scripts = ['assets/js/gallery.js'] to load extra JavaScript.
 */

if (!isset($page_scripts)) {
    $page_scripts = [];
}
?>
</main>

<footer class="site-footer">
    <div class="container footer-grid">

        <div class="footer-column">
            <img src="assets/images/brand/logo.png" alt="Solitary Studios" class="footer-logo">
            <p class="footer-text">Independent Filipino game developers.</p>
        </div>

        <div class="footer-column">
            <h3 class="footer-heading">Play our games</h3>
            <div class="footer-icons">
                <a href="https://solitarystudios.itch.io/" target="_blank" rel="noopener" aria-label="itch.io"><i class="fa-brands fa-itch-io"></i></a>
            </div>
        </div>

        <div class="footer-column">
            <h3 class="footer-heading">Follow us</h3>
            <div class="footer-icons">
                <a href="https://www.facebook.com/SolitaryStudios/" target="_blank" rel="noopener" aria-label="Facebook"><i class="fa-brands fa-facebook"></i></a>
                <a href="https://twitter.com/SolitaryGames" target="_blank" rel="noopener" aria-label="Twitter"><i class="fa-brands fa-x-twitter"></i></a>
                <a href="https://www.youtube.com/channel/UCYczq_ihn9EZJlITCaYcFnQ" target="_blank" rel="noopener" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a>
                <a href="https://www.tiktok.com/@kenethdev" target="_blank" rel="noopener" aria-label="TikTok"><i class="fa-brands fa-tiktok"></i></a>
            </div>
        </div>

        <div class="footer-column">
            <h3 class="footer-heading">Location</h3>
            <p class="footer-text"><i class="fa-solid fa-location-dot"></i> Laguna, Philippines</p>
        </div>

    </div>

    <div class="container footer-bottom">
        <p>&copy; <?= date('Y') ?> Solitary Studios &middot; Philippines</p>
    </div>
</footer>

<!-- jQuery, then our own scripts -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="assets/js/main.js"></script>
<?php foreach ($page_scripts as $script): ?>
    <script src="<?= e($script) ?>"></script>
<?php endforeach; ?>

</body>
</html>
