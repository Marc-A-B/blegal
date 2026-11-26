# D. UX and UI recommendations

## Implemented in this facelift

### Navigation
- Six top-level items, kept in the original order plus **Careers**. Contact becomes the persistent **Schedule a consultation** button.
- A sticky header that gains a shadow on scroll. The contact top bar has click-to-call numbers.
- On mobile, a full-screen menu with large tap targets (≥ 44 px), phone and e-mail shortcuts, and Esc to close.
- Breadcrumbs on all inner pages.

### Client journeys
| Audience | Entry point | Path | Conversion |
|---|---|---|---|
| Potential client (individual) | Home › "Individuals & Families" | Real estate, inheritance, leasing, liability → service section | **Request legal assistance** (form pre-set to *assistance*, area attached) |
| Corporate client | Home › "Businesses & Corporations", or Expertise | Corporate, IP, labor, bankruptcy → lawyer profile (Anna Fahd: corporate & arbitration) | **Schedule a consultation**, or **Contact Anna** (lawyer pre-selected) |
| International client | Home › "International Clients" | Lebanon & overseas, MENA network → contact | **Contact a lawyer** (form pre-set to *International enquiry*) |
| Institutions (schools, NGOs, Wakf) | Home › "Institutions" | Education, Wakf, NGOs → Larissa Daoud profile (schools) | **Schedule a consultation** |
| Job applicant | Home › "Join our team", Team page, footer | Careers → how to apply | E-mail application, or enquiry with topic *Careers* |

### Calls to action (hierarchy)
1. **Primary (blue):** *Schedule a consultation*, in the header, hero, expertise sidebar, footer and CTA band.
2. **Secondary (outline):** *Explore our expertise*, *Meet the team*, *Call the office*.
3. **Contextual (arrow links):** *Request legal assistance*, *Contact a lawyer*, *Discuss your matter*, *Contact {first name}*.

### Forms
- Labels above fields, required fields marked, errors shown inline next to each field and summarised at the top. Focus moves to the summary.
- Pre-filled from the link the visitor clicked (topic, lawyer, practice area).
- Spam protection that visitors don't see: a hidden honeypot field, a minimum fill time, a CSRF token and a rate limit. There is no CAPTCHA.
- Post/Redirect/Get, so refreshing does not resend. There is a clear success state.
- If e-mail sending fails, a graceful fallback shows the phone number and e-mail address.

### Readability
- Body text is 17 px with a line height of 1.7, measured to ≤ 68 characters, and left-aligned instead of justified.
- The long About paragraph is split into three, with a pull-quote.
- Practice areas are grouped into four families, with a sticky table of contents that tracks your position.

## Recommended next steps (content the Firm should supply)
1. **A vector logo (SVG)** to replace the 167 px PNG, for sharp retina rendering.
2. **Lawyer profiles:** languages spoken, year of admission to the Beirut Bar, representative matters (anonymised) and publications. The profile template already shows these sections automatically once the data is added (`matters`, `publications` in `app/content/en.php`).
3. **Missing practice areas:** Mediation & Arbitration, International Law and Family Law are named on the home page but have no description. Anna Fahd's arbitration specialism (and the Firm's Vis Moot connection) make **Arbitration** a strong addition.
4. **Separate the NGO description** from the Educational Institutions text, which is currently near-identical.
5. **A French version** (`?l=2`) for clients in France, and an **Arabic version** (`?l=3`) for local reach. The structure is ready for both.
6. **Insights or publications:** a simple news page for legal updates (for example, Lebanese leasing law reforms) would strengthen SEO and authority.
7. **Updated team photography** in a single consistent style (same background and lighting) for all lawyers.
8. **A Google Business Profile** linked to the site, with the same name, address and phone number as the structured data.
