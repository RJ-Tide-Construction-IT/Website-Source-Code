</main>

<footer class="site-footer">
    <div class="container site-footer__inner">
        <div class="site-footer__col">
            <h3><?= htmlspecialchars(SITE_NAME) ?></h3>
            <p><a href="<?= SITE_MAPS_URL ?>" target="_blank" rel="noopener noreferrer"><?= htmlspecialchars(SITE_ADDRESS) ?></a></p>
            <p><a href="mailto:<?= SITE_EMAIL ?>"><?= SITE_EMAIL ?></a></p>
        </div>

        <div class="site-footer__col">
            <h4>Services</h4>
            <ul>
                <li><a href="<?= BASE_URL ?>/services/concrete-services.php">Full-Service Concrete</a></li>
                <li><a href="<?= BASE_URL ?>/services/agricultural-services.php">Agricultural Services</a></li>
                <li><a href="<?= BASE_URL ?>/services/ag-industrial-maintenance.php">Industrial &amp; Millwright Maintenance</a></li>
            </ul>
        </div>

        <div class="site-footer__col">
            <h4>Company</h4>
            <ul>
                <li><a href="<?= BASE_URL ?>/about.php">About</a></li>
                <li><a href="<?= BASE_URL ?>/projects.php">Projects</a></li>
                <li><a href="<?= BASE_URL ?>/careers.php">Careers</a></li>
                <li><a href="<?= BASE_URL ?>/contact.php">Contact Us</a></li>
                <li><a href="<?= BASE_URL ?>/safety-data-sheets.php">Safety Data Sheets</a></li>
            </ul>
        </div>
    </div>

    <div class="site-footer__bottom container">
        <?php // No full stop after the name: SITE_NAME already ends with one ("Inc."). ?>
        <p>&copy; <?= date('Y') ?> <?= htmlspecialchars(SITE_NAME) ?> All rights reserved. &middot; <a href="<?= BASE_URL ?>/privacy.php">Privacy Policy</a></p>
    </div>
</footer>

<div class="lightbox-overlay" id="lightboxOverlay" role="dialog" aria-modal="true" aria-label="Photo viewer">
    <button type="button" class="lightbox-overlay__close" id="lightboxClose" aria-label="Close">&times;</button>
    <button type="button" class="lightbox-overlay__arrow lightbox-overlay__arrow--prev" id="lightboxPrev" aria-label="Previous photo">&lsaquo;</button>
    <img id="lightboxImage" src="" alt="">
    <button type="button" class="lightbox-overlay__arrow lightbox-overlay__arrow--next" id="lightboxNext" aria-label="Next photo">&rsaquo;</button>
</div>

<div class="cookie-banner" id="cookieBanner" hidden>
    <p>We use cookies to understand how visitors use this site, so we can improve it. See our <a href="<?= BASE_URL ?>/privacy.php">Privacy Policy</a>.</p>
    <button type="button" class="btn btn--sm" id="cookieBannerDismiss">Got it</button>
</div>

<script src="<?= asset_url('/assets/js/main.js') ?>"></script>
</body>
</html>
