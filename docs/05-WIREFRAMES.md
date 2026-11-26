# Wireframe descriptions

Rendered mockups of every page (desktop at 1440 px, mobile at iPhone 13 size) are in [`mockups/`](mockups/).

## Global
```
┌──────────────────────────────────────────────────────────────┐
│ TOP BAR (navy-950): "Facing the Court of Justice…"  ☎ ☎ ✉   │
├──────────────────────────────────────────────────────────────┤
│ [logo]      HOME  ABOUT US  OUR TEAM  EXPERTISE  CAREERS  [SCHEDULE A CONSULTATION] │  ← sticky
└──────────────────────────────────────────────────────────────┘
 …page…
┌──────────────────────────────────────────────────────────────┐
│ CTA BAND (brand blue): "Visit us at our offices…"  [Schedule] [Call] │
├──────────────────────────────────────────────────────────────┤
│ FOOTER (navy-950): logo+blurb+CTA │ Address │ Contact │ Registered Member / Partner in the Region │
│ footer nav · Legal Notice & Privacy                    © year │
└──────────────────────────────────────────────────────────────┘
```

## Home (`index.php`)
1. **Hero:** full-bleed team-in-library photo with a navy gradient on the left. Eyebrow "bLEGAL Law Firm · Jounieh, Lebanon"; H1 serif "Private Law Specialists *with an Array of Expertise*" with the italic part in sky blue; lead line; buttons [Schedule a consultation] [Explore our expertise].
2. **Proof strip:** four columns on navy: Beirut Bar Association / Facing the Court of Justice / Lebanon & overseas / MENA network.
3. **About:** two columns. Left: eyebrow, H2, three paragraphs, link. Right: office photo with an offset blue frame, plus a 2×2 grid of values.
4. **How can we help?** (stone background): four white journey cards with a blue top rule, practice tags and an arrow call to action, plus a navy "Join our team" card.
5. **Areas of expertise:** a numbered 3×4 index (01–12) with title and family, and a button to the full page.
6. **Legal team** (navy): five portrait cards (4:5, slightly desaturated until hover), name in serif, role in Oswald.
7. **Our offices:** building-at-dusk photo with frame, H2 location line, address block, [Contact a lawyer] and directions.
8. CTA band and footer.

## Inner page template
Banner photo with navy overlay → breadcrumbs → eyebrow → H1 → lead. The page body follows.

## About (`about.php`)
Banner → two columns (sticky H2 on the left, prose on the right with a pull-quote) → 4 values → "Who are our clients?" as four ruled columns → three fact boxes (Registered Member, Partner in the Region, Team) → CTA.

## Team (`team.php`)
Banner → intro stating Beirut Bar registration → 3-column lawyer cards (square photo, role, name, one-line lead, 3 focus tags, "View profile") → careers strip → CTA.

## Lawyer profile (`lawyer.php?id=…`)
Stone hero: breadcrumbs, role, name (H1), lead, [Contact {name}] [Call the office]. Portrait on the right.
Body: two columns. **Profile** bio on the left. **At a glance** card on the right (sticky): Position, Focus tags, Education, Bar admission, Office, Contact.
Optional sections appear automatically when data exists: *Representative experience* and *Publications*.
Footer strip: Back to the team · Next lawyer.

## Areas of Expertise (`services.php`)
Banner → two columns. A sticky table of contents on the left (four families, 12 links, active state, consultation button). On the right, four family sections, each with three entries (grayscale image that turns to colour on hover or target, H3, description, "Discuss your matter →"). "Also within our scope" note → CTA.

## Contact (`contact.php`)
Banner → two columns: enquiry form on the left (topic, name, e-mail, phone, client type, preferred lawyer, message, consent) and a navy contact-info card on the right (phones, mobile, e-mail, address). Below: map facade (building photo with a [Show interactive map] button) and an "Open in Google Maps" link.

## Careers (`careers.php`)
Banner → "What we look for" (sticky H2 and prose, checklist of profiles) → "How to apply" with three numbered step cards → [Email your application] [Ask a question first].
