<?php
$pageTitle = 'Contact Us';
$pageDescription = 'Get in touch with RJ Tide Construction Company, Inc., Lawton, Iowa.';
require $_SERVER['DOCUMENT_ROOT'] . '/includes/header.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/turnstile.php';

$submitted = isset($_GET['sent']);
$submitError = isset($_GET['error']);
$errorMessages = [
    'validation' => 'Please fill in your name, a message, and a valid email address or phone number.',
    'captcha'    => 'We couldn\'t confirm you\'re a person. Please complete the "Verify you are human" check and try again.',
    'send'       => 'We saved your message but couldn\'t deliver it to our team. There\'s no need to send it again, but please call us at ' . SITE_PHONE . ' so we don\'t miss it.',
    'unsaved'    => 'We couldn\'t send your message. Please call us at ' . SITE_PHONE . ', or try again in a few minutes.',
];
// The service pages link here with e.g. ?interest=Concrete to tick that box. It's
// only ever compared with the real list below, so anything else does nothing.
$preselected = posted_text($_GET, 'interest');
?>

<?php page_hero('Contact Us'); ?>

<section>
    <div class="container">
        <div class="contact-details">
            <div>
                <h2>Address</h2>
                <p><a href="<?= SITE_MAPS_URL ?>" target="_blank" rel="noopener noreferrer"><?= htmlspecialchars(SITE_ADDRESS) ?></a></p>
            </div>
            <div>
                <h2>Phone</h2>
                <p><a href="tel:<?= SITE_PHONE_TEL ?>"><?= SITE_PHONE ?></a></p>
            </div>
            <div>
                <h2>Email</h2>
                <p><a href="mailto:<?= SITE_EMAIL ?>"><?= SITE_EMAIL ?></a></p>
            </div>
        </div>

        <?php if ($submitted): ?>
            <div class="form-note form-note--success" role="status">Thanks, your message has been sent. We'll be in touch soon.</div>
        <?php elseif ($submitError): ?>
            <div class="form-note form-note--error" role="alert"><?= htmlspecialchars($errorMessages[posted_text($_GET, 'error')] ?? 'Something went wrong. Please try again or call us at ' . SITE_PHONE . '.') ?></div>
        <?php endif; ?>

        <div class="contact-layout">
            <form id="contact-form" action="<?= BASE_URL ?>/contact-handler.php" method="post" data-keep-answers="contact">
                <p class="form-field-hint"><span class="required-mark">*</span> Required</p>
                <div class="form-field">
                    <label for="name">Name <span class="required-mark" aria-hidden="true">*</span></label>
                    <input type="text" id="name" name="name" autocomplete="name" required>
                </div>
                <p class="form-field-hint">Please provide an email address or phone number so we can reach you.</p>
                <div class="form-field">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" autocomplete="email" <?= EMAIL_INPUT_CHECK ?>>
                </div>
                <div class="form-field">
                    <label for="phone">Phone</label>
                    <input type="tel" id="phone" name="phone" autocomplete="tel">
                </div>
                <div class="form-field">
                    <label>I'm interested in</label>
                    <div class="checkbox-group">
                        <?php foreach ($GLOBALS['CONTACT_INTERESTS'] as $interest): ?>
                        <label class="checkbox-option">
                            <input type="checkbox" name="interest[]" value="<?= htmlspecialchars($interest) ?>"<?= $interest === $preselected ? ' checked' : '' ?>>
                            <?= htmlspecialchars($interest) ?>
                        </label>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="form-field">
                    <label for="message">Message <span class="required-mark" aria-hidden="true">*</span></label>
                    <textarea id="message" name="message" required></textarea>
                </div>
                <!-- honeypot field: real users never fill this in -->
                <div class="honeypot" aria-hidden="true">
                    <label for="website">Leave blank</label>
                    <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
                </div>
                <?php turnstile_widget(); ?>
                <button type="submit" class="btn" data-sending>Send Message</button>
            </form>

            <div class="map-embed">
                <iframe src="https://maps.google.com/maps?q=<?= urlencode(SITE_ADDRESS) ?>&output=embed"
                        loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                        title="Map showing <?= htmlspecialchars(SITE_NAME) ?>'s location">
                </iframe>
            </div>
        </div>
    </div>
</section>

<?php require $_SERVER['DOCUMENT_ROOT'] . '/includes/footer.php'; ?>
