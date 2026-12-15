# FORGE — Digital Product Studio

**Ideas deserve to become real.**

FORGE is an independent portfolio project: a custom WordPress digital product studio website built with a bespoke theme and a companion functionality plugin. It explores how a modern product studio can present selected work, explain its capabilities, and receive structured project enquiries.

> **Project type:** Independent portfolio / demonstration project
> **Author:** Sebastien Chevalier
> **Version:** 1.0.0
> **Status:** Portfolio demonstration

---

## Visual preview

### Homepage

The homepage introduces FORGE through an editorial layout, a restrained cream-and-sage palette, oversized typography, and a distinctive orbital identity.

![FORGE homepage](docs/screenshots/01-forge-homepage.webp)

### Selected work

The project archive brings the work together with category filters and a searchable project collection.

![FORGE project archive](docs/screenshots/02-project-archive.webp)

### Featured case study: Relaybox

The Relaybox page demonstrates how an individual project is presented within FORGE, including its product positioning and interface imagery. Relaybox is a separate webhook inspection and event-management application; this image shows its case-study presentation inside the FORGE website.

![FORGE Relaybox case study](docs/screenshots/03-relaybox-case-study.png)

### Contact experience

The contact page uses a structured enquiry form to collect project information, including service requirements and estimated budget.

![FORGE contact page](docs/screenshots/04-forge-contact.webp)

---

## Overview

FORGE is built as two independent WordPress components:

- **FORGE Studio** — a custom theme responsible for the website's presentation and templates.
- **FORGE Core** — a companion plugin responsible for custom content structures and enquiry functionality.

Keeping presentation and core functionality separate makes the project easier to maintain and demonstrates a practical WordPress architecture.

## Features

### FORGE Studio theme

- Bespoke digital product studio design.
- Responsive layouts for desktop and mobile.
- Custom homepage, project archive, and individual project templates.
- Navigation, footer, and reusable site components.
- Project search and category filtering.
- Accessibility-conscious interactions, visible focus states, and reduced-motion support.

### FORGE Core plugin

- Custom `forge_project` post type.
- Project-category taxonomy.
- Structured project metadata, including type, year, role, status, technologies, and project links.
- Private `forge_lead` post type for contact enquiries.
- `[forge_contact_form]` shortcode.
- Form validation, nonce verification, honeypot field, input sanitization, and allowed project-type values.

### Enquiry workflow

The contact form collects project details and stores submissions in the WordPress administration area. Email notifications depend on the site's own mail configuration.

The repository does not include SMTP credentials or a configured mail-provider account. Configure your own mail delivery provider if email notifications are required.

## Technology

- WordPress
- PHP 8.0+
- HTML
- CSS
- JavaScript

## Repository structure

```text
forge-source/
├── forge-studio/
│   ├── assets/
│   │   ├── css/
│   │   ├── images/
│   │   └── js/
│   ├── archive-forge_project.php
│   ├── single-forge_project.php
│   ├── front-page.php
│   ├── functions.php
│   └── style.css
├── forge-core/
│   ├── includes/
│   └── forge-core.php
├── docs/
│   └── screenshots/
├── .gitignore
└── README.md
```

## Installation

### Requirements

- WordPress 6.5 or later
- PHP 8.0 or later
- A local or hosted WordPress installation

### Setup

1. Copy `forge-studio/` into `wp-content/themes/`.
2. Copy `forge-core/` into `wp-content/plugins/`.
3. In the WordPress dashboard, activate **FORGE Core** under Plugins.
4. Activate **FORGE Studio** under Appearance → Themes.
5. Configure your site's homepage and navigation.
6. Create project entries and assign project categories.
7. Add the contact form shortcode to the appropriate page:

   ```text
   [forge_contact_form]
   ```

8. Configure your own SMTP or mail delivery provider if you want enquiry email notifications.

## Featured project: Relaybox

Relaybox is a separate webhook inspection and event-management application featured as a FORGE portfolio case study. The FORGE repository includes supporting Relaybox interface screenshots and an architecture illustration under `forge-studio/assets/images/`.

The Relaybox images document that separate product; they are not screenshots of the FORGE WordPress interface.

## Security and configuration

This repository contains the theme and plugin source code only.

It does not include:

- WordPress database exports.
- `wp-config.php`.
- SMTP credentials or application passwords.
- Private API keys or tokens.
- WordPress uploads and local backups.

Configure credentials and environment-specific settings on your own installation. Review the code and configuration before deploying to production.

## Project scope and status

**Version 1.0.0 — Portfolio demonstration**

FORGE is an independent portfolio build, not a claim of a commissioned client deployment or a live commercial agency. Its purpose is to demonstrate custom WordPress engineering, product presentation, custom content architecture, and practical website functionality.

## Author

**Sebastien Chevalier**

Independent developer focused on digital products, web engineering, and AI-enabled workflows.
