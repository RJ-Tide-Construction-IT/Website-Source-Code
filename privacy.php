<?php
$pageTitle = 'Privacy Policy';
$pageDescription = 'How RJ Tide Construction Company, Inc. collects and uses information from visitors to this website.';
require $_SERVER['DOCUMENT_ROOT'] . '/includes/header.php';

// Update this whenever the wording below changes.
$lastUpdated = 'December 29, 2026';
?>

<?php page_hero('Privacy Policy'); ?>

<section>
    <div class="container container--narrow">
        <p><em>Last updated <?= $lastUpdated ?></em></p>

        <p><?= htmlspecialchars(SITE_NAME) ?> (&ldquo;RJ Tide&rdquo;, &ldquo;we&rdquo;) runs this website.
           This page explains what information we collect when you visit it or contact us through it,
           and how we use that information.</p>

        <h2>Information you send us</h2>
        <p><strong>Contact form.</strong> Your name, email address and/or phone number, the services
           you&rsquo;re interested in, and your message. We use it only to reply to you, and it&rsquo;s
           delivered to our staff by email. If that email can&rsquo;t be sent, a copy of your message is
           kept on our web server, which is not publicly accessible, so it isn&rsquo;t lost.</p>
        <p><strong>Job applications.</strong> The details you enter on the application (such as contact
           information, address, work history, skills, and references to past employers) and any resume
           you upload. We use them only to consider you for employment. Applications are emailed to our
           hiring staff, and a copy of your resume and a short record of your contact details are kept on
           our web server, which is not publicly accessible. If the email can&rsquo;t be sent, a copy of
           the whole application is kept there too.</p>
        <p>When you send either form, your browser keeps your answers in that tab so they can be filled
           back in if something goes wrong. They&rsquo;re removed once the form is sent or you close
           the tab.</p>
        <p>We don&rsquo;t sell the information you send us or share it with anyone for marketing.</p>

        <h2>Analytics and cookies</h2>
        <p>To understand how visitors use the site so we can improve it, we use:</p>
        <ul>
            <li><strong>Google Analytics</strong>, which uses cookies to count visits and see which pages
                are viewed, how visitors arrived, and roughly where they are located.
                See <a href="https://policies.google.com/technologies/partner-sites" target="_blank" rel="noopener noreferrer">how Google uses this information</a>.</li>
            <li><strong>Microsoft Clarity</strong>, which records how visitors move through pages (clicks,
                scrolling, and mouse movement) so we can find parts of the site that are confusing or broken.
                See the <a href="https://privacy.microsoft.com/privacystatement" target="_blank" rel="noopener noreferrer">Microsoft Privacy Statement</a>.</li>
        </ul>
        <p>You can block or delete cookies in your browser settings, and Google offers a
           <a href="https://tools.google.com/dlpage/gaoptout" target="_blank" rel="noopener noreferrer">browser add-on to opt out of Google Analytics</a>.
           The site works the same either way.</p>
        <p>If you use the light/dark button at the top of the page, a small cookie named
           &ldquo;theme&rdquo; remembers your choice for a year so every page shows it. It is only set
           when you press that button and is never used for tracking.</p>
        <p>If you close the holiday message at the top of the page, a small cookie named
           &ldquo;holiday&rdquo; remembers that for 60 days so it stays closed. It is only set
           when you press its X and is never used for tracking.</p>
        <p>During the holiday season a short snowfall plays the first time you visit. Your
           browser remembers on your device that it has played this season (in its local
           storage, not a cookie), so it doesn't play again until next year. Nothing is sent
           to us and it is never used for tracking.</p>

        <h2>Other services this site uses</h2>
        <ul>
            <li><strong>Cloudflare Turnstile</strong> checks that contact form and application
                submissions come from a person, not an automated program.</li>
            <li><strong>Brevo</strong> delivers the emails sent from our forms.</li>
            <li><strong>Google Maps</strong> shows our location on the Contact page.</li>
        </ul>
        <p>These services receive basic technical information, such as your IP address and browser type,
           when they load or are used.</p>

        <h2>Questions</h2>
        <p>If you have questions about this policy, or want us to delete information you&rsquo;ve sent us,
           contact us at <a href="mailto:<?= SITE_EMAIL ?>"><?= SITE_EMAIL ?></a> or
           <a href="tel:<?= SITE_PHONE_TEL ?>"><?= SITE_PHONE ?></a>.</p>
    </div>
</section>

<?php require $_SERVER['DOCUMENT_ROOT'] . '/includes/footer.php'; ?>
