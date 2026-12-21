<?php
$pageTitle = 'Industrial';
$pageDescription = 'Industrial and agricultural maintenance, plus millwright installation and repair services from RJ Tide Construction.';
require $_SERVER['DOCUMENT_ROOT'] . '/includes/header.php';

$subServices = [
    'Industrial Maintenance' => '#industrial-maintenance',
    'Millwright'             => '#millwright',
];
?>

<?php page_hero('Industrial Maintenance', 'industrial-maintenance/web/20250108_163555.webp'); ?>

<?php require $_SERVER['DOCUMENT_ROOT'] . '/includes/service-links.php'; ?>

<section class="service-detail">
    <div class="container container--narrow">
        <h2 id="industrial-maintenance">Industrial Maintenance</h2>
        <p>At RJ Tide, we know how costly unexpected downtime can be. That&rsquo;s why we provide reliable,
           full-scope maintenance for your agricultural and industrial operations, from routine upkeep to
           on-call repairs, so your equipment, facilities, and systems keep running at peak performance.</p>

        <div class="showcase-grid">
            <figure>
                <img src="<?= BASE_URL ?>/assets/img/agriculture/web/distributor-golden-hour-thumb.webp" data-full="<?= BASE_URL ?>/assets/img/agriculture/web/distributor-golden-hour.webp" width="800" height="370" alt="Distributor and spouting atop grain storage bins" loading="lazy">
            </figure>
            <figure>
                <img src="<?= BASE_URL ?>/assets/img/agriculture/web/bin-fill-deck-thumb.webp" data-full="<?= BASE_URL ?>/assets/img/agriculture/web/bin-fill-deck.webp" width="800" height="370" alt="Bin fill deck and distributor equipment atop a grain facility" loading="lazy">
            </figure>
        </div>

        <p>Our maintenance work covers the full range, from preventative care and scheduled inspections
           that catch small issues before they turn into costly downtime, to planned service work that
           keeps equipment and facilities running at peak performance year-round. When something does
           break, our team steps in with skilled repair work across mechanical, structural, and facility
           systems, responding quickly and communicating clearly so your facility is back up and running
           with minimal disruption.</p>
        <p>Trust RJ Tide Construction to keep your agricultural and industrial operations running smoothly,
           season after season.</p>

        <h2 id="millwright" class="heading--spaced">Millwright</h2>
        <p>RJ Tide knows that keeping your production running is most important. Our service crew of
           experts will do right by you and help keep you running smoothly.</p>
        <div class="subsection-photo">
            <video src="<?= BASE_URL ?>/assets/img/millwright/web/lincolnway-timelapse.mp4"
                   poster="<?= BASE_URL ?>/assets/img/millwright/web/lincolnway-timelapse-poster.webp"
                   controls muted playsinline preload="none" data-play-when-visible>
            </video>
        </div>
        <p>Our millwright services cover the seamless installation, maintenance, and repair of agricultural
           and industrial machinery, from grain elevators and feed mills to industrial plants. Our in-house
           design-build team supports the crew through every phase of the project, so no job is too big or
           too small, whether it&rsquo;s a full facility build or a single breakdown.</p>
        <p>On site, our millwrights handle the rigging and crane coordination to set grain bins, legs, and
           structural components into place, then install and align the grain legs, distributors, and
           conveyor systems that keep material moving, bringing that same precision to every piece of
           machinery and drive component along the way. Our in-house welding and fabrication shop builds
           and repairs components to spec, and when harvest can&rsquo;t wait, we&rsquo;re ready with fast,
           reliable repairs. Once new equipment is in place, we stay on site through commissioning to make
           sure it runs right from day one.</p>
        <p>Trust RJ Tide Construction for reliable and efficient millwright services that keep your
           operations running smoothly.</p>
        <p>Reach out to our experts today at <a href="mailto:<?= AG_EMAIL ?>"><?= AG_EMAIL ?></a>.</p>
        <p class="text-center spaced-top"><a href="<?= BASE_URL ?>/contact.php?interest=Industrial" class="btn">Get In Touch</a></p>

        <a href="<?= BASE_URL ?>/" class="back-link">&larr; Go back to main menu</a>
        <a href="<?= BASE_URL ?>/projects.php" class="back-link">View our Projects &rarr;</a>
    </div>
</section>

<?php require $_SERVER['DOCUMENT_ROOT'] . '/includes/vendor-carousel.php'; ?>

<?php require $_SERVER['DOCUMENT_ROOT'] . '/includes/footer.php'; ?>
