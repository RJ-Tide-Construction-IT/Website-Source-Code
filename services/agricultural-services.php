<?php
$pageTitle = 'Agricultural Services';
$pageDescription = 'Agricultural design build, grain handling and storage construction, and concrete support for ag facilities from RJ Tide Construction.';
require $_SERVER['DOCUMENT_ROOT'] . '/includes/header.php';

$subServices = [
    'Design Build'          => '#design-build',
    'Millwright Support'    => '#millwright-support',
    'Concrete Support'      => '#concrete-support',
];
?>

<?php page_hero('Agricultural', 'agriculture/web/jobsite-2.webp'); ?>

<?php require $_SERVER['DOCUMENT_ROOT'] . '/includes/service-links.php'; ?>

<section class="service-detail">
    <div class="container container--narrow">
        <h2 id="design-build">Design Build</h2>
        <p>At RJ Tide, we understand how challenging it can be to find a partner who can manage every
           aspect of your agricultural project from start to finish. From concept to completion, we listen
           to your needs, develop a strategic plan, and manage budgets, proposals, scheduling, and team
           coordination to deliver the project you need, on time and with precision. We provide a higher
           level of service through detailed, transparent proposals, so you can be confident every part of
           your project is covered, with no coordination surprises from planning through harvest.</p>
        <p>RJ Tide Construction Company provides design build services to deliver the right project to
           meet your grain handling and storage needs. We work closely with you to identify the pain
           points in your current facility along with current and future expansion opportunities, then our
           design team provides solutions to minimize or eliminate those issues and set you up for future
           growth. Our goal is to deliver the best-valued project, one that weighs future operation and
           maintenance cost alongside upfront construction cost.</p>

        <div class="showcase-grid showcase-grid--thirds">
            <figure>
                <img src="<?= BASE_URL ?>/assets/img/agriculture/web/design-build-drawing-2-thumb.webp" data-full="<?= BASE_URL ?>/assets/img/agriculture/web/design-build-drawing-2.webp" width="800" height="518" alt="2D engineering drawing of a grain storage facility" loading="lazy">
                <figcaption>Example Engineering Drawing</figcaption>
            </figure>
            <figure>
                <img src="<?= BASE_URL ?>/assets/img/agriculture/web/design-build-3d-render-thumb.webp" data-full="<?= BASE_URL ?>/assets/img/agriculture/web/design-build-3d-render.webp" width="800" height="518" alt="3D design concept of a grain handling and storage facility" loading="lazy">
                <figcaption>3D Concept</figcaption>
            </figure>
            <figure>
                <img src="<?= BASE_URL ?>/assets/img/agriculture/web/design-build-reality-thumb.webp" data-full="<?= BASE_URL ?>/assets/img/agriculture/web/design-build-reality.webp" width="800" height="600" alt="Completed grain storage facility matching the 3D design concept" loading="lazy">
                <figcaption>Built Reality!</figcaption>
            </figure>
        </div>

        <h2 id="millwright-support" class="heading--spaced">Millwright Support</h2>
        <p>Our <a href="<?= BASE_URL ?>/services/ag-industrial-maintenance.php#millwright">millwright team</a>
           installs, maintains, and repairs the machinery that keeps agricultural operations moving, from
           grain handling and storage systems to feed mills and processing equipment. Whether it&rsquo;s
           setting new equipment, erecting structural steel, towers, and catwalks, or tracking down a problem
           in a system that&rsquo;s already running, our crews bring the rigging, alignment, and troubleshooting
           experience to get it done right. Because our millwrights work hand in hand with our design build
           team, one team can carry a project from the drawings to the day it starts running.</p>
        <p>When something wears out or breaks down, we cover it: motors, gearboxes, bearings, drives, belts,
           and conveyors, plus spouting, distributors, and other components. Our in-house welding and
           fabrication shop builds and repairs parts to spec, so we&rsquo;re not stuck waiting when a job
           needs something custom. Whether it&rsquo;s routine maintenance, a new install, or an emergency
           breakdown when harvest can&rsquo;t wait, we bring the same precision and reliability to every job.</p>
        <h2 id="concrete-support" class="heading--spaced">Concrete Support for Ag Facilities</h2>
        <p>Working closely with our agricultural team, our <a href="<?= BASE_URL ?>/services/concrete-services.php">concrete division</a>
           delivers comprehensive solutions for your projects. Whether you need repairs, replacements, or
           new structures, we provide the same reliable support and quality workmanship start to finish.</p>
        <p>Reach out to our experts today at <a href="mailto:<?= AG_EMAIL ?>"><?= AG_EMAIL ?></a>.</p>
        <p class="text-center spaced-top"><a href="<?= BASE_URL ?>/contact.php?interest=Agricultural" class="btn">Get In Touch</a></p>

        <a href="<?= BASE_URL ?>/" class="back-link">&larr; Go back to main menu</a>
        <a href="<?= BASE_URL ?>/projects.php" class="back-link">View our Projects &rarr;</a>
    </div>
</section>

<?php require $_SERVER['DOCUMENT_ROOT'] . '/includes/vendor-carousel.php'; ?>

<?php require $_SERVER['DOCUMENT_ROOT'] . '/includes/footer.php'; ?>
