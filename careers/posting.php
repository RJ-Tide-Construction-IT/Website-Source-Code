<?php
// Shows any job posting (careers/posting.php?id=...). Postings are edited in
// includes/default-job-postings.php (or on the Employee Dashboard's Job
// Postings page, when that's in use).
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/config.php';

$id = is_string($_GET['id'] ?? null) ? $_GET['id'] : '';
$posting = job_postings()[$id] ?? null;

if (!$posting) {
    http_response_code(404);
    $pageTitle = 'Position Not Found';
    require $_SERVER['DOCUMENT_ROOT'] . '/includes/header.php';
    page_hero('Position Not Found');
    ?>
    <section>
        <div class="container container--narrow text-center">
            <p>This job posting isn&rsquo;t available anymore.</p>
            <a href="<?= BASE_URL ?>/careers.php" class="btn">See current openings</a>
        </div>
    </section>
    <?php
    require $_SERVER['DOCUMENT_ROOT'] . '/includes/footer.php';
    exit;
}

// The job title is both the browser tab title and the banner heading.
$pageTitle = $posting['title'];
$pageDescription = "Apply for the $pageTitle position at RJ Tide Construction Company, Inc. in Lawton, Iowa.";
$canonicalPath = '/careers/posting.php?id=' . rawurlencode($id);
// A closed posting stays viewable for anyone with the link, but is kept out of
// search results until it's switched back on.
$isOpen = in_array($posting['title'], open_job_titles(), true);
$noindexPage = !$isOpen;
// Where "Apply Now" goes, with this job already picked. '' when closed, which
// shows a "not hiring" note instead of the buttons.
$applyUrl = $isOpen ? BASE_URL . '/employment.php?job=' . rawurlencode($id) : '';
// The salary / classification / reports-to row; blank ones are left out.
$jobMeta = posting_job_meta($posting);
require $_SERVER['DOCUMENT_ROOT'] . '/includes/header.php';
page_hero($pageTitle);
?>

<section>
    <div class="container container--narrow">
        <a href="<?= BASE_URL ?>/careers.php" class="back-link">&larr; Go back</a>
        <?php if ($applyUrl): ?>
        <a href="<?= $applyUrl ?>" class="btn posting-apply">Apply Now</a>
        <?php endif; ?>
        <div class="clear"></div>
        <?php if (!$applyUrl): ?>
        <p class="muted-note">We&rsquo;re not hiring for this position right now.
           <a href="<?= BASE_URL ?>/careers.php">See our current openings</a>.</p>
        <?php endif; ?>

        <?php if ($jobMeta): ?>
        <div class="job-meta">
            <?php foreach ($jobMeta as $label => $value): ?>
            <div><strong><?= htmlspecialchars($label) ?></strong><?= htmlspecialchars($value) ?></div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <?= render_posting_body($posting['body']) ?>
        <?php if (!empty($posting['standard_sections'])) require $_SERVER['DOCUMENT_ROOT'] . '/includes/job-posting-standard-sections.php'; ?>

        <?php if ($applyUrl): ?>
        <a href="<?= $applyUrl ?>" class="btn">Apply Now</a>
        <?php endif; ?>
    </div>
</section>

<?php require $_SERVER['DOCUMENT_ROOT'] . '/includes/footer.php'; ?>
