<?php
/*
 * "Our partners" logo strip. Included on several pages.
 */

$partners = [
    ['name' => 'itch.io',        'logo' => 'assets/images/partners/itch.png'],
    ['name' => 'Steam',          'logo' => 'assets/images/partners/steam.png'],
    ['name' => 'Lamina Studios', 'logo' => 'assets/images/partners/lamina.png'],
    ['name' => 'STOVE',          'logo' => 'assets/images/partners/stove.png'],
    ['name' => 'Unity',          'logo' => 'assets/images/partners/unity.png'],
];
?>
<section class="section partners">
    <div class="container">
        <h2 class="section-title section-title--center">Our partners</h2>

        <div class="partner-list">
            <?php foreach ($partners as $partner): ?>
                <img src="<?= e($partner['logo']) ?>" alt="<?= e($partner['name']) ?>" class="partner-logo">
            <?php endforeach; ?>
        </div>
    </div>
</section>
