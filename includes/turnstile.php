<?php
// Spam protection for the public forms (Contact and Job Application), two layers:
//   - a hidden "honeypot" box that people never see but bots fill in
//   - Cloudflare Turnstile, the "Verify you are human" check. Keys come from
//     includes/secrets.php (TURNSTILE_SITE_KEY / TURNSTILE_SECRET_KEY); until
//     both are filled in, this check is switched off and forms work without it.
//
// On a form page, call spam_check_fields() inside the <form>, just above the
// submit button. In its handler, call reject_spam() before saving or emailing anything.
if (is_file(__DIR__ . '/secrets.php')) {
    require_once __DIR__ . '/secrets.php';
}
require_once __DIR__ . '/http.php';

function turnstile_enabled(): bool {
    return setting('TURNSTILE_SITE_KEY') !== '' && setting('TURNSTILE_SECRET_KEY') !== '';
}

// The honeypot box plus the human check, printed inside the form.
function spam_check_fields(): void { ?>
<div class="honeypot" aria-hidden="true">
    <label for="website">Leave blank</label>
    <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
</div>
<?php
    turnstile_widget();
}

// The checkbox widget plus Cloudflare's script. Prints nothing when switched off.
// assets/js/main.js stops the form submitting until the check is done.
function turnstile_widget(): void {
    if (!turnstile_enabled()) {
        return;
    }
    // Matches the visitor's light/dark choice; with none, Cloudflare follows the device like the site does.
    echo '<div class="form-field">'
       . '<div class="cf-turnstile" data-sitekey="' . htmlspecialchars(TURNSTILE_SITE_KEY) . '"'
       . (site_theme() ? ' data-theme="' . site_theme() . '"' : '') . '></div>'
       . "</div>\n"
       . '<script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>' . "\n";
}

// The form handler's side: sends the visitor back to $formUrl (the form's page,
// e.g. BASE_URL . '/contact.php') unless both checks pass. A bot that filled in
// the honeypot is told "sent", so it doesn't try again, and nothing is saved or
// emailed. A failed human check goes back with ?error=captcha.
function reject_spam(string $formUrl): void {
    if (!empty($_POST['website'])) {
        redirect($formUrl . '?sent=1');
    }
    if (!turnstile_passed()) {
        redirect($formUrl . '?error=captcha');
    }
}

// Asks Cloudflare, server-to-server, whether this submission passed. Always
// true when switched off. If Cloudflare can't be reached the submission is
// rejected, so a bot can't get through just by the check failing.
function turnstile_passed(): bool {
    if (!turnstile_enabled()) {
        return true;
    }
    $token = posted_text($_POST, 'cf-turnstile-response');
    if ($token === '') {
        return false;
    }
    $result = http_post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
        'secret'   => TURNSTILE_SECRET_KEY,
        'response' => $token,
        'remoteip' => $_SERVER['REMOTE_ADDR'] ?? '',
    ]);
    if ($result['error']) {
        error_log('turnstile_passed: could not reach Cloudflare, ' . $result['error']);
        return false;
    }
    return !empty(json_decode($result['body'], true)['success']);
}
