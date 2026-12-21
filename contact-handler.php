<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/config.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/mailer.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/turnstile.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(BASE_URL . '/contact.php');
}

// Honeypot, bots fill every field, humans never see this one.
if (!empty($_POST['website'])) {
    redirect(BASE_URL . '/contact.php?sent=1');
}

// Cloudflare Turnstile: no email goes out unless the human check passed.
if (!turnstile_passed()) {
    redirect(BASE_URL . '/contact.php?error=captcha');
}

$name   = posted_text($_POST, 'name');
$email   = posted_text($_POST, 'email');
$phone   = posted_text($_POST, 'phone');
$message = posted_text($_POST, 'message');

// "I'm interested in" is a checkbox group now (0 or more). Only keep values
// that match the known list, whatever's actually POSTed is user-controlled,
// so this can't be used to inject arbitrary text into the notification email.
$interests = array_values(array_intersect((array) ($_POST['interest'] ?? []), $GLOBALS['CONTACT_INTERESTS']));
$interest  = $interests ? implode(', ', $interests) : 'Not specified';

// Need at least one way to reach them: email or phone. Email is optional,
// but if given it must be valid.
if ($name === '' || $message === ''
    || ($email === '' && $phone === '')
    || ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL))) {
    redirect(BASE_URL . '/contact.php?error=validation');
}

$subject = 'New contact form submission from ' . header_safe($name);
$body    = "Name: $name\n"
         . "Email: $email\n"
         . "Phone: $phone\n"
         . "Interested in: $interest\n\n"
         . "Message:\n$message\n";

// Route by checked interest, Agricultural and Concrete go straight to
// their department; anything else (Ag/Industrial Maintenance, Other, or no
// box checked) falls back to the default inbox. If someone checks more than
// one routed interest, every matching department gets a copy rather than
// picking just one and risking a lead going to the wrong person.
$routeTo = [
    'Agricultural' => CONTACT_EMAIL_AGRICULTURAL,
    'Concrete'     => CONTACT_EMAIL_CONCRETE,
];
$recipients = array_values(array_unique(array_intersect_key($routeTo, array_flip($interests))));
if (!$recipients) {
    $recipients = [CONTACT_EMAIL_DEFAULT];
}

// It counts as sent if at least one department got it, so a visitor never sends
// it again and gives the others a duplicate. Whoever missed out is named in the
// copy saved in uploads/unsent/.
$failed = array_filter($recipients, fn($to) => !send_email($to, $subject, $body, $email ?: null, $name));
$saved  = !$failed || save_unsent($failed, $subject, $body);

if (count($failed) < count($recipients)) {
    redirect(BASE_URL . '/contact.php?sent=1');
}
redirect(BASE_URL . '/contact.php?error=' . ($saved ? 'send' : 'unsaved'));
