# Royal RecruitPress

<p align="center">
  <img src="assets/images/royal-recruitpress-772x250.jpg" alt="Royal RecruitPress Banner" width="772">
</p>

<p align="center">
  <a href="https://github.com/Royal-Technologies/royal-recruitpress/releases"><img src="https://img.shields.io/badge/version-26.12.01-2563eb.svg" alt="Version"></a>
  <img src="https://img.shields.io/badge/Price-100%25%20Free%20%26%20Open%20Source-brightgreen.svg" alt="100% Free">
  <img src="https://img.shields.io/badge/license-GPL--2.0%2B-green.svg" alt="License">
  <img src="https://img.shields.io/badge/WordPress-5.8%2B-blue.svg" alt="WordPress">
  <img src="https://img.shields.io/badge/PHP-7.4%2B-purple.svg" alt="PHP">
  <img src="https://img.shields.io/badge/Auto--Updates-Supported-success.svg" alt="Auto-Updates">
</p>

---

## Overview

**Royal RecruitPress** is a 100% free, open-source WordPress recruitment and applicant tracking plugin developed by [Royal Technologies](https://www.royaltechbd.com). It enables organizations to publish job openings with deadlines, collect rich multi-section candidate applications via shortcode, generate styled PDF resumes with Dompdf, and manage hiring stages from an integrated WordPress admin dashboard.

---

## Key Features

- **Job Posts (`royal_job_post`):** Create job listings with an Application Deadline meta box that automatically hides expired positions on the public form.
- **Flexible Shortcode (`[rrp_application_form]`):** Embed a responsive AJAX job application form on any page with configurable field visibility and required rules.
- **Repeatable Candidate Sections:** Collect multi-entry Educational Qualifications, Employment History, Training, Certifications, and Professional References stored in dedicated relational tables.
- **Photo Cropping & Document Uploads:** Includes live 200x200 candidate photo preview/resizing plus CV/Resume and supporting document uploads with configurable MB limits.
- **4 PDF Resume Templates (Dompdf):** Choose between 4 Classic and Modern templates (`Full` or `Conditional`) for automatic HR email attachments and on-demand PDF generation from the Applications list.
- **Dashboard & Status Pipeline:** Track Total Job Posts, Active Jobs, Total Applications, Interviewed count, per-job DataTables breakdowns, and applicant statuses (`Applied`, `Interview`, `Shortlisted`, `Hired`, `Rejected`).
- **Automated Emails:** Dispatch application PDFs to HR and personalized HTML confirmation emails to applicants using `{{FULLNAME}}` and `{COMPANYNAME}` placeholders.
- **Native WordPress Auto-Updates:** Connects directly to `Royal-Technologies/royal-recruitpress` for 1-click updates and WordPress Automatic Updates.

---

## Installation

### From GitHub Releases (Recommended)
1. Download `royal-recruitpress.zip` from [GitHub Releases](https://github.com/Royal-Technologies/royal-recruitpress/releases).
2. In your WordPress Admin panel, go to **Plugins &rarr; Add New &rarr; Upload Plugin**.
3. Choose `royal-recruitpress.zip`, click **Install Now**, and then **Activate Plugin**.

### Via Git Clone
```bash
cd wp-content/plugins/
git clone https://github.com/Royal-Technologies/royal-recruitpress.git
```

---

## Quick Setup

1. Navigate to **Royal RecruitPress &rarr; Settings** in WordPress Admin.
2. Under **General**, choose your preferred PDF Application Template (`Template 1–4`) and customize the applicant email template.
3. Under **Company**, configure your software menu label, company name, logo, email, phone, and address.
4. Under **Application Form**, toggle which fields and multi-entry sections are visible or mandatory, set the upload size limit, submission email recipient, and success redirect URL.
5. Create job posts under **Royal RecruitPress &rarr; Job Posts** and embed `[rrp_application_form]` on your careers page.

---

## Automatic Updates

Royal RecruitPress connects directly to this public GitHub repository (`https://github.com/Royal-Technologies/royal-recruitpress`):
- WordPress automatically checks `royal-recruitpress.json` and GitHub Releases for new versions.
- When a new release is published, an update notice appears under **Plugins &rarr; Installed Plugins** with full changelog details in **View Details** and a manual **Check for Updates** link.
- You can enable WordPress **Automatic Updates** to keep the plugin updated seamlessly.

---

## License & Credits

- **License:** GPLv2 or later
- **Author:** [Royal Technologies](https://www.royaltechbd.com)
- **Repository:** [https://github.com/Royal-Technologies/royal-recruitpress](https://github.com/Royal-Technologies/royal-recruitpress)
