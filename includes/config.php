<?php
// Site-wide constants. Edit these in one place instead of hunting through pages.

define('SITE_NAME', 'RJ Tide Construction Company, Inc.');
define('SITE_PHONE', '712-255-0175');
define('SITE_PHONE_TEL', '+17122550175');
define('SITE_EMAIL', 'info@rjtide.com');
define('SITE_ADDRESS', '1821 US Highway 20, Lawton, IA 51030');
// Google Maps search for SITE_ADDRESS, used by the address links in the header, footer and Contact page.
define('SITE_MAPS_URL', 'https://maps.google.com/?q=' . urlencode(SITE_ADDRESS));

// Seasonal message in a navy strip above the header on every public page (not the
// Employee Dashboard). Shown from HOLIDAY_START to HOLIDAY_END, both days included,
// written as two-digit month-day ('12-01'). A start later than the end runs over New
// Year. Leave HOLIDAY_MESSAGE blank ('') to switch the strip off.
define('HOLIDAY_MESSAGE', 'Happy New Year from RJ Tide!');
define('HOLIDAY_START', '12-01');
define('HOLIDAY_END', '01-02');

// Shown on the Agricultural/Industrial pages in place of the phone number.
// This inbox needs to actually exist (an alias/mailbox forwarding to
// shodgson@rjtide.com) in Microsoft 365, that setup happens over there, not here.
define('AG_EMAIL', 'ag@rjtide.com');

// Where form submissions actually get delivered, separate from SITE_EMAIL
// (the address shown publicly on the site) so the two can change independently.
define('CAREERS_EMAIL', 'tanderson@rjtide.com');            // every job application
define('CONTACT_EMAIL_DEFAULT', 'mcross@rjtide.com');       // contact form: no specific-department match
define('CONTACT_EMAIL_AGRICULTURAL', 'shodgson@rjtide.com'); // contact form: "Agricultural" checked
define('CONTACT_EMAIL_CONCRETE', 'khodgson@rjtide.com');     // contact form: "Concrete" checked
define('SAFETY_FORMS_EMAIL', 'tanderson@rjtide.com');       // safety forms filled out on the Employee Dashboard

// The live site's main address (no trailing slash). The Employee Dashboard
// always uses this address, sending visitors from www.rjtide.com here first,
// because Microsoft and Google sign-in only accept the return address
// registered with them.
define('SITE_URL', 'https://rjtide.com');

// Visitors (and Google) who arrive at www.rjtide.com are sent to the same page at
// SITE_URL with a permanent redirect, so search engines list just one address.
// Only page visits (GET/HEAD) are redirected, so a form sent to the www address
// still goes through. (redirect() is further down; PHP makes every function in
// this file available from the start.)
if (stripos($_SERVER['HTTP_HOST'] ?? '', 'www.') === 0
    && in_array($_SERVER['REQUEST_METHOD'] ?? '', ['GET', 'HEAD'], true)) {
    redirect(SITE_URL . ($_SERVER['REQUEST_URI'] ?? '/'), true);
}

// Start of every link on the site. Must stay '': the site only works at the root
// of its domain (pages load shared files from the web root, and the addresses
// given to search engines are built from SITE_URL alone).
define('BASE_URL', '');

// Analytics tracking IDs, both public identifiers (they're visible in every
// page's HTML source), not secrets, safe to keep here rather than in
// secrets.php. Leave either one blank to skip loading that script.
// GA4: Google Analytics admin > Data Streams > your web stream > "Measurement ID" (starts with "G-").
define('GA4_MEASUREMENT_ID', 'G-E8E5BGQ1C5');
// Clarity: clarity.microsoft.com > Settings > Setup > "Project ID".
define('CLARITY_PROJECT_ID', 'ylxgkwutz5');

// Strips CR/LF from a value before it's used in an email header (Subject, Reply-To)
// so form input can't inject extra headers into an outgoing email.
function header_safe(string $value): string {
    return trim(str_replace(["\r", "\n"], '', $value));
}

// URL for a site CSS/JS file with its last-modified time added, e.g.
// /assets/css/style.css?v=1759240000. The URL only changes when the file does,
// so after a deploy browsers fetch the new copy right away instead of mixing
// new pages with an old cached stylesheet, and keep using their cache otherwise.
function asset_url(string $path): string {
    $file = dirname(__DIR__) . $path;
    return BASE_URL . $path . (is_file($file) ? '?v=' . filemtime($file) : '');
}

// Sends the browser to another page and stops this one. Always use this rather
// than header('Location: ...') on its own: without the exit, the rest of the
// page would keep running (and could output things it shouldn't).
// $permanent = true for an address that has moved for good (old job posting
// addresses, folder addresses, www.), so search engines swap in the new one.
// Otherwise PHP sends its usual one-off redirect (302, or 303 after a form).
function redirect(string $url, bool $permanent = false): void {
    header('Location: ' . $url, true, $permanent ? 301 : 0);
    exit;
}

// One text answer from a submitted form array (usually $_POST). Anything that
// isn't plain text (e.g. an array a bot POSTed) counts as blank instead of
// crashing the form handler.
function posted_text(array $source, string $key): string {
    return is_string($source[$key] ?? null) ? trim($source[$key]) : '';
}

// A setting from includes/secrets.php, or '' when it's missing or blank (which
// means that feature is switched off).
function setting(string $name): string {
    return defined($name) ? (string) constant($name) : '';
}

// The visitor's light/dark choice from the sun/moon button in the header
// (assets/js/main.js saves it in a "theme" cookie), or '' when they haven't
// chosen and the site follows their device's setting. Anything else in the
// cookie is ignored, so it can never end up in the page as-is.
function site_theme(): string {
    $theme = $_COOKIE['theme'] ?? '';
    return ($theme === 'light' || $theme === 'dark') ? $theme : '';
}

// A short fingerprint of HOLIDAY_MESSAGE. Closing the strip with its X saves this in a
// "holiday" cookie (assets/js/main.js), so changing the message (e.g. to "Closed Dec
// 24-26") shows the strip again to visitors who closed the old one.
function holiday_key(): string {
    return substr(md5(HOLIDAY_MESSAGE), 0, 8);
}

// Which holiday season today (Iowa time) falls in, named by the year its dates
// started: with 12-01 to 01-02, 1 Dec 2026 through 2 Jan 2027 are all '2026'.
// '' outside the dates, or when HOLIDAY_MESSAGE is blank (which switches the
// strip and the snowfall off together). The snowfall (main.js) uses it to play
// once a season for each visitor. 'mm-dd' text sorts in date order, so plain
// comparisons work. $now is only for trying out other dates.
function holiday_season(?DateTime $now = null): string {
    if (HOLIDAY_MESSAGE === '') return '';
    $now = $now ?? new DateTime('now', new DateTimeZone('America/Chicago'));
    $today = $now->format('m-d');
    $year = (int) $now->format('Y');
    if (HOLIDAY_START <= HOLIDAY_END) {
        return ($today >= HOLIDAY_START && $today <= HOLIDAY_END) ? (string) $year : '';
    }
    if ($today >= HOLIDAY_START) return (string) $year;
    return $today <= HOLIDAY_END ? (string) ($year - 1) : ''; // runs over New Year: early January belongs to last December's season
}

// HOLIDAY_MESSAGE while today is inside its dates (holiday_season() above), otherwise ''.
// Also '' once the visitor has closed this message, so PHP leaves the strip out
// entirely and it never flashes up and vanishes.
function holiday_message(): string {
    return holiday_season() !== '' && ($_COOKIE['holiday'] ?? '') !== holiday_key() ? HOLIDAY_MESSAGE : '';
}

// A PHP size setting (e.g. upload_max_filesize = "8M") in bytes. 0 means no limit.
function ini_bytes(string $name): int {
    $value = trim((string) ini_get($name));
    $n = (int) $value;
    switch (strtolower(substr($value, -1))) {
        case 'g': return $n * 1073741824;
        case 'm': return $n * 1048576;
        case 'k': return $n * 1024;
    }
    return $n;
}

// The largest file a form can accept: $limit bytes, or less if the server's PHP
// settings are lower. A form's file and its other answers arrive together, so
// 100KB of post_max_size is kept back for the answers.
function max_upload_bytes(int $limit): int {
    $post = ini_bytes('post_max_size');
    return min(array_merge([$limit], array_filter([ini_bytes('upload_max_filesize'), $post ? $post - 102400 : 0])));
}

// What Microsoft tenant and client IDs look like (used by sign-in and the setup check).
define('GUID_PATTERN', '/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i');

// Association logos linked from the homepage/about page.
$GLOBALS['ASSOCIATIONS'] = [
    ['name' => 'American Concrete Institute',            'img' => 'aci-logo.webp',  'url' => 'https://www.concrete.org'],
    ['name' => 'National Center for Employee Ownership',  'img' => 'nceo-logo.webp', 'url' => 'https://www.nceo.org'],
    ['name' => 'The ESOP Association',                    'img' => 'esop-logo.webp', 'url' => 'https://www.esopassociation.org'],
];

// Vendor logos, shared by the Agricultural and Ag/Industrial Maintenance pages.
$GLOBALS['VENDORS'] = [
    ['name' => 'Sukup Manufacturing',   'img' => 'SUKUP-Logo.webp',           'url' => 'https://www.sukup.com'],
    ['name' => 'GSI (Grain Systems)',   'img' => 'GSI-Logo.webp',             'url' => 'https://www.grainsystems.com'],
    ['name' => 'Chief Agri',            'img' => 'chief-logo.png',            'url' => 'https://agri.chiefind.com'],
    ['name' => 'AGI',                   'img' => 'AGI-Logo.webp',             'url' => 'https://www.aggrowth.com'],
    ['name' => 'Schlagel',              'img' => 'Schlagel-logo.webp',        'url' => 'https://www.schlagel.com'],
    ['name' => 'Warrior Mfg.',          'img' => 'warrior-logo.webp',         'url' => 'https://www.warriormfgllc.com'],
    ['name' => 'Baker-Rullman',         'img' => 'baker-rullman-logo.webp',   'url' => 'https://www.baker-rullman.com'],
    ['name' => 'Springland Mfg.',       'img' => 'springland-logo.webp',      'url' => 'https://www.springland.ca'],
    ['name' => 'Schuld Bushnell',       'img' => 'schuld-bushnell-logo.webp', 'url' => 'https://schuldbushnell.com'],
    ['name' => 'Sudenga Industries',    'img' => 'Sudenga-logo.webp',         'url' => 'https://www.sudenga.com'],
    ['name' => '4B Components',         'img' => '4b-Components-logo.webp',   'url' => 'https://www.go4b.com/usa'],
    ['name' => 'Bin Gator',             'img' => 'Bin-Gator-logo.webp',       'url' => 'https://bingator.com'],
];

// Primary navigation, shared by header.php on every page.
$GLOBALS['MAIN_NAV'] = [
    'About'        => '/about.php',
    'Concrete'     => '/services/concrete-services.php',
    'Agricultural' => '/services/agricultural-services.php',
    'Industrial'   => '/services/ag-industrial-maintenance.php',
    'Careers'      => '/careers.php',
];

// The three service pages: the buttons on the homepage, the footer's Services
// list, and sitemap.php. 'Label' => page address. The top menu (MAIN_NAV above)
// has its own shorter names.
$GLOBALS['SERVICES'] = [
    'Full-Service Concrete'               => '/services/concrete-services.php',
    'Agricultural Services'               => '/services/agricultural-services.php',
    'Industrial & Millwright Maintenance' => '/services/ag-industrial-maintenance.php',
];

// "I'm interested in" checkboxes on the Contact form. contact-handler.php
// checks submissions against this same list so only these values can ever
// end up in the notification email, no matter what's POSTed. The service pages
// link to the form with ?interest=<one of these>, so if you rename one, update
// those links too.
$GLOBALS['CONTACT_INTERESTS'] = ['Concrete', 'Agricultural', 'Industrial', 'Other'];

// Added to the email boxes on both public forms. Browsers accept "joe@gmail" but
// the form handlers don't, so this catches it (and stray dots) before sending.
define('EMAIL_INPUT_CHECK', 'pattern="[^@\s.]+(\.[^@\s.]+)*@[^@\s.]+(\.[^@\s.]+)+" title="Enter a full email address, like name@example.com"');

// Checkbox/dropdown options on the Job Application form (employment.php).
// apply-handler.php reads these same lists, so a checkbox added here shows up
// on the form AND in the HR email, and only these values can ever end up in
// that email, no matter what's POSTed.
// Experience skills: 'field_key' => 'Label shown on the form and in the email'.
$GLOBALS['APPLICATION_EXPERIENCE_SKILLS'] = [
    'concrete_flatwork'    => 'Concrete Flatwork',
    'concrete_foundations' => 'Concrete Foundations',
    'heavy_equipment'      => 'Heavy Equipment Operator',
    'carpentry'            => 'Finish/Rough Carpentry',
    'millwright'           => 'Millwright',
];
$GLOBALS['APPLICATION_LICENSES'] = [
    'State Driver\'s License', 'CDL', 'First Aid/CPR', 'Forklift',
    'ACI Certified', 'Welding', 'NCCCO, Crane Operator', 'NCCCO, Rigger',
];
$GLOBALS['APPLICATION_PHYSICAL_REQUIREMENTS'] = [
    'Lift 50 lbs, 10 times a day',
    'Climb up to 25 ft vertically without rest',
    'Bend at the waist for long periods of time',
    'Lift 20 lbs overhead, 50 times',
    'Ability to work at 100 ft or higher',
];
// The other fixed lists on the application: the form (employment.php), its
// handler (apply-handler.php) and the printable PDF (includes/application-pdf.php)
// all read these, so a change here shows up in all three.
$GLOBALS['APPLICATION_PROFICIENCY_LEVELS'] = ['Fair', 'Good', 'Excellent'];   // speak / read / write
$GLOBALS['APPLICATION_EXPERIENCE_LEVELS']  = ['None', 'Average', 'Above'];
// Languages: 'field_name' => 'Label' (the form says "Primary Language", the email and PDF say "Primary").
$GLOBALS['APPLICATION_LANGUAGES'] = ['primary_language' => 'Primary', 'other_language' => 'Other'];
// Schools: 'field_name_start' => 'Label' (fields are <start>_city_state and <start>_degree).
$GLOBALS['APPLICATION_EDUCATION'] = ['high_school' => 'High School', 'college' => 'College', 'other_education' => 'Other'];
// How many past employers the form asks for.
define('APPLICATION_EMPLOYERS', 3);
// The "I certify..." statement ticked at the end of the job application. The form
// (employment.php) and the printable PDF (includes/application-pdf.php) both show it.
define('APPLICATION_CERTIFICATION', 'I certify that the information provided in this application is complete and true to the best of my knowledge, and I authorize RJ Tide Construction to verify it with the references, schools, and employers listed above.');
// Largest resume accepted: 5MB, or less if the server's PHP limits are lower. The
// form's wording, its browser check, and apply-handler.php all use this.
define('RESUME_MAX_BYTES', max_upload_bytes(5 * 1048576));

// ---------- Employee Dashboard ----------

// Server-written dashboard files (database, sign-in sessions, job openings and
// postings). Lives under uploads/, which visitors can't reach and the deploy
// never touches.
define('DASHBOARD_DATA_DIR', dirname(__DIR__) . '/uploads/dashboard');
define('JOB_OPENINGS_FILE', DASHBOARD_DATA_DIR . '/job-openings.json');
define('JOB_POSTINGS_FILE', DASHBOARD_DATA_DIR . '/job-postings.json');

// What each role can do. Everyone signed in can use the employee features;
// the list for each role adds the extra pages it can see. To give someone
// more access, change their role on the dashboard's Users page.
$GLOBALS['DASHBOARD_ROLES'] = [
    'employee' => ['label' => 'Employee', 'can' => []],
    'office'   => ['label' => 'Office',   'can' => ['manage_jobs']],
    // Safety sees uploaded safety forms and certifications, and which
    // certifications are about to expire.
    'safety'   => ['label' => 'Safety',   'can' => ['safety_documents']],
    // HR reviews time off, address and direct deposit requests and uploaded
    // payroll forms, including bank details and W-4s, so give this role only
    // to people who handle payroll.
    'hr'       => ['label' => 'HR',       'can' => ['handle_requests', 'payroll_documents']],
    'admin'    => ['label' => 'Admin',    'can' => ['manage_jobs', 'edit_postings', 'handle_requests', 'manage_users', 'safety_documents', 'payroll_documents']],
];

// These work (Microsoft 365) accounts are always Admins, so the dashboard can
// never end up with nobody able to manage it. Everyone else starts as an
// Employee on first sign-in (Google sign-ins also need an Admin's approval).
$GLOBALS['DASHBOARD_ADMIN_EMAILS'] = ['mcross@rjtide.com'];

// Job listings: which jobs are open, and postings added on the dashboard.
// See includes/job-postings.php.
require_once __DIR__ . '/job-postings.php';
