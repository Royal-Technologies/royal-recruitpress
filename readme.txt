=== Royal RecruitPress ===
Contributors: royaltechbd, mehdiakram
Donate link: https://www.royaltechbd.com/
Tags: recruitment, job board, career, application form, resume pdf
Requires at least: 5.8
Tested up to: 6.7
Requires PHP: 7.4
Stable tag: 26.12.24
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Royal RecruitPress is a 100% free WordPress recruitment management plugin with job postings, customizable application forms, PDF CV generation, and applicant tracking.

== Description ==

**Royal RecruitPress** helps companies, schools, agencies, and organizations manage their entire WordPress hiring workflow without paid add-ons or license keys. Publish job openings with deadlines, embed a configurable multi-section job application form anywhere using `[rrp_application_form]`, generate printable PDF applicant dossiers via Dompdf, and track candidate statuses from one centralized dashboard.

### Key Features
* **100% Free & Open Source:** Full access to job postings, applicant database tables, PDF CV generation, and analytics with zero license restrictions.
* **Job Posts (`royal_job_post` CPT):** Publish job openings with an Application Deadline meta box that automatically filters out expired positions on the public application form.
* **Configurable Application Form (`[rrp_application_form]`):** Show/hide or require individual personal, family, contact, address, and preference fields plus repeatable sections (Education, Employment History, Training, Certifications, References).
* **Photo & Document Uploads:** Built-in 200x200 applicant photo cropping preview, CV/Resume upload, supporting document upload, and configurable file size limits.
* **4 PDF Resume Templates (Dompdf):** Automatically generates formatted PDF applications using 4 Classic and Modern templates and attaches them to admin notification emails or exports on demand from the Applications list.
* **Admin Dashboard & Applicant Pipeline:** Track Total Job Posts, Active Jobs, Total Applications, Interviewed count, and per-job statistics with DataTables search/sorting and status updates (`Applied`, `Interview`, `Shortlisted`, `Hired`, `Rejected`).
* **Automated Notifications:** Sends instant application PDF emails to HR/admin and customizable confirmation emails to applicants using `{{FULLNAME}}` and `{COMPANYNAME}` placeholders.
* **GitHub Auto-Updates:** Built-in WordPress updater connected to `Royal-Technologies/royal-recruitpress` for 1-click and automatic updates.

== Installation ==

1. Download `royal-recruitpress.zip` from [GitHub Releases](https://github.com/Royal-Technologies/royal-recruitpress/releases).
2. In WordPress Admin, go to **Plugins -> Add New -> Upload Plugin** and upload `royal-recruitpress.zip`.
3. Activate **Royal RecruitPress** from the **Plugins** screen.
4. Create job openings under **Royal RecruitPress -> Job Posts** and set optional application deadlines.
5. Configure company details, PDF template, email template, and form fields under **Royal RecruitPress -> Settings**.
6. Embed `[rrp_application_form]` on any page or post.

== Frequently Asked Questions ==

= Is Royal RecruitPress completely free? =

Yes. Royal RecruitPress is 100% free and open source under GPLv2 or later, with all features unlocked out of the box.

= How do I display the job application form? =

Add the shortcode `[rrp_application_form]` to any WordPress page or post.

= Does Royal RecruitPress support automatic updates? =

Yes. The built-in updater checks `https://github.com/Royal-Technologies/royal-recruitpress` for new releases and supports WordPress native automatic updates plus a manual "Check for Updates" link on the Plugins screen.

== Changelog ==

= 26.12.24 =
* Improvement: Updated About page to use the centralized Royal Hub Showcase client with 24h caching, offline fallback, live stats (26+ plugins, 13+ Laravel suites), promo banner support, and updated brand hero layout.

= 26.12.01.1 =
* Improvement: Redesigned the Settings -> About tab with a modern Royal Technologies hero header, feature grid, quick stats, and company contact cards (D - 408, Housing Estate, Kushtia -7000, info@royaltechbd.com, https://www.royaltechbd.com, 01552333272), plus a matching GitHub README.md layout.
* Tweak: Hid the Save Settings button on informational tabs (About and Shortcodes) and sanitized active tab input in admin/views/view-settings.php.

= 26.12.01 =
* Feature: Converted Royal RecruitPress into a 100% free and open-source plugin by removing license activation locks and gating across admin menus and the `royal_job_post` custom post type.
* Feature: Added native GitHub Releases auto-updater (`includes/updater.php` & `royal-recruitpress.json`) supporting WordPress automatic updates, manual "Check for Updates" action link, extracted folder normalization, and the "View Details" modal from `Royal-Technologies/royal-recruitpress`.
* Feature: Added custom plugin icon (`128x128`, `256x256`) and banner (`772x250`, `1544x500`) branding assets under `assets/images/` plus `.github/workflows/release.yml` for automated release zip packaging.
* Improvement: Added `Update URI` header, dynamic `RRP_PLUGIN_VERSION` fallback sync, `init` text domain loading, Settings About tab version/repository display, and created `readme.txt`, `CHANGELOG.md`, and `README.md`.

= 25.11.21 =
* Feature: Initial release with `royal_job_post` CPT & expiry date meta box, `[rrp_application_form]` shortcode, customizable form field visibility/required settings, repeatable sections, Dompdf PDF generation (4 templates), DataTables dashboard & applicant status workflow, and automated email notifications.
