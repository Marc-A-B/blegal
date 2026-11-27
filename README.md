# bLEGAL Law Firm website: facelift

A modernised version of **https://blegal.me**. It is a facelift, not a new site: the firm's content, photographs, logo and brand blue are kept, and every old address (`index.php?l=1`, `about.php`, …) redirects to its new page.

**Everything is plain HTML.** Open **`START-HERE.html`** in your browser for the project overview, the documentation and the mockups, or open `site/index.html` to browse the website itself.

| Folder | Contents |
|---|---|
| `site/` | **The website.** Upload the contents of this folder to the server. Static `.html` pages, plus `send.php` for the contact form. |
| `docs/` | Audit, strategy, sitemap, UX recommendations, wireframes, design system, content changes, deployment guide and mockups, all as HTML pages (start at `docs/index.html`). |
| `source-assets/img/` | The original images from blegal.me (not deployed). |
| `tools/optimize_images.py` | Regenerates the optimised images in `site/assets/img/` (requires Pillow). |

| | Before | After |
|---|---|---|
| Search engines | `noindex` on every page | Indexable, unique titles and descriptions, structured data, sitemap |
| Homepage (mobile) | 34 requests · ~1.45 MB | 11 requests · ~0.37 MB |
| JavaScript | jQuery 1.9.1 (known CVEs) + 5 plugins | ~8 KB of plain JavaScript, deferred |
| Mobile | Hero and banners hidden | Full experience |
| Enquiries | No form | Consultation form, pre-filled from the link clicked |
| Accessibility | No `lang`, empty alts, dead `#` links | Automated axe-core audit: 0 violations (WCAG 2.1 AA rules) on all pages |

Deployment steps: `docs/08-DEPLOYMENT.html`.
