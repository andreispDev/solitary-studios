<?php
/*
 * Shop page (not open yet)
 */

require_once 'includes/functions.php';

$page_title = 'Shop | Solitary Studios';
$active_page = 'shop';

include 'includes/header.php';
?>

<section class="page-banner page-banner--tall">
    <div class="container">
        <p class="eyebrow">Shop</p>
        <h1 class="page-title">Coming soon</h1>
        <p class="page-text">
            Our online shop is not open yet. We will announce it on our social media
            as soon as it opens. Thank you for your patience!
        </p>
        <div class="button-row button-row--center">
            <a href="https://www.facebook.com/SolitaryStudios/" class="button button--primary" target="_blank" rel="noopener">
                <i class="fa-brands fa-facebook"></i> Follow us on Facebook
            </a>
            <a href="games.php" class="button button--ghost">Browse games</a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
