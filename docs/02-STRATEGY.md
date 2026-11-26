# B. Redesign strategy: a facelift, not a new site

## Guiding principle
**Keep everything that makes bLEGAL recognisable and credible; change how it is presented, delivered and found.**

| Kept exactly as it is | Changed |
|---|---|
| Logo, brand blue `#0068a6`, accent `#75c6e8`, Oswald as the heritage typeface | Layout, spacing, type pairing, imagery treatment |
| Every URL: `index.php`, `about.php`, `team.php`, `services.php`, `contact.php`, and the `?l=1` language parameter | Template code: Bootstrap 3, jQuery and the plugins are removed |
| The PHP hosting model: same server, same document root, no build step | Clean PHP structure: shared header and footer, one content file |
| All firm text: about, client lists, 12 practice areas, 5 lawyer bios, slider captions, footer statements | Typo fixes only. Every edit is listed in `07-CONTENT-CHANGES.md` |
| All the firm's own photographs | Converted to responsive WebP and JPEG, cropped and colour-graded with CSS overlays |
| Phone numbers, e-mail, address, Google Maps location | Made clickable (`tel:`, `mailto:`, directions) |

## Four strategic moves

1. **Surface the existing messages.** The seven slider captions held the firm's best lines, but they rotated away and were hidden on phones. They now become fixed content:
   - "Private Law Specialists with an Array of Expertise" is the H1.
   - "Professional, efficient, and personal legal advice" is the lead.
   - "Strategically located… facing the Court of Justice" introduces the location section.
   - "A Team of Legal Professionals, All Under One Office" heads the About section.
   - "Legal Counsel, serving your needs" heads the client journeys.
   - "Visit us at our offices…" is the closing call to action.
2. **Convert visitors.** A consultation and enquiry funnel is added: a "Schedule a consultation" button is always in the header, every lawyer and practice area has its own call to action, and the contact form arrives pre-filled from the link the visitor clicked.
3. **Authority through structure.** Lawyer profiles become real pages with focus areas, education and bar admission. The 12 practice areas are grouped into four families, and proof points (Beirut Bar, Court of Justice, Lebanon and overseas, MENA network) sit straight under the hero.
4. **Be findable and fast.** The site becomes indexable, every page gets its own title and description, structured data and a sitemap are added, there is no third-party JavaScript, and the homepage drops from about 1.45 MB and 34+ requests to about 350 KB and 11 requests.

## Visual direction: "Court-side premium"
- **Navy and brand blue** project authority and continuity with the logo. **Warm stone neutrals** keep the tone personal ("personal care" is a recurring promise in the firm's copy).
- **A serif display face (Cormorant Garamond)** gives the editorial, international law-firm voice. **Oswald** is kept for labels and navigation (the link to the old site). **Inter** is used for highly legible body text.
- **The firm's real photography** is shown full-bleed with navy overlays for a cinematic, consistent look. Practice-area stock images are desaturated so they recede and match.
- Near-square corners, hairline rules and generous whitespace give the sober, international look of a leading firm.
