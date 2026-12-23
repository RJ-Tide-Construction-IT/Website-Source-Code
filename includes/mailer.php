<?php
// Sends transactional email via the Brevo HTTP API instead of PHP's mail(), which
// can't be tested locally, depends on the host having sendmail configured, and
// tends to land in spam with no SPF/DKIM alignment.
// Keys come from includes/secrets.php. If that file is missing, every key counts
// as blank (setting() in config.php), so emails aren't sent and the forms save
// them in uploads/unsent/ instead of crashing.
if (is_file(__DIR__ . '/secrets.php')) {
    require_once __DIR__ . '/secrets.php';
}
require_once __DIR__ . '/http.php';

/**
 * @param array $attachments Optional files, each ['name' => 'file.pdf', 'content' => raw file bytes].
 * @return bool true if Brevo accepted the message, false otherwise.
 */
function send_email(string $toEmail, string $subject, string $textBody, ?string $replyToEmail = null, ?string $replyToName = null, array $attachments = []): bool {
    if (setting('BREVO_API_KEY') === '') {
        error_log('send_email: BREVO_API_KEY is not configured in includes/secrets.php');
        return false;
    }

    $payload = [
        'sender'      => ['name' => SITE_NAME, 'email' => SITE_EMAIL],
        'to'          => [['email' => $toEmail]],
        'subject'     => $subject,
        'textContent' => $textBody,
    ];
    if ($replyToEmail) {
        $payload['replyTo'] = array_filter([
            'email' => $replyToEmail,
            'name'  => $replyToName,
        ]);
    }
    foreach ($attachments as $file) {
        $payload['attachment'][] = ['name' => $file['name'], 'content' => base64_encode($file['content'])];
    }

    $result = http_post('https://api.brevo.com/v3/smtp/email', json_encode($payload), [
        'api-key: ' . BREVO_API_KEY,
        'Content-Type: application/json',
        'Accept: application/json',
    ]);

    if ($result['error']) {
        error_log('send_email: cURL error, ' . $result['error']);
        return false;
    }
    if ($result['status'] < 200 || $result['status'] >= 300) {
        error_log('send_email: Brevo returned HTTP ' . $result['status'] . ', ' . $result['body']);
        return false;
    }
    return true;
}

// Keeps a form submission whose email couldn't be sent, as a text file in
// uploads/unsent/ (blocked from the web, never deployed or committed). The random
// part of the name makes it impossible to guess. Returns true only if the whole
// message was written, so visitors are never told it was saved when it wasn't.
// The @s matter: a PHP warning printed here would stop the redirect that follows.
function save_unsent(array $recipients, string $subject, string $body): bool {
    $dir = dirname(__DIR__) . '/uploads/unsent/';
    if (!is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
    $text = 'To: ' . implode(', ', $recipients) . "\nSubject: $subject\nReceived: " . date('c') . "\n\n$body";
    $saved = @file_put_contents($dir . date('Y-m-d-His') . '-' . bin2hex(random_bytes(16)) . '.txt', $text) === strlen($text);
    error_log($saved ? 'save_unsent: a form email could not be sent, it was saved in uploads/unsent/'
                     : 'save_unsent: a form email could not be sent, and saving it in uploads/unsent/ failed too');
    return $saved;
}
