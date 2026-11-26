# Design system

Everything is implemented as CSS custom properties in `site/assets/css/site.css` (section 2, "Design tokens").

## Colour palette

| Token | Hex | Use | Contrast on white |
|---|---|---|---|
| `--navy-950` | `#071a2e` | Top bar, footer, hero overlays | 17.6:1 |
| `--navy-900` | `#0b2540` | Headings, dark sections, ghost buttons | 15.5:1 |
| `--navy-800` | `#123459` | Tag text | 12.6:1 |
| `--blue-600` | **`#0068a6`** | **Brand blue (from the original site)**: primary buttons, links, eyebrows, rules | 5.9:1 (AA) |
| `--blue-700` | `#00578c` | Hover and pressed states | 7.7:1 |
| `--sky-300` | `#75c6e8` | Original accent, **used on dark backgrounds only** (italic H1, labels) | 8.1:1 on navy-900 |
| `--sky-100` | `#e5f1f8` | Highlights, selection | – |
| `--stone-50` | `#f7f5f1` | Alternate section background | – |
| `--stone-100` | `#efebe4` | Secondary surface | – |
| `--line` | `#e2ddd4` | Hairline rules, borders | – |
| `--ink` | `#15212f` | Body text | 16.3:1 |
| `--muted` | `#566373` | Secondary text | 6.1:1 (AA) |
| `--success` / `--error` | `#1f7a4d` / `#b42318` | Form feedback | AA |

Ratio of use: about 60% white or stone, 25% navy, 10% brand blue, 5% sky accent.

## Typography

| Role | Typeface | Weights | Size (fluid) | Notes |
|---|---|---|---|---|
| Display (H1–H3) | **Cormorant Garamond** | 500, 600, 500 italic | H1 40→72 px · H2 32→48 · H3 24→30 | Editorial authority. The italic in sky blue is the signature accent in the hero. |
| Labels, nav, buttons | **Oswald** (kept from the original site) | 400, 500 | 13–15 px, uppercase, +0.08–0.16 em tracking | The continuity link with the old brand |
| Body | **Inter** (variable) | 400–600 | 17 px, line height 1.7; lead 18→21 px | Measure ≤ 68 ch, left-aligned |

All fonts are **self-hosted WOFF2** (about 140 KB in total, preloaded, `font-display: swap`). There are no Google Fonts requests, which helps privacy (GDPR) and speed.

## Spacing and layout
- 8-point scale: `--s-1` 8 px … `--s-7` 96 px. Section padding is fluid from 64 to 112 px.
- Container 1200 px with a fluid gutter of 16–32 px.
- Grid patterns: split 50/50; prose 1:2; sidebar 280 px + content; profile content + 340 px aside.
- Radius 2 px (sober, near-square). One shadow token, used only on floating cards.

## Components
| Component | Classes | Variants |
|---|---|---|
| Button | `.btn` | `--primary`, `--ghost`, `--light`, `--outline-light`, `--lg`, `--block` |
| Arrow link | `.link-arrow` | `--light` |
| Eyebrow | `.eyebrow` | `--light` |
| Tags | `.tags` | `--small` |
| Hero / page hero | `.hero`, `.page-hero` | |
| Proof strip | `.proof` | |
| Journey card | `.journey` | `--dark` |
| Expertise index / item | `.xp-index`, `.xp-item`, `.xp-toc` | |
| Lawyer card / strip / profile | `.lawyer-card`, `.team-strip`, `.profile-hero`, `.glance` | |
| Form field | `.field` | `--full`, `--check`, error state through `aria-invalid` |
| Notice | `.notice` | `--success`, `--error` |
| CTA band, footer | `.cta-band`, `.site-footer` | |

## Imagery rules
- Use the firm's own photographs first. Hero and banner images get a navy gradient overlay (left-heavy so the text stays readable).
- Portraits are cropped 4:5 or 1:1, focused on the upper third, and slightly desaturated until hover.
- Practice-area images are grayscale until hover or targeted, so stock photos recede.
- Always use `<picture>` with WebP and a JPEG fallback, `srcset` and `sizes`, explicit width and height, and `loading="lazy"` below the fold.

## Motion
- 200–400 ms transitions with `cubic-bezier(.2,.7,.2,1)`: underline grows, arrows nudge, images zoom slightly on hover.
- All motion is disabled under `prefers-reduced-motion`. There are no carousels or auto-rotation.
