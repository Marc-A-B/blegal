# A. Audit of the current website (blegal.me)

*Audit date: 26 November 2026. Method: the five public pages were downloaded and read in full (`index.php`, `about.php`, `team.php`, `services.php`, `contact.php`), along with the stylesheets and all images. The same browser tooling used for the redesign also measured load weight.*

## 1. What exists today

| Item | Current state |
|---|---|
| Platform | Hand-built PHP site by ITegrators, based on the "UNISTAR" HTML template. Uses Bootstrap 3, **jQuery 1.9.1 (2013)**, the Nivo Slider, a jQuery browser-rejection plugin and a black-and-white image plugin. |
| URL structure | `index.php?l=1`, `about.php?l=1`, `team.php?l=1`, `services.php?l=1`, `contact.php?l=1`. `l=1` is English, the only language. |
| Navigation | Home · About us · Our Team · Areas of Expertise · Contact · "EN" switch (one language only). |
| Branding | Folded-ribbon "b" logo with "LEGAL / LAW FIRM" (PNG, 167×75 px). Brand blue `#0068a6`, accent `#75c6e8`. Oswald + Arial. |
| Home | A 7-image slider whose captions carry the key messages, an "About the Firm" text, and a 3-column footer (Address / Registered Member / Partner in the Region). |
| About | One justified paragraph, plus "Who are our clients?" in four columns (Institutions, Services Industry, Retail, Art & Music). |
| Team | 5 lawyers, each with a photo, title and one bio paragraph. There is a commented-out "in Association with" block. |
| Expertise | 12 areas, each with a stock image and a short description. |
| Contact | A Google Maps iframe and a contact-info box. The banner says "Contact form", but **there is no form**. |

## 2. Strengths to keep

- **Strong, credible content.** It covers the firm's founding by Me. Andre Bassil, a precise location facing the Court of Justice in Jounieh, Beirut Bar registration for every member, MENA connections, and a clear client base.
- **Good real photography.** The building at dusk and at night, the library, the managing partner's office, team photos and professional portraits all build more trust than stock imagery.
- **A distinctive logo and brand blue.** Both are recognisable and should be kept.
- **A clear list of 12 practice areas**, each with its own description.

## 3. Weaknesses

### Design and brand
- The template look dates from around 2014: heavy slider, small boxed layout, stock-style icons, and justified text with inline `&emsp;` indents.
- Visual hierarchy is weak. The home page's main content is one text box, and key messages are hidden in slider captions that rotate away.
- Typography is inconsistent: Oswald everywhere for headings, Arial for body, and many inline `style=""` overrides.
- The logo exists only as a 167 px PNG, which is blurry on retina screens. There is no vector logo and no light version for dark backgrounds.

### Navigation and user journeys
- No primary call to action. "Contact us for info" is the only prompt, and **there is no way to book a consultation or send an enquiry online**.
- No paths for different audiences (individuals, corporate, international, institutions, job applicants).
- **No careers page.**
- No individual lawyer pages. Every bio sits inside a link to `#` (`<a href="#">`), so clicking a card does nothing.
- Practice-area cards also link to `#`.
- On the contact page the e-mail address links to `#` instead of `mailto:`.
- Phone numbers are not clickable (`tel:`) on mobile.

### Responsiveness
- The homepage slider and every page banner are **hidden on phones and small tablets** (`hidden-xs hidden-sm`), so mobile visitors lose the hero messages and imagery.
- The Bootstrap 3 grid is nested incorrectly on the expertise page (rows inside columns), which breaks the card layout at several widths.

### SEO
- **`<meta name="robots" content="noindex, follow">` is set on every page, so the site asks Google not to index it.** This is the single most damaging issue.
- Every page has the same `<title>bLEGAL</title>` and the same meta description ("B-Legal, Law firm. Powered by ITegrators").
- No canonical URLs, Open Graph tags, structured data (LegalService, Person), `sitemap.xml` or `robots.txt`.
- Headings are misused: an `<h2>` sits inside a `<p>` inside an `<a>`, and there is no `<h1>` on most pages.
- Images have empty `alt` attributes.

### Accessibility (WCAG 2.1)
- No `lang` attribute on `<html>`, no skip link, and no landmarks beyond the header and footer.
- All slider and portrait images have `alt=""`.
- Block content is nested inside anchors that point to `#`, so screen readers announce meaningless links.
- The slider auto-rotates without a pause control (WCAG 2.2.2).
- Body text is justified (WCAG 1.4.8 advises against it), with small grey-on-white text in places.

### Performance (Core Web Vitals)
- 34–39 requests per page. A mobile homepage load measured **1.45 MB**, mostly unoptimised slider JPEGs; the inner-page banners alone are 650–730 KB each.
- jQuery, Bootstrap JS and five plugins are loaded **render-blocking in the `<head>`**.
- Google Fonts are loaded over **`http://`** through a CSS `@import` (mixed content, render-blocking), alongside duplicate self-hosted Oswald files.
- No WebP/AVIF, no responsive `srcset`, no lazy loading, and the Google Maps iframe loads eagerly.

### Security
- **jQuery 1.9.1 has known XSS vulnerabilities** (CVE-2015-9251, CVE-2019-11358, CVE-2020-11022/11023).
- No Content-Security-Policy, HSTS, X-Content-Type-Options or Referrer-Policy headers were observed.
- The `?l=` parameter is passed to server code; its handling should be checked on the current server.

### Content
- Typos: "legal **advise**" → advice, "**Bankrupcy**" → Bankruptcy, "**None**-Governmental" → Non-Governmental, "as well qualified" → as well as qualified, "etc...".
- The "Educational Institutions" and "Non-Governmental Organizations" descriptions are near-identical.
- The NGO image's alt text reads "Schools & Convents & NGOs", and Wakf uses an image named `schools.jpg`.
- The name is spelled three ways: "bLEGAL", "B-Legal" and "bLegal".
- "Awesome negotiation skills" in the managing partner's bio is too informal for a law firm.
- The home page lists Mediation and Arbitration, International Law and Family Law, but these have no entry on the Areas of Expertise page.
- No legal notice, disclaimer or privacy notice, although the site processes enquiries.

## 4. Severity summary

| Priority | Issue |
|---|---|
| Critical | `noindex` on every page · no enquiry form · outdated jQuery with known vulnerabilities |
| High | Hero and banners hidden on mobile · same title on every page · no lawyer pages · dead `#` links · 1.4 MB mobile homepage |
| Medium | No careers page · no structured data · accessibility gaps · no legal or privacy notice |
| Low | Typos · inconsistent brand spelling · duplicated descriptions |
