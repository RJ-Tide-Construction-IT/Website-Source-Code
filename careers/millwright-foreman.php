<?php
// Old address of one of the original job postings, kept so links already
// shared (job boards, emails, search results) still work. The posting itself
// is now in includes/default-job-postings.php (or on the Employee Dashboard's
// Job Postings page, when that's in use) and shown by careers/posting.php.
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/config.php';
redirect(BASE_URL . '/careers/posting.php?id=' . basename(__FILE__, '.php'), true);
