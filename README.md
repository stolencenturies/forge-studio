# FORGE — Digital Product Studio

**From idea to working product.**

A custom WordPress digital product studio website built with a bespoke theme and companion functionality plugin. FORGE demonstrates product-focused web design, WordPress development, custom content architecture, and practical lead-generation workflows.
> **Project type:** Independent portfolio / demonstration project
> **Author:** Sebastien Chevalier
> **Version:** 1.0.0
---

## Overview

FORGE is a portfolio project exploring how a modern digital product studio could present its work, explain its services, and receive project enquiries.

The project is built with a custom WordPress theme and a separate functionality plugin. The separation keeps presentation and core site functionality independent.

## Repository structure

```text
forge-source/
├── forge-studio/
│   ├── assets/
│   ├── templates and theme files
│   └── style.css
├── forge-core/
│   ├── includes/
│   └── forge-core.php
├── .gitignore
└── README.md
```

- **`forge-studio/`** — Custom WordPress theme and presentation layer.
- **`forge-core/`** — Custom functionality plugin, content types, taxonomies, and enquiry handling.

## Features

### Custom WordPress experience

- Bespoke digital product studio theme.
- Responsive layouts for desktop and mobile.
- Custom project archive and individual case-study presentation.
- Navigation, footer, and reusable site components.
- Search and project-category filtering.
- Accessibility-conscious interactions and reduced-motion support.

### FORGE Core plugin

- Custom `forge_project` post type.
- Project-category taxonomy.
- Structured project metadata, including type, year, role, status, technologies, and project links.
- Private `forge_lead` post type for contact enquiries.
- `[forge_contact_form]` shortcode.
- Form validation, nonce verification, honeypot field, input sanitization, and allowed project-type values.

### Enquiry workflow

The contact form collects project details and stores submissions in the WordPress administration area. Email notifications depend on the site's own mail configuration.

The repository does not include SMTP credentials or a configured mail-provider account. Set up your own mail delivery provider when installing the project.

## Technology

- WordPress
- PHP 8.0+
- HTML
- CSS
- JavaScript

## Requirements

- WordPress 6.5 or later
- PHP 8.0 or later
- A local or hosted WordPress installation

## Installation

1. Copy `forge-studio/` into `wp-content/themes/`.
2. Copy `forge-core/` into `wp-content/plugins/`.
3. From the WordPress dashboard, activate **FORGE Core** under Plugins.
4. Activate **FORGE Studio** under Appearance → Themes.
5. Configure your site's homepage and navigation.
6. Create project entries and assign project categories.
7. Add the contact form shortcode to the appropriate page:

   ```text
   [forge_contact_form]
   ```

8. Configure your own SMTP or mail delivery provider if you want enquiry email notifications.

## Featured case study: Relaybox

Relaybox is a separate webhook inspection and event-management application featured as a FORGE portfolio case study. The screenshots below document that project; they are not screenshots of the FORGE WordPress interface.

### Relaybox screenshots

**Event inbox**

![Relaybox event inbox](forge-studio/assets/images/relaybox/01-event-inbox.png)

**Endpoint management**

![Relaybox endpoint management](forge-studio/assets/images/relaybox/02-endpoint-management.png)

**Event inspector**

![Relaybox event inspector](forge-studio/assets/images/relaybox/03-event-inspector.png)

**Activity timeline**

![Relaybox activity timeline](forge-studio/assets/images/relaybox/04-activity-timeline.png)

**API reference**

![Relaybox API reference](forge-studio/assets/images/relaybox/05-api-reference.png)

## Security and configuration

This repository contains the theme and plugin source code only.

It does not include:

- WordPress database exports.
- `wp-config.php`.
- SMTP credentials or application passwords.
- Private API keys or tokens.
- WordPress uploads and local backups.

Configure credentials and environment-specific settings on your own installation. Review the code and configuration before deploying to production.

## Project status

**Version 1.0.0 — Portfolio demonstration**

FORGE is an independent portfolio build, not a claim of a commissioned client deployment or a live commercial agency. Its purpose is to demonstrate custom WordPress engineering, product presentation, and practical website functionality.

## Author

**Sebastien Chevalier**

Independent developer focused on digital products, web engineering, and AI-enabled workflows.