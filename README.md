# RJ Tide Construction, website source

This is the code behind the RJ Tide Construction website. It's written in **PHP**,
a language that mixes regular HTML with small chunks of code (anything between
`<?php ... ?>`) to fill in things like the phone number or a list of projects
automatically instead of typing them out on every page.

You don't need to know PHP to make most changes, the sections below tell you
exactly which file to open for common edits.

## Jump to

- ["I want to change...", quick lookup](#i-want-to-change-quick-lookup)
- [Requirements](#requirements)
- [Previewing your changes before they go live](#previewing-your-changes-before-they-go-live)
- [Publishing your changes](#publishing-your-changes)
- [How the pages fit together](#how-the-pages-fit-together)
- [Full folder guide](#full-folder-guide)
- [Editing the project galleries](#editing-the-project-galleries)
- [Changing jobs without the dashboard](#changing-jobs-without-the-dashboard)
- [Employee Dashboard](#employee-dashboard)
  - [Setup (one time)](#employee-dashboard-setup-one-time)
  - [Testing it on your own computer](#testing-the-dashboard-on-your-own-computer)
- [Dark mode](#dark-mode)
- [Contact and job application forms](#contact-and-job-application-forms)
  - [Email and human-check setup](#email-and-human-check-setup)
- [Printable application PDF](#printable-application-pdf)
- [Adding a new photo](#adding-a-new-photo)
  - [Thumbnail copies](#thumbnail-copies)
  - [Banner photos](#banner-photos)

## "I want to change...", quick lookup

| I want to... | Open this file |
|---|---|
| Change the phone number, email, or address shown site-wide | [includes/config.php](includes/config.php) |
| Change, re-date, or switch off the holiday message strip at the top of public pages | `HOLIDAY_MESSAGE`, `HOLIDAY_START`, `HOLIDAY_END` in [includes/config.php](includes/config.php). Dates are two-digit month-day, e.g. `'12-01'`, both days included, Iowa time. A start later than the end runs over New Year. Set the message to `''` to switch it off. Visitors can close the strip with its X, and it stays closed for them for 60 days (a "holiday" cookie). Changing the message shows it to everyone again. During the same dates a short snowfall (about 6 seconds) plays the first time someone opens a public page, once per season on each device; a blank message switches it off too. It never plays for visitors whose device asks for less motion. |
| Change the text/wording on the homepage | [index.php](index.php) |
| Change the About page text | [about.php](about.php) |
| Change the Privacy Policy (e.g. after adding a new tracking or form service) | [privacy.php](privacy.php), and update its "Last updated" date at the top |
| Change or switch off Google Analytics / Microsoft Clarity | GA4_MEASUREMENT_ID / CLARITY_PROJECT_ID in [includes/config.php](includes/config.php), '' switches one off. Both start once a visitor first taps, scrolls or types, or 3 seconds after the page finishes loading, so they don't slow pages down; someone who leaves before then without touching anything isn't counted. Never on dashboard pages. |
| Change a service page (Concrete, Agricultural, Industrial Maintenance) | the matching file in [services/](services/) |
| Add a new job posting | [includes/default-job-postings.php](includes/default-job-postings.php), see [Changing jobs without the dashboard](#changing-jobs-without-the-dashboard) |
| Edit or delete any job posting | same file, see [Changing jobs without the dashboard](#changing-jobs-without-the-dashboard) |
| Start or stop listing a position | same file: set that job's `'open'` line to `true` (hiring) or `false` (not hiring), then commit and push to `master` |
| Give an employee more dashboard access, or turn off someone's access | Employee Dashboard > **Users** (Admins only) |
| Change what each dashboard role can do, or who is always an Admin | `DASHBOARD_ROLES` / `DASHBOARD_ADMIN_EMAILS` in [includes/config.php](includes/config.php) |
| Change the EEO / Work Authorization / Other Duties wording on job postings | [includes/job-posting-standard-sections.php](includes/job-posting-standard-sections.php) (shared by every posting that shows them) |
| Add/remove a checkbox on the job application (licenses, physical requirements, experience), or change its answer levels, languages, education rows, or number of employers | the `APPLICATION_...` lists in [includes/config.php](includes/config.php) |
| Change the "I certify..." statement at the end of the job application | `APPLICATION_CERTIFICATION` in [includes/config.php](includes/config.php) (the form and the printable PDF both use it) |
| Change the layout of the printable PDF attached to each job application email | [includes/application-pdf.php](includes/application-pdf.php), see "Printable application PDF" below |
| Add, remove, or edit a photo on the Projects page | the `$sections` array at the top of the matching file in [projects/](projects/), see below |
| Change colors, fonts, or overall look | [assets/css/style.css](assets/css/style.css) (light colours in the list at the top, dark-mode colours in the two matching lists right below it, see "Dark mode") |
| Change the mobile menu, light/dark button, slideshow, or image lightbox behavior | [assets/js/main.js](assets/js/main.js) |
| Change what's in the top menu bar on every page | `$GLOBALS['MAIN_NAV']` inside [includes/config.php](includes/config.php) |
| Change the list of services on the homepage, in the footer, and in the sitemap | `$GLOBALS['SERVICES']` inside [includes/config.php](includes/config.php) ('Label' => page address). The top menu has its own list, `MAIN_NAV` |
| Change who receives contact form emails (by department) | the `CONTACT_EMAIL_...` settings in [includes/config.php](includes/config.php) |
| Find a contact message or application whose email couldn't be sent | `uploads/unsent/` on the live server (FTP or the hosting file manager). Each is one text file, with who it was for at the top. Delete it once dealt with. Nobody is alerted, so check it if email has had trouble |
| Change the largest resume size | `RESUME_MAX_BYTES` in [includes/config.php](includes/config.php). The server's own PHP limit wins if it's lower, so to go higher also raise `upload_max_filesize` and `post_max_size` in the hosting settings |
| Change who receives safety forms | `SAFETY_FORMS_EMAIL` in [includes/config.php](includes/config.php) |
| Add a safety form, or change a form's questions | the `SAFETY_FORMS` list in [includes/dashboard/safety-forms.php](includes/dashboard/safety-forms.php) |
| Add, replace, or remove a Safety Data Sheet (SDS) | To add one, name the PDF after the product, for example `MasterSeal-NP-1-Black.pdf` (no two sheets can share a filename, even in different folders), and put it in the right numbered category folder inside [assets/img/safety-data-sheets/](assets/img/safety-data-sheets/). It appears on that category's page automatically after you commit and push to `master`, no code changes needed. Its title comes from the filename until you add a line for it to the `SDS_TITLES` list in [includes/safety-data-sheets.php](includes/safety-data-sheets.php), which shows the product and maker. Folder and file names may use only letters, numbers, dashes, and underscores, no spaces, `&`, `+`, or `%`, because the live server can block them. To replace a sheet, save the new PDF over the old one with the same filename. To rename a PDF, rename the file and update its `SDS_TITLES` line if it has one. To remove a sheet, delete its PDF (and its `SDS_TITLES` line). The main [Safety Data Sheets page](safety-data-sheets.php) has one button for each category, and a button shows only once its category has a PDF. A brand-new category folder needs two more things: one line in the `SDS_CATEGORIES` list in the same file, kept in number order, and one tiny page file. To make the page file, copy any file in [safety-data-sheets/](safety-data-sheets/) except index.php, name the copy after the new line's short name, and change the short name inside it to match. A folder with no line in the list will not appear on the site. If you rename a folder, update its line in `SDS_CATEGORIES`. Don't delete the `.keep` files: they keep empty folders in git and on the server. |
| Change the very top or bottom of every page (logo bar, menu, footer links) | [includes/header.php](includes/header.php) / [includes/footer.php](includes/footer.php) |
| Swap out a photo or logo | replace the file in [assets/img/](assets/img/) (keep the same filename so nothing breaks). A photo used as a banner (top of a page) also needs its two banner copies remade, see "Banner photos" below. The logo in the header also needs `logo-192.webp` remade from `logo.png`: `ffmpeg -i assets\img\logo.png -vf "scale=470:192:flags=lanczos" -c:v libwebp -quality 50 -compression_level 6 assets\img\logo-192.webp`, and the dark-mode copy `logo-192-dark.webp` remade too (command under "Dark mode" below). Browsers keep site images for up to 7 days, so a photo or logo replaced under the same filename can take up to a week to show for recent visitors. To show it at once, save it under a new filename and point the page at that. If the photo has a `-thumb.webp` copy, remake that too (see "Thumbnail copies" below). Safety Data Sheet PDFs are re-checked every time, so a replaced sheet shows right away. |

For any page's body text, just open the file and edit the words between the
HTML tags (the bits like `<p>...</p>`), you don't need to touch anything
that starts with `<?php`.

## Requirements

- PHP 8.1 or newer (the Employee Dashboard and the application PDF need 8.1),
  with the `fileinfo` and `curl` extensions (on by default in most installs), plus
  `pdo_sqlite` for the dashboard's built-in database. This machine has PHP 8.4
  installed via `winget install PHP.PHP.8.4`.
- Any standard web host that runs PHP works for deployment. The live site runs on
  IIS (Windows) hosting, which is why there's a `web.config` alongside `.htaccess`.

## Previewing your changes before they go live

You can run a copy of the site on your own computer to check that an edit
looks right before it's published.

1. Open a terminal in the project's main folder (the one this README is in).
2. Run:

   ```
   php -S localhost:8000
   ```

3. Open http://localhost:8000/index.php in a web browser.
4. Leave that terminal window open while you look around. Press `Ctrl+C` in
   the terminal to stop the preview when you're done.

Refresh the browser after saving a file to see your change.

## Publishing your changes

Commit and push to `master`, and GitHub uploads the site by itself
([.github/workflows/deploy.yml](.github/workflows/deploy.yml)). You can watch it
under the **Actions** tab on GitHub.

- **Typo check first:** every PHP file is checked for typos such as a missing
  quote, comma or semicolon. If there is one, nothing is uploaded and the live site
  stays as it was. Open the failed run's "Check PHP for typos" step to see
  the file and line, fix it, and push again. It can't spot wrong wording or a
  broken layout, so still preview your changes first.
- **One upload at a time:** a second push waits for the first to finish. If you
  push again while one is waiting, the waiting one shows as "Cancelled". That's
  fine, the newest push includes everything.

## How the pages fit together

Every page (like `index.php` or `about.php`) is a full HTML page, but three
pieces are shared and pulled in automatically so they only need to be edited
once:

- **[includes/header.php](includes/header.php)**, the top of every page: logo, address and phone number, menu bar. The address opens Google Maps. On phones the address hides but the phone number stays, as a tap-to-call button; on computers with a mouse the number is plain text instead (the homepage banner's Call button does the same). Pages are sent compressed so they load faster.
- **[includes/footer.php](includes/footer.php)**, the bottom of every page: address (opens Google Maps), email, page links, the cookie notice.
- **[includes/config.php](includes/config.php)**, site-wide facts (phone number, email, address, the menu and service links) plus a couple of small logo lists. Change a value here and it updates everywhere it's used.

## Full folder guide

```
index.php, about.php, contact.php, projects.php, careers.php, employment.php,
privacy.php, safety-data-sheets.php
                       the main pages of the site (safety-data-sheets.php has
                       one button for each Safety Data Sheet group)

safety-data-sheets/    one tiny page for each Safety Data Sheet group, e.g.
                       acids.php. Each one only names its group, and a shared
                       layout in includes/ does the rest. PDFs don't go here,
                       they go in assets/img/safety-data-sheets/. index.php
                       only sends anyone who opens the folder itself to the
                       main Safety Data Sheets page

404.php                the "Page Not Found" page (switched on in web.config)
robots.txt, sitemap.php
                       tell Google what to index. When you add a new public
                       page, add it to the $pages list in sitemap.php (open
                       job postings, the service pages, and Safety Data
                       Sheet groups with PDFs are added automatically)

includes/              shared pieces every page uses
  header.php             top of the page (logo, address + phone, menu)
  footer.php              bottom of the page (address, email, page links)
  config.php              phone/email/address, menu and service links, edited in one place
  mailer.php               sends emails for the contact/application forms
  turnstile.php            the spam checks on the contact and application
                            forms (hidden spam trap + "Verify you are human"),
                            see "Contact and job application forms" below
  secrets.php              private keys (email service, human check, etc.),
                            not in this repo, see "Contact and job
                            application forms" below
  photo-sections.php       the shared layout of the photo gallery pages in
                            projects/ (banner, Back to Projects link,
                            slideshows), see "Editing the project galleries" below
  default-job-postings.php every job posting while the dashboard isn't in use,
                            see "Changing jobs without the dashboard" below
  build-right-way.php      "We Build the Right Way" section, shared by the
                            homepage and About page; each card links to a page (its 'href')
  associations.php         "Associations" logo strip, shared by the same two
  safety-data-sheets.php   the Safety Data Sheet group list and sheet titles
  sds-category-page.php    the shared layout for every Safety Data Sheet group
                            page
  job-posting-standard-sections.php
                            the Work Authorization / EEO / Other Duties text
                            added to postings that have it switched on
  http.php                 sends requests to outside services (Brevo email,
                            Cloudflare, Microsoft/Google sign-in)
  application-pdf.php      builds the printable PDF of each job application
  pdf.php                   the shared PDF maker (dompdf setup) used by that
                            PDF and the dashboard's safety form PDFs
  pdf-logo.jpg              the logo used on that PDF
  vendor/, composer.json    the dompdf library that makes the PDF, see
                            "Printable application PDF" below, don't edit
                            these by hand

services/              one file per service page (Concrete, Agricultural,
                        Ag/Industrial Maintenance). millwright-services.php
                        is an old address that redirects to the Industrial
                        Maintenance page, and index.php sends anyone who opens
                        the folder itself to the homepage

careers/                posting.php shows every job posting (its whole layout
                        is in that one file). The other files are the original
                        postings' old addresses, kept so links already shared
                        still work; each just redirects to posting.php.
                        index.php sends anyone who opens the folder itself to
                        the Careers page

projects/               supporting pages for the Projects section
                        (agricultural.php, concrete.php, special-projects.php).
                        index.php sends anyone who opens the folder itself to
                        the Projects page

assets/css/style.css   all colors and fonts, the color/font values are near
                        the top of the file if you want to tweak the palette;
                        the dark-mode colours sit just below the colour list

assets/fonts/          the site's two fonts (Roboto and Roboto Slab), served
                        from this site instead of Google, plus their licence
                        files (both free to use). Leave them as they are

assets/js/main.js      small interactive bits: mobile menu, project
                        gallery slideshows, image lightbox, vendor logo
                        carousel, cookie notice, holiday message close
                        button, holiday snowfall, contact/application form
                        checks

assets/web.config,     tell browsers to keep images, CSS, JavaScript and
assets/.htaccess       videos for 7 days, so pages load faster for returning
                        visitors (the live server reads web.config; .htaccess
                        is the same rule for Apache). To undo, delete them.

assets/img/             all photos and logos, organized into subfolders by
                        where they're used (agriculture, concrete, millwright,
                        special-projects, vendors, favicon, index). Photos
                        live in each folder's `web/` subfolder as resized,
                        compressed copies, so the site doesn't ship
                        multi-megabyte camera photos to visitors. Photos
                        used as banners also have `<name>-phone.webp` and
                        `<name>-wide.webp` copies beside them. See
                        "Adding a new photo" below.
                        safety-data-sheets/ is the exception: it holds the
                        PDFs listed on the Safety Data Sheet pages, not
                        photos, so it has no web/ copies. Each numbered folder
                        is a group with its own page, and PDFs in it are
                        listed automatically. A new folder also needs a line
                        in the group list and a page file, see "Add, replace,
                        or remove a Safety Data Sheet" at the top of this
                        file. The web.config and .htaccess in this folder make
                        browsers re-check sheets every time, so a replaced
                        sheet shows right away, leave them. The empty .keep
                        files hold empty folders in
                        place, leave them.

originals/              full-size camera originals of the photos/video in
                        assets/img/, same subfolder layout. Kept here so a
                        photo can be re-cropped or re-sized later, but this
                        folder is NOT uploaded to the live site, so never
                        link a page to anything in it.

contact-handler.php    processes the "Contact Us" form
apply-handler.php      processes the "Apply for a job" form + resume upload

uploads/                where submitted resumes and an applications.csv log
                        land, plus unsent/ (messages and applications whose
                        email couldn't be sent). This folder is blocked from being viewed on the
                        live website, to see submissions, download them via
                        FTP or your hosting provider's file manager.
```

## Editing the project galleries

[projects.php](projects.php) is the Projects overview page (the 3 cards linking out to
each gallery). The galleries themselves, [projects/concrete.php](projects/concrete.php),
[projects/agricultural.php](projects/agricultural.php), [projects/special-projects.php](projects/special-projects.php), each
set the page's title and Google description, its banner heading and photo
(`$heroTitle`, `$heroImage`), and a `$sections` array listing that gallery's
categories and photos, then hand off to the shared
[includes/photo-sections.php](includes/photo-sections.php), which builds the whole
page (banner, "Back to Projects" link, slideshows). To add, remove, or re-caption
a photo, edit that page's `$sections` array, nothing else needs to change:

- A category with 2+ photos renders as an auto-advancing slideshow with
  arrows and dots. Only the first two photos load with the page, the rest load
  just before they're shown, so a long gallery doesn't slow the page down.
- A category with exactly 1 photo renders as a single enlarged photo, no
  controls (there'd be nothing to navigate to).
- A category with 0 photos (`'photos' => []`) renders just its `'note'` text,
  e.g. "Photos for this section are coming soon."
- `'note'` is optional on any category (a short line shown under its title).

## Changing jobs without the dashboard

While the Employee Dashboard isn't in use, jobs are changed in
[includes/default-job-postings.php](includes/default-job-postings.php). Each job is
one block, from its short name (e.g. `'foreman' => [`) to the `],` that closes
it. Make the change, preview it, then commit and push to `master`.

- **Start or stop hiring:** set the job's `'open'` line to `true` or `false`.
  `true` lists it on the Careers page and in the application's position list.
  `false` removes it from both; anyone with the link still sees the posting,
  with a "not hiring" note.
- **Edit:** change the text between the quotes, or the description between
  `<<<'TEXT'` and `TEXT,`. In the description, `# ` starts a heading, `## ` a
  smaller heading, `- ` a bullet point, and a blank line a new paragraph. An
  apostrophe in the quoted lines (title, salary) needs a backslash: `\'`. The
  description doesn't need one.
- **Add:** copy a whole block and paste it after another one. Give it a new short
  name (small letters, numbers and dashes, it becomes the web address) and a
  title no other job uses.
- **Delete:** `'open' => false` is usually enough. Removing the block makes its
  old links show "Position Not Found".

**If a change doesn't show up,** something was saved on the dashboard, which wins
over this file. Look in `uploads/dashboard/` (on the live server, or on your own
computer if you've tested the dashboard there) for `job-openings.json` (which
jobs are open) and `job-postings.json` (the posting text). Deleting them makes
this file count again, but loses what was saved on the dashboard.

## Employee Dashboard

**Not in use for now (unlinked since December 2026).** The pages are still at
https://rjtide.com/dashboard/, but nothing on the site links to them and sign-in
isn't set up on the live server. Until it is, change jobs as described in
[Changing jobs without the dashboard](#changing-jobs-without-the-dashboard). To
bring it back, do the one-time setup below, then put this line back in
[includes/footer.php](includes/footer.php), right after the Safety Data Sheets line:

```
<li><a href="<?= BASE_URL ?>/dashboard/">Employee Login</a></li>
```

Employees sign in at **https://rjtide.com/dashboard/** in one of two ways:

- **Sign in with Microsoft**: office staff, with their RJ Tide Microsoft 365
  account. When IT disables someone's Microsoft 365 account, their dashboard
  access ends too.
- **Sign in with Google**: field employees without a company email, with any
  Google (Gmail) account. The first time someone signs in with Google, they're
  held until an Admin **approves** them on the Users page (Admins get an email,
  and the dashboard home shows how many are waiting). The company doesn't
  control Google accounts, so **when a Google user leaves, turn their access off
  on the Users page**. Google accounts are never automatically Admins, even if
  they use an @rjtide.com email address.

Either button only appears once its settings are filled in on the server.

**Built so far:** sign-in, roles, **My Requests** and **Review Requests** (see
below), the **Job Postings** page (Office and Admins switch each position between
hiring and not hiring with one click, the Careers page updates immediately;
Admins also add, edit, and delete postings, see below), **Safety Forms**, **My Documents** and **Employee
Documents** (see below), and the **Users** page (Admins change roles or turn off access).
Timecards aren't part of the dashboard, they're handled by a separate service.

**Employee requests:** every employee can send HR a **Time Off** request
(Vacation/PTO, Sick, Unpaid, or Other with a note), an **Address Change**, or a
**Direct Deposit Change** from **My Requests**, follow its status there, and
cancel it while it's still waiting. People with the **HR** role (and Admins)
handle them on **Review Requests**: time off is approved or denied, address and
direct deposit changes are marked done once entered into payroll, or rejected,
each with an optional note. HR is emailed when a request comes in, and the
employee is emailed when it's decided. Nobody can decide their own request.

Direct deposit bank numbers get extra protection: they're stored encrypted with
`DASHBOARD_ENCRYPTION_KEY` (setup step 3 below), only HR can see them, behind a
**Show bank details** button on that request's page, and every viewing is
recorded in "Recent activity". Emails and lists only ever show "account ending
1234". The numbers are permanently erased the moment the request is marked
done, rejected, or cancelled. Until the key is set, the direct deposit form is
switched off (time off and address changes still work). The logic for all
three is in [includes/dashboard/requests.php](includes/dashboard/requests.php).

**Job postings**, including the 11 originals, are all added, edited, and
deleted on the **Job Postings** page. Each has its own page
(`careers/posting.php?id=...`) and, while marked **Hiring**, appears on the Careers page
and the application's position list. The description box uses a simple format:
a line starting with `# ` is a heading, `## ` a smaller heading inside a
section, `- ` a bullet point, and a blank line starts a new paragraph.
**Preview** shows exactly how it will look before saving. Job titles must be
unique (they're how the openings list and the application tell jobs apart).
Changing a title keeps the same web address.

The originals' starting text lives in
[includes/default-job-postings.php](includes/default-job-postings.php). Once
anything is saved or deleted on the Job Postings page, the dashboard's
saved copy of every posting is used instead, so editing the file afterwards has
no effect on the postings that existed then.

**Safety Forms:** every employee can fill out an **Incident Report**, a
**Near-Miss Report**, or a **Toolbox Talk Sign-In** on the dashboard. Each one
is emailed as a PDF (laid out with the RJ Tide logo and a "submitted
electronically by" line) to `SAFETY_FORMS_EMAIL` in
[includes/config.php](includes/config.php), currently tanderson@rjtide.com,
with the answers also in the email itself. A copy is saved as a Safety Form
under Employee Documents, and the employee sees it on My Documents. To add a
form or change its questions, edit the `SAFETY_FORMS` list in
[includes/dashboard/safety-forms.php](includes/dashboard/safety-forms.php):
the page, the PDF, and the email all follow it.

**Documents:** on **My Documents**, every employee can upload a **Safety Form**,
a **Certification** (with its expiration date), or a **Payroll Form** such as a
W-4, as a PDF or a phone photo up to 10MB, and remove their own while they're
still there. On **Employee Documents**:

- the **Safety** role (and Admins) sees safety forms and certifications, plus a
  list of certifications that have expired or expire within 30 days (also
  flagged on the dashboard home page). When the employee uploads the renewed
  certification under the same name, the old one drops off that list.
- **HR** (and Admins) sees payroll forms, and marks each one **processed** once
  it's entered into payroll: the file is then permanently deleted and the
  employee is emailed.

Because these can contain Social Security numbers, every file is stored
encrypted with `DASHBOARD_ENCRYPTION_KEY` (uploads stay switched off until it's
set), each time someone opens another person's payroll form it's recorded in
"Recent activity", and emails only say that something was uploaded, never
what's in it. The rules are in
[includes/dashboard/documents.php](includes/dashboard/documents.php).

**Roles** (set in `DASHBOARD_ROLES` in [includes/config.php](includes/config.php)):

| Role | Can do |
|---|---|
| Employee | My Requests (time off, address, direct deposit), My Documents |
| Office | + Job Postings: switch positions between hiring and not hiring |
| Safety | + safety forms and certifications on Employee Documents |
| HR | + Review Requests, including viewing direct deposit bank details, and payroll forms on Employee Documents |
| Admin | everything: Job Postings (including adding, editing, and deleting postings), Review Requests, all Employee Documents, and the Users page |

Only give the HR role to people who handle payroll, since it can see bank
details and W-4s.

Office sees the Job Postings list and the hiring buttons only. To let Office
add, edit, and delete postings too, add `'edit_postings'` to the Office line in
`DASHBOARD_ROLES`.

Everyone starts as an Employee the first time they sign in. The Microsoft 365
accounts in `DASHBOARD_ADMIN_EMAILS` are always Admins, so the dashboard can't
end up with nobody able to manage it. Every role and job-opening change is recorded under
"Recent activity" on the Users page. Dashboard pages are hidden from search
engines and never load Google Analytics or Clarity.

**Where things live:** pages in [dashboard/](dashboard/), building blocks in
[includes/dashboard/](includes/dashboard/) (`sign-in.php` for Microsoft and
Google sign-in, `accounts.php` for creating accounts and approvals, `auth.php`
for sessions, roles and form protection), job listing logic (openings,
postings, the description format) in
[includes/job-postings.php](includes/job-postings.php), and the server-written
data (database, sign-in sessions, `job-openings.json`, `job-postings.json`,
and the encrypted uploaded documents in `documents/`) in `uploads/dashboard/`,
which visitors can't reach, git ignores, and the deploy never overwrites. Back
up that folder along with `uploads/resumes/`, since postings added or edited on
the dashboard and uploaded documents live only there (the backup is useless
without the encryption key, so keep the key somewhere safe too).

### Employee Dashboard setup (one time)

**1. Register the dashboard with Microsoft** (needs a Microsoft 365 admin):

1. Go to https://entra.microsoft.com > **Applications** > **App registrations** > **New registration**.
2. Name: `RJ Tide Employee Dashboard`. Supported account types:
   **Accounts in this organizational directory only (single tenant)**.
3. Redirect URI: platform **Web**, address
   `https://rjtide.com/dashboard/auth-callback.php` (exactly this), then **Register**.
4. On the app's Overview page, copy the **Application (client) ID** and the
   **Directory (tenant) ID**.
5. **Certificates & secrets** > **New client secret** > pick 24 months > **Add**,
   then copy the secret's **Value** right away (it's only shown once).
   Put a reminder on the calendar a few weeks before it expires: when it does,
   sign-in stops working until a new secret is made and swapped in.
6. Optional, to limit who can sign in: **Enterprise applications** > the app >
   **Properties** > **Assignment required** = Yes, then add the allowed people or
   groups under **Users and groups**. Otherwise anyone with an RJ Tide account can
   sign in (as an Employee, with no extra access until an Admin gives it).

**2. Register the dashboard with Google** (for field crews; skip if you only
want Microsoft sign-in). Any Google account can do this, ideally a shared
company one so it isn't tied to one person:

1. Go to https://console.cloud.google.com, create a project named
   `RJ Tide Employee Dashboard`.
2. Open **Google Auth Platform** (called "OAuth consent screen" in some menus) >
   **Get started**. App name `RJ Tide Employee Dashboard`, your support email,
   audience **External**, then finish.
3. Under **Audience**, click **Publish app** so it's "In production". (While
   it's in "Testing", only listed test users can sign in.) The dashboard only
   asks for name and email, so Google doesn't need to review it.
4. Under **Clients** > **Create client**: type **Web application**, name
   `RJ Tide Employee Dashboard`, and under **Authorized redirect URIs** add
   `https://rjtide.com/dashboard/auth-callback.php` (exactly this; the same
   address as Microsoft's). Click **Create**.
5. Copy the **Client ID** (ends in `.apps.googleusercontent.com`) and the
   **Client secret**.

**3. Add the values to `includes/secrets.php` on the server first** (via FTP or
the hosting file manager, it's never uploaded by the deploy), before deploying,
so the sign-in page is never live half set up. See
[includes/secrets.example.php](includes/secrets.example.php) for the exact lines:
`MS_TENANT_ID`, `MS_CLIENT_ID`, `MS_CLIENT_SECRET` for Microsoft, and
`GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET` for Google.

Also add `DASHBOARD_ENCRYPTION_KEY`, which encrypts direct deposit bank numbers
and uploaded documents.
Make one by running this once on your computer and pasting the result between
the quotes (treat it like a password; don't email it or put it anywhere else):

```
php -r "echo base64_encode(random_bytes(32)), PHP_EOL;"
```

Keep the same key from then on: if it ever changes, direct deposit requests
still waiting for review and every uploaded document can't be read anymore, so
HR would reject the requests and employees would have to upload their documents
again.

**4. Deploy:** merge the dashboard work into `master` and push. The deploy
only runs for `master`.

**5. Run the setup check:** open **https://rjtide.com/dashboard/setup-check.php**.
It checks the PHP version (8.1+ needed), database support, write permission
for `uploads/dashboard/`, the Microsoft and Google settings, that the server
can reach both, and that uploads up to 10MB are allowed, each with how to fix it. It shows pass/fail only, never secrets.
If SQLite isn't available, either ask HostPapa to enable `pdo_sqlite`, or
create a MySQL database in the control panel and fill in the three
`DASHBOARD_DB_...` lines in `secrets.php`.

**6. First sign-in:** sign in at https://rjtide.com/dashboard/ with Microsoft
as one of the `DASHBOARD_ADMIN_EMAILS` accounts, then have others sign in, set
their roles, and approve Google sign-ins on the Users page.

The dashboard always runs at `SITE_URL` (https://rjtide.com, set in
[includes/config.php](includes/config.php)): visitors arriving at
www.rjtide.com are sent there first, since Microsoft and Google only return
people to the one registered address. If the site's main address ever changes,
update `SITE_URL` and the redirect address in both Entra and Google Cloud.

### Testing the dashboard on your own computer

1. Make sure PHP's SQLite support is on: in the `php.ini` file shown by
   `php --ini`, the line `extension=pdo_sqlite` must not start with `;`.
2. In your **local** `includes/secrets.php` (never the server's), add:
   ```php
   define('DASHBOARD_LOCAL_TESTING', true);
   ```
   To try direct deposit requests too, also add a `DASHBOARD_ENCRYPTION_KEY`
   made with the command in setup step 3 (use a different key than the server's).
3. Run `php -S localhost:8000` and open http://localhost:8000/dashboard/, then
   click **Local test sign-in**.

On the **Local Testing** page (also a tab once signed in) you can sign in as
anyone, as a Microsoft-style account (mcross@rjtide.com is an Admin, anyone else
starts as an Employee) or a Google-style one (waits for approval), and switch
between everyone you've created with one click, e.g. an employee sending a
request and an HR person reviewing it. **No real emails are sent**: every email
the dashboard would send is listed at the bottom of that page instead.

This only works with that setting on, on PHP's preview server, from your own
computer, so it can never be switched on for the live site, and the deploy never
uploads the Local Testing page. Your test data lives in `uploads/dashboard/` on
your computer; delete that folder to start fresh.

## Dark mode

The site follows each visitor's own device setting: if their phone or computer
is set to dark mode, every page (and the Employee Dashboard) shows dark colours
automatically. A sun/moon button at the top of every page (right of the Contact
button, or next to the menu button on phones) lets visitors pick light or dark
themselves.

- **The button:** pressing it switches the page at once and saves the choice in
  a small cookie called `theme` for a year, so every page opens that way.
  Picking the same mode as the device deletes the cookie, so the site goes back
  to following the device. The code is the "Light/dark switch" part of
  [assets/js/main.js](assets/js/main.js); PHP reads the cookie with
  `site_theme()` in [includes/config.php](includes/config.php), so pages arrive
  in the right colours with no flash. The Privacy Policy mentions this cookie.
  The "are you human?" check on the forms follows the choice too.
- **Colours:** the dark-mode colours are right below the main colour list at the
  top of [assets/css/style.css](assets/css/style.css), and that list appears
  **twice**: once for "the device is dark" and once for "the visitor pressed
  dark". Keep both copies identical: when you change a dark colour, change it
  in both places. Only backgrounds, text, borders and the green/yellow/red
  message colours change; the red buttons, navy banners, footer and photo
  overlays look the same in both modes.
- **Logo:** dark mode shows `assets/img/logo-192-dark.webp`, a copy of the logo
  with the black lettering turned white (the red stays red). Both places the
  logo appears (the header and the About page) print it with `theme_logo()` in
  [includes/header.php](includes/header.php), which picks the right copy and
  lets the button swap it. If the logo ever changes, remake both copies from
  `logo.png`: the normal one with the command in "Swap out a photo or logo"
  above, and the dark one with:

      ffmpeg -i assets\img\logo.png -vf "format=rgba,geq=r='if(lt(max(max(r(X,Y),g(X,Y)),b(X,Y))-min(min(r(X,Y),g(X,Y)),b(X,Y)),60),255,r(X,Y))':g='if(lt(max(max(r(X,Y),g(X,Y)),b(X,Y))-min(min(r(X,Y),g(X,Y)),b(X,Y)),60),255,g(X,Y))':b='if(lt(max(max(r(X,Y),g(X,Y)),b(X,Y))-min(min(r(X,Y),g(X,Y)),b(X,Y)),60),255,b(X,Y))':a='alpha(X,Y)',scale=470:192:flags=lanczos" -c:v libwebp -quality 50 -compression_level 6 assets\img\logo-192-dark.webp

  It turns every grey or black pixel white and leaves coloured ones alone, so it
  suits a logo whose dark parts are black or grey. If a new logo doesn't come out
  right, the fallback is to show the normal logo on a small white rounded panel
  in dark mode (a few lines of CSS) instead.
- **Logos with dark lettering** (the Associations strip) sit on a small white
  panel in dark mode so they stay readable; the vendor logo boxes stay white.
- **To preview:** press the sun/moon button. To check the "follow the device"
  behaviour, press it until it matches your computer's setting (that clears the
  saved choice), then switch your computer between light and dark (Windows:
  Settings > Personalization > Colors > Choose your mode) and reload the page.

## Contact and job application forms

[contact.php](contact.php) and [employment.php](employment.php) send their
submissions by email through [Brevo](https://www.brevo.com/), handled by
[contact-handler.php](contact-handler.php) and [apply-handler.php](apply-handler.php).

- **Contact form:** name, message, and an email address **or** phone number
  (at least one) are required. Emails are routed by the "I'm interested in"
  boxes: Agricultural and Concrete go to their department, anything else to the
  default inbox (the `CONTACT_EMAIL_...` settings in `config.php`). The
  "Get In Touch" buttons on the service pages open this form with that box
  already ticked (`contact.php?interest=Concrete`, and so on, using the names in
  `CONTACT_INTERESTS`). If a message goes to more than one department, it counts
  as sent as long as at least one of them got it.
- **Job applications:** emailed to `CAREERS_EMAIL` with the applicant's resume
  (if they uploaded one) and a printable PDF of the application attached. A
  backup copy of each resume stays in `uploads/resumes/`. Resumes must be PDF or
  Word, 5MB max; the browser warns as soon as a wrong file is picked. The limit
  is `RESUME_MAX_BYTES` in `includes/config.php`; the form's wording, the browser
  check and `apply-handler.php` all follow it, and it drops lower by itself if
  the server's PHP limits are lower. "Apply Now" on a job posting opens this form
  with that job already picked in the list.
- **If an email can't be sent** (Brevo is down, or the key, or the whole `includes/secrets.php`, is missing), the visitor
  is told it was saved and asked to call, and the full message or application is
  saved as a text file in `uploads/unsent/` on the server, with who it was for
  at the top. Nobody is alerted, so look in that folder if email has had trouble,
  and delete each file once dealt with. If even saving fails, the visitor is told
  to call or try again. The folder is blocked from the web and never deployed.
- **Answers kept after an error:** if a form is sent back with a problem (a missing
  human check, say), the visitor's answers are filled back in from their browser tab
  (`sessionStorage`, in `assets/js/main.js`), and removed once the form is sent or the
  tab is closed. A resume has to be attached again, and the "I certify" box
  ticked again.
- **Send buttons:** once pressed, the button greys out and says "Sending…" so a
  visitor can't send twice. Any form button with `data-sending` does this
  (handled in `assets/js/main.js`).
- **Required fields:** marked with a red `*` after the field name
  (`<span class="required-mark" aria-hidden="true">*</span>`), with a "* Required"
  note at the top of each form. To make another field required, add `required`
  to its input and the star to its label. A field turns red only after the
  visitor has tried it and left it wrong (or pressed Send with it empty).
- **Spam protection, two layers on both forms** (both in [includes/turnstile.php](includes/turnstile.php)):
  - a hidden "honeypot" field that bots fill in and people never see;
  - a [Cloudflare Turnstile](https://www.cloudflare.com/products/turnstile/)
    "Verify you are human" box above the submit button
    ([includes/turnstile.php](includes/turnstile.php)). Most visitors just see a
    checkmark, no picture puzzles. The browser won't submit until it's done (pressing Send too early shows a
    message under the check), and
    the server double-checks with Cloudflare before anything is emailed or saved.

### Email and human-check setup

The keys live in `includes/secrets.php`, which is never committed or uploaded by
the deploy. Create it on your computer **and** on the live server (via FTP or
the hosting file manager) by copying
[includes/secrets.example.php](includes/secrets.example.php) and filling in:

| Setting | Where to get it | If left blank |
|---|---|---|
| `BREVO_API_KEY` | Brevo dashboard > **SMTP & API** > **API Keys** | form emails aren't sent; each one is saved in `uploads/unsent/` and the visitor is asked to call |
| `TURNSTILE_SITE_KEY`, `TURNSTILE_SECRET_KEY` | Cloudflare dashboard > **Turnstile** > your widget | the human check is switched off, the forms still work |

If `includes/secrets.php` is missing altogether, the forms behave as if every key were left blank.

Turnstile only works on the hostnames listed on the widget in Cloudflare. To test
it on your own computer, add `localhost` there; otherwise test on the live site.

## Printable application PDF

Every job application email to HR has a PDF attached, laid out like a paper
application (boxed fields, checkboxes, signature block, and a "For Office Use
Only" box), so it can be printed and filed. The email body still has the same
information as plain text.

- The layout is regular HTML and CSS inside
  [includes/application-pdf.php](includes/application-pdf.php). The checkbox
  options come from the same `APPLICATION_...` lists in `config.php` as the
  online form, so adding a checkbox there adds it to the PDF too.
- If the PDF ever fails to generate, the email still goes out without it and
  the reason is written to the server's PHP error log, so no application is lost.
- The PDF is made by the free [dompdf](https://github.com/dompdf/dompdf) library
  in `includes/vendor/`. It's committed to this repo on purpose, the FTP deploy
  just copies files and has no install step. To update it, download
  [composer.phar](https://getcomposer.org/download/) and run
  `php -d extension=zip composer.phar update --working-dir=includes`, then
  commit the changed `includes/vendor/` files.

## Adding a new photo

Photos are shown at a fixed size everywhere on the site (hero banners,
gallery boxes, showcase grids), so a phone or camera's full-resolution
original, often several megabytes, is far larger than what actually gets
displayed. Put the original in the matching [originals/](originals/) subfolder
(e.g. `originals/concrete/`), then shrink it and save the copy into
`assets/img/<folder>/web/` (e.g. `assets/img/concrete/web/`) and point the
page at that `web/` copy. Don't commit originals into `assets/img/`, anything
there gets uploaded to the live site.

Site photos are saved as **WebP**, which is about 30% smaller than JPG at
the same quality. Make the `web/` copy with [ffmpeg](https://ffmpeg.org/)
(`winget install Gyan.FFmpeg`), from the project folder:

```
ffmpeg -i originals\<folder>\<name>.jpg -vf "scale='min(1600,iw)':'min(1600,ih)':force_original_aspect_ratio=decrease" -c:v libwebp -quality 80 -compression_level 6 assets\img\<folder>\web\<name>.webp
```

That shrinks it to 1600px at most on its longest side, usually a 90%+ size
reduction with no visible quality loss at the sizes photos display on the
site. If a phone photo comes out sideways, add `transpose=1,` (90° clockwise)
or `transpose=2,` (90° counter-clockwise) at the start of the part in quotes
after `-vf`.

### Thumbnail copies

Photos shown in small boxes (the Projects page cards and the photo grids on
the Agricultural, Industrial Maintenance and Concrete pages) use a smaller copy named
`<name>-thumb.webp`, 800px wide, saved next to the `web/` copy, so visitors
don't download a full-size photo for a small box. Clicking a photo in a grid
still opens the full-size copy (the page names it in `data-full`). Make the
thumbnail from the `web/` copy, so it has exactly the same crop:

```
ffmpeg -i assets\img\<folder>\web\<name>.webp -map_metadata -1 -vf "scale=800:-1" -c:v libwebp -quality 80 -compression_level 6 assets\img\<folder>\web\<name>-thumb.webp
```

Then put its size on the picture's `<img>` as `width="800" height="..."`
(`ffprobe -v error -show_entries stream=width,height -of csv=p=0 <file>` prints it).

### Banner photos

A photo behind a page banner (the home page hero, the title bar on inner
pages, the dark "safety" section) is loaded as a real image by
`banner_photo()` in [includes/header.php](includes/header.php), which is what
makes the page load fast. It needs two extra copies next to the normal one:
a tall crop for phones and a wide crop for everything else. Run both from the
project folder:

```
ffmpeg -i originals\<folder>\<name>.jpg -map_metadata -1 -vf "scale=850:878:force_original_aspect_ratio=increase,crop=850:878" -c:v libwebp -quality 60 -compression_level 6 assets\img\<folder>\web\<name>-phone.webp
ffmpeg -i originals\<folder>\<name>.jpg -map_metadata -1 -vf "scale=1600:740:force_original_aspect_ratio=increase,crop=1600:740" -c:v libwebp -quality 60 -compression_level 6 assets\img\<folder>\web\<name>-wide.webp
```

Then use `page_hero('Title', '<folder>/web/<name>.webp')` as usual, it finds
the two copies by name. If either copy is missing, the banner shows as a
plain dark bar with no photo, so check the page after adding one. Keep the
phone copy under about 90 KB and the wide one under about 130 KB (lower
`-quality` if it's bigger).

[assets/img/share.jpg](assets/img/share.jpg) is the exception: it's the
1200×630 picture shown in link previews when the site is shared, and stays a
JPG because some apps' previews don't support WebP.

**Videos** work the same way: original in `originals/`, a compressed copy in
`assets/img/<folder>/web/`. Shrink it with [ffmpeg](https://ffmpeg.org/)
(`winget install Gyan.FFmpeg`); this is what the millwright timelapse uses
(no sound, 960px wide, about 4.5MB for a minute of video):

```
ffmpeg -i originals\<folder>\<name>.mp4 -an -vf scale=960:-2 -c:v libx264 -preset slow -crf 30 -pix_fmt yuv420p -movflags +faststart assets\img\<folder>\web\<name>.mp4
```

On the page, give the `<video>` tag `muted playsinline preload="none"
data-play-when-visible` (not `autoplay`): it then downloads nothing until the
visitor scrolls to it, and plays when it's on screen.