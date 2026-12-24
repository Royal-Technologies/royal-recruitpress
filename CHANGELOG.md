# Changelog

## [26.12.24] - 2026-12-24
### Improved
- Updated About page to use the centralized Royal Hub Showcase client with 24h caching, offline fallback, live stats (`26+` plugins, `13+` Laravel suites), promo banner support, and updated brand hero layout.

All notable changes to **Royal RecruitPress** will be documented in this file.

The format follows [Keep a Changelog](https://keepachangelog.com/en/1.0.0/), using the Royal Technologies date-based version scheme (`YY.MM.DD` / `YY.MM.DD.N`).

## [26.12.01.1] - 2026-12-01
### Improved
- **About Tab UI (`admin/views/view-settings-tab-about.php`, `admin/assets/css/admin-style.css`):** Redesigned the Settings &rarr; About screen with a branded hero header, plugin icon, version/free/GPL badges, quick stats, feature grid, Royal Technologies company card, and 4 color-coded contact cards (`D - 408, Housing Estate, Kushtia -7000`, `info@royaltechbd.com`, `https://www.royaltechbd.com`, `01552333272`).
- **GitHub README (`README.md`):** Updated with a centered banner + icon header, shields.io badges, capability matrix table, plugin file tree, and a styled Developer & Contact section.
- **Settings UX (`admin/views/view-settings.php`, `admin/assets/js/admin-settings-save.js`):** Sanitized the `tab` query parameter and automatically hid the Save Settings button on informational tabs (`About` and `Shortcodes`).

## [26.12.01] - 2026-12-01
### Added
- **100% Free & Open-Source Release:** Removed domain license validation, lock screen menu gating, and `royal_job_post` CPT license restrictions so all features work out of the box.
- **GitHub Auto-Updater (`includes/updater.php`, `royal-recruitpress.json`):** Integrated WordPress native plugin update detection, auto-update toggle support, GitHub Releases fallback checks, "View Details" modal metadata, extracted folder normalization, and a manual "Check for Updates" link on the Plugins list screen pointing to `https://github.com/Royal-Technologies/royal-recruitpress`.
- **Plugin Branding Assets (`assets/images/`):** Created `royal-recruitpress-icon-128x128.png`, `royal-recruitpress-icon-256x256.png`, `royal-recruitpress-772x250.jpg`, and `royal-recruitpress-1544x500.jpg`.
- **GitHub Actions Release Workflow (`.github/workflows/release.yml`):** Automated WordPress-structured `royal-recruitpress.zip` build and GitHub Release publishing on push to `main` or `v*` tags.
- **Documentation & Repository Metadata (`README.md`, `readme.txt`, `CHANGELOG.md`):** Added repository documentation, WordPress plugin readme, and structured release changelog.

### Improved
- **Plugin Headers & About Tab (`royal-recruitpress.php`, `admin/views/view-settings-tab-about.php`):** Added `Update URI`, bumped plugin version to `26.12.01`, added `init` text domain loading, added direct `ABSPATH` guards, translated inline source comments to English, and surfaced plugin version, license, and GitHub repository info in Settings &rarr; About.

## [25.11.21] - 2025-11-21
### Added
- Initial release of **Royal RecruitPress** with `royal_job_post` custom post type and application deadline meta box, `[rrp_application_form]` shortcode, dynamic field/section toggles, photo crop and document uploads, 4 Dompdf resume templates, DataTables dashboard & applicant status manager, and automated admin/applicant email notifications.
