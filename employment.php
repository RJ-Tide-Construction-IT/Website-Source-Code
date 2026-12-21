<?php
$pageTitle = 'Job Application';
$pageDescription = 'Apply to join RJ Tide Construction Company, Inc.';
require $_SERVER['DOCUMENT_ROOT'] . '/includes/header.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/turnstile.php';

// Same job list careers.php uses, filtered to only the positions currently
// open (switched on the Employee Dashboard), so an applicant can't select a
// posting that isn't actually being hired for. 'Other' is appended since
// it's not a real posting, just a catch-all for anyone else applying.
$openJobs = array_filter(jobs_with_status(), fn($job) => $job['open']);
$jobs = array_merge(array_column($openJobs, 'title'), ['Other']);
// "Apply Now" on a posting links here with ?job=<posting id>, to pick that job in
// the list. A missing, unknown or closed job just leaves "Choose a position".
$selectedJob = job_postings()[posted_text($_GET, 'job')]['title'] ?? '';

$proficiencyLevels = $GLOBALS['APPLICATION_PROFICIENCY_LEVELS'];
$experienceLevels  = $GLOBALS['APPLICATION_EXPERIENCE_LEVELS'];
// Shared with apply-handler.php, edit these lists in includes/config.php.
$experienceSkills     = $GLOBALS['APPLICATION_EXPERIENCE_SKILLS'];
$licenses             = $GLOBALS['APPLICATION_LICENSES'];
$physicalRequirements = $GLOBALS['APPLICATION_PHYSICAL_REQUIREMENTS'];

// One Yes/No question. The field name is what apply-handler.php and the PDF
// read (e.g. 'weekends'); $required makes the browser insist on an answer.
function yes_no_field(string $name, string $label, bool $required = false): void { ?>
<div class="form-field">
    <label><?= htmlspecialchars($label) ?><?= $required ? ' <span class="required-mark" aria-hidden="true">*</span>' : '' ?></label>
    <div class="checkbox-group">
        <label class="checkbox-option"><input type="radio" name="<?= $name ?>" value="Yes"<?= $required ? ' required' : '' ?>> Yes</label>
        <label class="checkbox-option"><input type="radio" name="<?= $name ?>" value="No"> No</label>
    </div>
</div>
<?php }

$submitted   = isset($_GET['sent']);
$submitError = isset($_GET['error']);
$errorMessages = [
    'validation' => 'Please fill in all required fields with a valid email address.',
    'file'       => 'Your resume must be a PDF or Word document, ' . round(RESUME_MAX_BYTES / 1048576) . 'MB or smaller.',
    'upload'     => 'We couldn\'t save your resume upload. Please try again.',
    'send'       => 'We saved your application but couldn\'t deliver it to our hiring team. There\'s no need to send it again, but please call us at ' . SITE_PHONE . ' so we don\'t miss it.',
    'unsaved'    => 'We couldn\'t send your application. Please call us at ' . SITE_PHONE . ', or try again in a few minutes.',
    'captcha'    => 'We couldn\'t confirm you\'re a person. Please complete the "Verify you are human" check and try again.',
];
?>

<?php page_hero('Job Application', null, '<a href="' . BASE_URL . '/careers.php" class="btn btn--outline page-hero__action">&larr; Go back to Careers</a>'); ?>

<section>
    <div class="container">
        <?php if ($submitted): ?>
            <div class="form-note form-note--success form-width" role="status">Thanks for applying, we've received your application and will be in touch.</div>
        <?php elseif ($submitError): ?>
            <div class="form-note form-note--error form-width" role="alert"><?= htmlspecialchars($errorMessages[posted_text($_GET, 'error')] ?? 'Something went wrong. Please try again.') ?></div>
        <?php endif; ?>

        <form action="<?= BASE_URL ?>/apply-handler.php" method="post" enctype="multipart/form-data" class="form-width" data-keep-answers="application">
            <p class="form-field-hint"><span class="required-mark">*</span> Required</p>

            <h2 class="form-section-title">Personal Information</h2>
            <div class="form-field">
                <label for="name">Full Name <span class="required-mark" aria-hidden="true">*</span></label>
                <input type="text" id="name" name="name" autocomplete="name" required>
            </div>
            <div class="form-row">
                <div class="form-field">
                    <label for="email">Email <span class="required-mark" aria-hidden="true">*</span></label>
                    <input type="email" id="email" name="email" autocomplete="email" <?= EMAIL_INPUT_CHECK ?> required>
                </div>
                <div class="form-field">
                    <label for="phone">Phone <span class="required-mark" aria-hidden="true">*</span></label>
                    <input type="tel" id="phone" name="phone" autocomplete="tel" required>
                </div>
            </div>
            <div class="form-field">
                <label for="address">Present Address</label>
                <input type="text" id="address" name="address" autocomplete="street-address">
            </div>
            <div class="form-row">
                <div class="form-field">
                    <label for="city">City</label>
                    <input type="text" id="city" name="city" autocomplete="address-level2">
                </div>
                <div class="form-field">
                    <label for="state">State</label>
                    <input type="text" id="state" name="state" autocomplete="address-level1">
                </div>
                <div class="form-field">
                    <label for="zip">Zip</label>
                    <input type="text" id="zip" name="zip" autocomplete="postal-code" inputmode="numeric">
                </div>
            </div>
            <div class="form-field">
                <label for="emergency_contact">Emergency Contact Name, Relationship &amp; Phone</label>
                <input type="text" id="emergency_contact" name="emergency_contact">
            </div>
            <?php yes_no_field('age_18', 'Are you 18 years of age or older?', true); ?>

            <h2 class="form-section-title">Employment Desired</h2>
            <div class="form-row">
                <div class="form-field">
                    <label for="position">Position Applying For <span class="required-mark" aria-hidden="true">*</span></label>
                    <select id="position" name="position" required>
                        <option value="">Choose a position</option>
                        <?php foreach ($jobs as $job): ?>
                        <option value="<?= htmlspecialchars($job) ?>"<?= $job === $selectedJob ? ' selected' : '' ?>><?= htmlspecialchars($job) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-field">
                    <label for="start_date">Date You Can Start</label>
                    <input type="date" id="start_date" name="start_date">
                </div>
            </div>
            <div class="form-row">
                <div class="form-field">
                    <label for="salary_desired">Salary Desired</label>
                    <input type="text" id="salary_desired" name="salary_desired">
                </div>
                <?php yes_no_field('employed_now', 'Are you employed now?'); ?>
            </div>
            <div class="form-row">
                <?php yes_no_field('applied_before', 'Have you ever applied/worked for RJ Tide Construction Company before?'); ?>
                <div class="form-field">
                    <label for="applied_before_when">If yes, when?</label>
                    <input type="text" id="applied_before_when" name="applied_before_when">
                </div>
            </div>
            <div class="form-row">
                <?php yes_no_field('weekends', 'Can you work weekends?'); ?>
                <?php yes_no_field('overtime', 'Available to work overtime?'); ?>
            </div>
            <div class="form-row">
                <?php yes_no_field('travel', 'Willing to travel?'); ?>
                <?php yes_no_field('overnight', 'Willing to stay overnight?'); ?>
            </div>

            <h2 class="form-section-title">General</h2>
            <div class="form-field">
                <label for="special_training">Special Training</label>
                <input type="text" id="special_training" name="special_training">
            </div>
            <div class="form-field">
                <label for="special_skills">Special Skills</label>
                <input type="text" id="special_skills" name="special_skills">
            </div>
            <?php foreach ($GLOBALS['APPLICATION_LANGUAGES'] as $langKey => $langLabel): ?>
            <div class="form-field">
                <label for="<?= $langKey ?>"><?= $langLabel ?> Language</label>
                <input type="text" id="<?= $langKey ?>" name="<?= $langKey ?>">
            </div>
            <div class="form-row">
                <?php foreach (['speak' => 'Speak', 'read' => 'Read', 'write' => 'Write'] as $skillKey => $skillLabel): ?>
                <div class="form-field">
                    <label for="<?= $langKey ?>_<?= $skillKey ?>"><?= $skillLabel ?></label>
                    <select id="<?= $langKey ?>_<?= $skillKey ?>" name="<?= $langKey ?>_<?= $skillKey ?>">
                        <option value="">-</option>
                        <?php foreach ($proficiencyLevels as $level): ?>
                        <option value="<?= $level ?>"><?= $level ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endforeach; ?>

            <h2 class="form-section-title">Education</h2>
            <?php foreach ($GLOBALS['APPLICATION_EDUCATION'] as $eduKey => $eduLabel): ?>
            <div class="form-row">
                <div class="form-field">
                    <label for="<?= $eduKey ?>_city_state"><?= $eduLabel ?>, City/State</label>
                    <input type="text" id="<?= $eduKey ?>_city_state" name="<?= $eduKey ?>_city_state">
                </div>
                <div class="form-field">
                    <label for="<?= $eduKey ?>_degree"><?= $eduLabel ?>, Graduate/Degree</label>
                    <input type="text" id="<?= $eduKey ?>_degree" name="<?= $eduKey ?>_degree">
                </div>
            </div>
            <?php endforeach; ?>

            <h2 class="form-section-title">Experience</h2>
            <?php foreach ($experienceSkills as $skillKey => $skillLabel): ?>
            <div class="form-field">
                <label for="experience_<?= $skillKey ?>"><?= htmlspecialchars($skillLabel) ?></label>
                <select id="experience_<?= $skillKey ?>" name="experience_<?= $skillKey ?>">
                    <option value="">-</option>
                    <?php foreach ($experienceLevels as $level): ?>
                    <option value="<?= $level ?>"><?= $level ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <?php endforeach; ?>

            <h2 class="form-section-title">Valid Licenses/Certifications</h2>
            <div class="form-field">
                <div class="checkbox-group">
                    <?php foreach ($licenses as $license): ?>
                    <label class="checkbox-option">
                        <input type="checkbox" name="licenses[]" value="<?= htmlspecialchars($license) ?>">
                        <?= htmlspecialchars($license) ?>
                    </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <h2 class="form-section-title">Physical Requirements</h2>
            <p class="form-field-hint">Check any of the following you're able to do.</p>
            <div class="form-field">
                <div class="checkbox-group">
                    <?php foreach ($physicalRequirements as $requirement): ?>
                    <label class="checkbox-option">
                        <input type="checkbox" name="physical[]" value="<?= htmlspecialchars($requirement) ?>">
                        <?= htmlspecialchars($requirement) ?>
                    </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <h2 class="form-section-title">Employment History</h2>
            <p class="form-field-hint">Begin with the most recent. Optional if you're attaching a resume below.</p>
            <?php for ($i = 1; $i <= APPLICATION_EMPLOYERS; $i++): ?>
            <div class="employer-entry">
                <div class="form-field">
                    <label for="employer<?= $i ?>_company">Employer #<?= $i ?>, Name &amp; Address of Company</label>
                    <input type="text" id="employer<?= $i ?>_company" name="employer[<?= $i ?>][company]">
                </div>
                <div class="form-row">
                    <div class="form-field">
                        <label for="employer<?= $i ?>_from">Employed From</label>
                        <input type="text" id="employer<?= $i ?>_from" name="employer[<?= $i ?>][from]" placeholder="MM/YYYY">
                    </div>
                    <div class="form-field">
                        <label for="employer<?= $i ?>_to">Employed To</label>
                        <input type="text" id="employer<?= $i ?>_to" name="employer[<?= $i ?>][to]" placeholder="MM/YYYY">
                    </div>
                </div>
                <div class="form-field">
                    <label for="employer<?= $i ?>_title">Title &amp; Duties</label>
                    <input type="text" id="employer<?= $i ?>_title" name="employer[<?= $i ?>][title]">
                </div>
                <div class="form-row">
                    <div class="form-field">
                        <label for="employer<?= $i ?>_starting_wage">Starting Wage</label>
                        <input type="text" id="employer<?= $i ?>_starting_wage" name="employer[<?= $i ?>][starting_wage]">
                    </div>
                    <div class="form-field">
                        <label for="employer<?= $i ?>_final_wage">Final Wage</label>
                        <input type="text" id="employer<?= $i ?>_final_wage" name="employer[<?= $i ?>][final_wage]">
                    </div>
                </div>
                <div class="form-field">
                    <label for="employer<?= $i ?>_reason">Reason for Leaving</label>
                    <input type="text" id="employer<?= $i ?>_reason" name="employer[<?= $i ?>][reason]">
                </div>
                <div class="form-field">
                    <label for="employer<?= $i ?>_supervisor">Supervisor Name and Contact Phone Number</label>
                    <input type="text" id="employer<?= $i ?>_supervisor" name="employer[<?= $i ?>][supervisor]">
                </div>
            </div>
            <?php endfor; ?>

            <h2 class="form-section-title">Resume &amp; Additional Info</h2>
            <div class="form-field">
                <label for="resume">Resume (PDF or Word, max <?= round(RESUME_MAX_BYTES / 1048576) ?>MB, optional)</label>
                <input type="file" id="resume" name="resume" accept=".pdf,.doc,.docx" data-max-bytes="<?= RESUME_MAX_BYTES ?>" data-extensions="pdf,doc,docx">
            </div>
            <div class="form-field">
                <label for="message">Anything else you'd like us to know?</label>
                <textarea id="message" name="message"></textarea>
            </div>

            <div class="form-field">
                <label class="checkbox-option checkbox-option--strong">
                    <input type="checkbox" name="certify" value="1" required>
                    I certify that the information provided in this application is complete and true
                    to the best of my knowledge, and I authorize RJ Tide Construction to verify it with
                    the references, schools, and employers listed above. <span class="required-mark" aria-hidden="true">*</span>
                </label>
            </div>

            <div class="honeypot" aria-hidden="true">
                <label for="website">Leave blank</label>
                <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
            </div>
            <?php turnstile_widget(); ?>
            <button type="submit" class="btn" data-sending>Submit Application</button>
        </form>
    </div>
</section>

<?php require $_SERVER['DOCUMENT_ROOT'] . '/includes/footer.php'; ?>
