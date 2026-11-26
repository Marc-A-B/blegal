# bLEGAL Law Firm website: facelift

A modernised version of **https://blegal.me**. It is a facelift, not a new site:

- **Same URLs** (`index.php`, `about.php`, `team.php`, `services.php`, `contact.php`, with `?l=1` still supported).
- **Same content** (text carried over, with only typos corrected; see `docs/07-CONTENT-CHANGES.md`).
- **Same brand** (logo, brand blue `#0068a6`, Oswald).
- **Same hosting model** (plain PHP, no database, no build step).

What changes: a premium, responsive design; consultation and enquiry funnels; individual lawyer profiles; Careers and Legal pages; and full SEO, accessibility, performance and security improvements.

| | Before | After |
|---|---|---|
| Search engines | `noindex` on every page | Indexable, unique titles and descriptions, JSON-LD, sitemap |
| Homepage (mobile) | 34 requests · ~1.45 MB | 11 requests · ~0.37 MB |
| JavaScript | jQuery 1.9.1 (known CVEs) + 5 plugins, render-blocking | 3 KB vanilla JS, deferred |
| Mobile | Hero and banners hidden | Full experience, mobile-first |
| Enquiries | No form | Secure consultation form, pre-filled from context |
| Accessibility | No `lang`, empty alts, dead `#` links | Automated axe-core audit: 0 violations (WCAG 2.1 AA rules) on all pages |

## Repository structure
```
blegal-facelift/
├── site/                      ← DOCUMENT ROOT: upload the contents of this folder
│   ├── index.php  about.php  team.php  lawyer.php  services.php
│   ├── contact.php  careers.php  legal.php  404.php
│   ├── .htaccess  robots.txt  sitemap.xml  favicon.ico
│   ├── app/                   ← never served (403 by .htaccess)
│   │   ├── bootstrap.php      language (?l=), security headers
│   │   ├── config.php         settings (override with config.local.php)
│   │   ├── helpers.php        escaping, URLs, <picture>, JSON-LD
│   │   ├── contact-form.php   CSRF, honeypot, validation, mail()
│   │   ├── content/en.php     ← ALL SITE TEXT lives here
│   │   └── partials/          header, footer, page-hero, cta
│   └── assets/
│       ├── css/site.css       design system + components
│       ├── js/site.js         menu, map facade, TOC highlight
│       ├── fonts/             self-hosted WOFF2 (Inter, Cormorant Garamond, Oswald)
│       └── img/               generated WebP + JPEG renditions
├── source-assets/img/         original images from blegal.me (not deployed)
├── tools/optimize_images.py   regenerates site/assets/img/
├── docs/                      audit, strategy, sitemap, UX, wireframes, design system, content log, deployment, mockups
└── .github/workflows/ci.yml   PHP lint + page smoke test
```

## Documentation
1. [Audit of the current site](docs/01-AUDIT.md)
2. [Redesign strategy](docs/02-STRATEGY.md)
3. [Sitemap](docs/03-SITEMAP.md)
4. [UX/UI recommendations](docs/04-UX-RECOMMENDATIONS.md)
5. [Wireframe descriptions](docs/05-WIREFRAMES.md) · [page mockups](docs/mockups/)
6. [Design system: colours, typography, components](docs/06-DESIGN-SYSTEM.md)
7. [Content changes log (for partner approval)](docs/07-CONTENT-CHANGES.md)
8. [Deployment instructions](docs/08-DEPLOYMENT.md)

## Quick start (local preview)
```bash
cd site
printf "<?php return ['base_url'=>'http://localhost:8080','force_https'=>false,'debug'=>true];" > app/config.local.php
php -S localhost:8080
```
