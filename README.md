<div align="center">

<img src="assets/images/royal-recruitpress-772x250.jpg" alt="Royal RecruitPress Banner" width="772" />

<br />

<img src="assets/images/royal-recruitpress-icon-128x128.png" alt="Royal RecruitPress Icon" width="76" />

# Royal RecruitPress

**100% Free & Open-Source Recruitment, Job Board, Application Form & PDF CV System for WordPress**

[![Version](https://img.shields.io/badge/version-26.12.01.1-2563eb.svg?style=flat-square)](https://github.com/Royal-Technologies/royal-recruitpress/releases)
[![Price](https://img.shields.io/badge/Price-100%25%20Free%20%26%20Open%20Source-16a34a.svg?style=flat-square)](#license--pricing)
[![License](https://img.shields.io/badge/License-GPL--2.0%2B-15803d.svg?style=flat-square)](https://www.gnu.org/licenses/gpl-2.0.html)
[![WordPress](https://img.shields.io/badge/WordPress-5.8%2B-21759b.svg?style=flat-square)](#requirements)
[![PHP](https://img.shields.io/badge/PHP-7.4%2B-777bb4.svg?style=flat-square)](#requirements)
[![Auto-Updates](https://img.shields.io/badge/Auto--Updates-GitHub%20Supported-059669.svg?style=flat-square)](#automatic-updates)

[Features](#-key-features) • [Installation](#-installation) • [Quick Setup](#-quick-setup) • [Automatic Updates](#-automatic-updates) • [Developer & Contact](#-developer--contact)

</div>

---

> [!NOTE]
> **100% Free & Open Source Forever** — There are **no paid subscriptions, no license keys, no locked Pro features, and no limits**. Job postings, `[rrp_application_form]`, Dompdf resume generation across all 4 templates, applicant analytics, and GitHub auto-updates are completely free under **GPLv2+**.

---

## 📋 Overview

**Royal RecruitPress** is a complete WordPress recruitment and applicant tracking plugin developed by **[Royal Technologies](https://www.royaltechbd.com)**. It empowers businesses, educational institutions, agencies, and organizations to publish job vacancies with automatic expiry dates, collect structured multi-section candidate applications, generate print-ready PDF resumes, and manage hiring stages directly from WordPress Admin.

---

## ✨ Key Features

| Module | Capabilities |
| :--- | :--- |
| **Job Posts (`royal_job_post`)** | Publish openings with an **Application Deadline** meta box that automatically filters out expired jobs on the public form. |
| **Dynamic Application Form** | Embed `[rrp_application_form]` anywhere and toggle **Show** / **Required** states for individual fields and multi-entry sections. |
| **Repeatable Candidate History** | Structured relational storage for **Education**, **Employment History**, **Training**, **Certifications**, and **References**. |
| **Photo Crop & File Uploads** | Live `200x200` applicant photo preview & auto-resizing plus CV/Resume and supporting document uploads with configurable MB limits. |
| **4 PDF Resume Templates** | Built-in **Dompdf** engine with 4 Classic and Modern layouts (`Full` & `Conditional`) for HR email attachments and on-demand PDF export. |
| **Recruitment Dashboard** | Track **Total Job Posts**, **Active Jobs**, **Total Applications**, **Interviewed** candidates, and DataTables per-job statistics. |
| **Hiring Pipeline & Emails** | Update statuses (`Applied`, `Interview`, `Shortlisted`, `Hired`, `Rejected`) and send customized confirmation emails (`{{FULLNAME}}`, `{COMPANYNAME}`). |
| **GitHub Auto-Updates** | Native WordPress plugin update checks, **View Details** changelog modal, **Check for Updates** link, and **Automatic Updates** support. |

---

## 💻 Requirements

- **WordPress:** `5.8` or higher
- **PHP:** `7.4` or higher
- **Bundled Libraries:** Dompdf (`vendor/`), DataTables, Chart.js, SweetAlert2, Select2 (included out of the box)

---

## 📦 Installation

### Method 1: Upload via WordPress Admin (Recommended)
1. Download `royal-recruitpress.zip` from [GitHub Releases](https://github.com/Royal-Technologies/royal-recruitpress/releases).
2. In your WordPress Admin panel, go to **Plugins &rarr; Add New &rarr; Upload Plugin**.
3. Select `royal-recruitpress.zip`, click **Install Now**, and then click **Activate Plugin**.

### Method 2: Git Clone
```bash
cd wp-content/plugins/
git clone https://github.com/Royal-Technologies/royal-recruitpress.git
```

---

## ⚙️ Quick Setup

1. Navigate to **Royal RecruitPress &rarr; Settings** in WordPress Admin.
2. Under **General**, choose your preferred PDF Resume Template (`Template 1–4`) and customize the applicant confirmation email template.
3. Under **Company**, configure your menu label, company name, logo, email, phone, and address.
4. Under **Application Form**, toggle field/section visibility and required rules, set the upload limit (MB), HR recipient email, and redirect URL.
5. Create job posts under **Royal RecruitPress &rarr; Job Posts** and embed `[rrp_application_form]` on any page or post.

---

## 🔄 Automatic Updates

Royal RecruitPress connects directly to this public GitHub repository (`https://github.com/Royal-Technologies/royal-recruitpress`):
- WordPress automatically checks `royal-recruitpress.json` and GitHub Releases for new versions.
- When a new release is published, an update banner appears under **Plugins &rarr; Installed Plugins** with full release notes in **View Details** and a manual **Check for Updates** link.
- You can enable WordPress **Automatic Updates** to keep the plugin updated seamlessly.

---

## 🗂️ Plugin Structure

```text
royal-recruitpress/
├── royal-recruitpress.php             # Main plugin bootstrap & GitHub updater init
├── royal-recruitpress.json            # WordPress auto-update manifest metadata
├── .github/workflows/release.yml      # Automated GitHub Release zip builder
├── admin/                             # Admin controller, styles, JS, and settings views
├── assets/images/                     # Plugin icons (128/256) and banners (772/1544)
├── includes/                          # Core classes, CPTs, PDF generator, DB activator & updater
├── lib/                               # Bundled frontend libraries (DataTables, SweetAlert2, Chart.js)
├── public/                            # Shortcode form template, CSS, JS, and AJAX submission
├── templates/                         # 4 Classic & Modern Dompdf resume templates
└── vendor/                            # Composer dependencies (Dompdf)
```

---

## 🏢 Developer & Contact

<div align="center">

<h3>Royal Technologies</h3>
<p><em>Professional Web Development, WordPress Plugins &amp; Software Solutions</em></p>

<table>
  <tr>
    <th align="left">🏢 Organization</th>
    <td align="left"><strong>Royal Technologies</strong></td>
  </tr>
  <tr>
    <th align="left">📍 Address</th>
    <td align="left">D - 408, Housing Estate, Kushtia -7000</td>
  </tr>
  <tr>
    <th align="left">📧 Email</th>
    <td align="left"><a href="mailto:info@royaltechbd.com">info@royaltechbd.com</a></td>
  </tr>
  <tr>
    <th align="left">🌐 Website</th>
    <td align="left"><a href="https://www.royaltechbd.com">https://www.royaltechbd.com</a></td>
  </tr>
  <tr>
    <th align="left">📱 Phone</th>
    <td align="left"><a href="tel:01552333272">01552333272</a></td>
  </tr>
  <tr>
    <th align="left">💻 GitHub</th>
    <td align="left"><a href="https://github.com/Royal-Technologies/royal-recruitpress">Royal-Technologies/royal-recruitpress</a></td>
  </tr>
</table>

<br />

<a href="https://www.royaltechbd.com"><img src="https://img.shields.io/badge/Website-royaltechbd.com-2563eb?style=for-the-badge&logo=google-chrome&logoColor=white" alt="Website"></a>
<a href="mailto:info@royaltechbd.com"><img src="https://img.shields.io/badge/Email-info%40royaltechbd.com-059669?style=for-the-badge&logo=gmail&logoColor=white" alt="Email"></a>
<a href="tel:01552333272"><img src="https://img.shields.io/badge/Phone-01552333272-d97706?style=for-the-badge" alt="Phone"></a>

</div>

---

## 📄 License & Pricing

- **Price:** 100% FREE (No subscriptions, no license keys, no premium unlocks)
- **License:** [GPLv2 or later](https://www.gnu.org/licenses/gpl-2.0.html)
- **Developer:** [Royal Technologies](https://www.royaltechbd.com)

<div align="center">

Made with ❤️ by [**Royal Technologies**](https://www.royaltechbd.com)<br />
D - 408, Housing Estate, Kushtia -7000 • [info@royaltechbd.com](mailto:info@royaltechbd.com) • [01552333272](tel:01552333272)

</div>
