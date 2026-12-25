#!/usr/bin/env python3
"""Build the 12 practice-area pages (site/<slug>.html) from tools/areas.json.

The header (top bar, navigation) and footer are copied from site/services.html,
so a change made there is picked up the next time this script runs.

Usage:  python3 tools/build_areas.py   (then optionally: npx prettier --write "site/*.html")
"""
import html
import json
import pathlib
import re

ROOT = pathlib.Path(__file__).resolve().parent.parent
SITE = ROOT / "site"
BASE = "https://blegal.me/"
FIRM = "https://blegal.me/#firm"

LAWYERS = {
    "andre-bassil": ("Andre D. Bassil", "Managing Partner"),
    "anna-fahd": ("Anna Sh. Fahd", "Partner, Head of Corporate"),
    "chady-aya": ("Chady Y. Aya", "Lawyer"),
    "larissa-daoud": ("Larissa G. Daoud", "Lawyer"),
    "sandra-el-hage": ("Sandra A. El Hage", "Lawyer"),
}
GROUPS = {
    "business": "Business & Commercial",
    "property": "Property & Estates",
    "disputes": "Contracts, Liability & Employment",
    "institutions": "Institutions",
}
e = html.escape


def picture(slug, widths, alt, sizes, ratio, eager=False):
    s = lambda ext: ", ".join(f"assets/img/{slug}-{w}.{ext} {w}w" for w in widths)
    h = round(widths[-1] * ratio[1] / ratio[0])
    load = 'loading="eager" decoding="async" fetchpriority="high"' if eager else 'loading="lazy" decoding="async"'
    return (f'<picture><source type="image/webp" srcset="{s("webp")}" sizes="{sizes}" />'
            f'<img src="assets/img/{slug}-{widths[-1]}.jpg" srcset="{s("jpg")}" sizes="{sizes}" '
            f'width="{widths[-1]}" height="{h}" alt="{e(alt)}" {load} /></picture>')


def ld(data):
    return json.dumps(data, ensure_ascii=False, indent=2).replace("</", "<\\/")


def main():
    areas = json.loads((ROOT / "tools" / "areas.json").read_text())
    by_slug = {a["slug"]: a for a in areas}
    src = (SITE / "services.html").read_text()

    head_top = src[: src.index('<script type="application/ld+json">')]
    org = next(n for n in json.loads(re.search(r'<script type="application/ld\+json">(.*?)</script>', src, re.S).group(1))["@graph"]
               if n.get("@type") == "LegalService")
    header = src[src.index("<body"): src.index('<main id="main" tabindex="-1">')]
    header = header.replace('class="page-services"', 'class="page-area"', 1)
    # The area page is inside 'Areas of Expertise' but is not that page: mark the section, not the page.
    header = header.replace('href="services.html" aria-current="page"', 'href="services.html" aria-current="true"')
    footer = src[src.index("</main>"):]

    for a in areas:
        slug, title = a["slug"], a["title"]
        url = BASE + slug + ".html"
        head = head_top
        head = re.sub(r"<title>.*?</title>", f"<title>{e(a['seo_title'])}</title>", head, flags=re.S)
        head = re.sub(r'(<meta\s+name="description"\s+content=")[^"]*', lambda m: m.group(1) + e(a["seo_desc"]), head)
        head = re.sub(r'(<meta\s+property="og:description"\s+content=")[^"]*', lambda m: m.group(1) + e(a["seo_desc"]), head)
        head = re.sub(r'(<meta\s+property="og:title"\s+content=")[^"]*', lambda m: m.group(1) + e(a["seo_title"]), head)
        head = head.replace('href="https://blegal.me/services.html"', f'href="{url}"').replace(
            'content="https://blegal.me/services.html"', f'content="{url}"')

        graph = [org,
                 {"@type": "Service", "name": title, "serviceType": title, "description": a["original"],
                  "url": url, "provider": {"@id": FIRM}, "areaServed": {"@type": "Country", "name": "Lebanon"}},
                 {"@type": "FAQPage", "mainEntity": [
                     {"@type": "Question", "name": q, "acceptedAnswer": {"@type": "Answer", "text": ans}} for q, ans in a["faqs"]]},
                 {"@type": "BreadcrumbList", "itemListElement": [
                     {"@type": "ListItem", "position": 1, "name": "Home", "item": BASE},
                     {"@type": "ListItem", "position": 2, "name": "Areas of Expertise", "item": BASE + "services.html"},
                     {"@type": "ListItem", "position": 3, "name": title, "item": url}]}]
        jsonld = f'<script type="application/ld+json">\n{ld({"@context": "https://schema.org", "@graph": graph})}\n</script>\n</head>\n'

        handle = "\n".join(f"<li>{e(x)}</li>" for x in a["handle"])
        steps = "\n".join(f"<li><strong>{e(t)}</strong><span>{e(d)}</span></li>" for t, d in a["steps"])
        faqs = "\n".join(f'<details class="faq__item"><summary>{e(q)}</summary><p>{e(ans)}</p></details>' for q, ans in a["faqs"])
        lawyers = "\n".join(
            f'<li><a class="area-lawyer" href="team.html#{s}">'
            f'{picture(s, [320, 500], "", "160px", (500, 464))}'
            f'<span class="area-lawyer__name">{e(LAWYERS[s][0])}</span><span class="area-lawyer__role">{e(LAWYERS[s][1])}</span></a></li>'
            for s in a["lawyers"])
        related = "\n".join(
            f'<li><a class="related__card" href="{r}.html"><span class="related__group">{e(GROUPS[by_slug[r]["group"]])}</span>'
            f'<span class="related__title">{e(by_slug[r]["title"])}</span></a></li>' for r in a["related"])
        img_ratio = (250, 175) if a["w"] == 250 else (417, 295)
        cta_href = f"contact.html?topic=assistance&amp;area={slug}#enquiry"

        main_html = f'''<main id="main" tabindex="-1">
<section class="page-hero" aria-labelledby="page-title">
<div class="page-hero__media">{picture("library-books", [640, 960, 1440, 1920, 2560], "", "100vw", (2671, 1200), eager=True)}</div>
<div class="container page-hero__content">
<nav class="breadcrumbs" aria-label="Breadcrumb"><ol><li><a href="index.html">Home</a></li><li><a href="services.html">Areas of Expertise</a></li><li><span aria-current="page">{e(title)}</span></li></ol></nav>
<p class="eyebrow eyebrow--light">{e(GROUPS[a["group"]])}</p>
<h1 id="page-title" class="page-hero__title">{e(title)}</h1>
<p class="page-hero__lead">Legal counsel in Lebanon from our offices facing the Court of Justice in Jounieh.</p>
<div class="hero__actions"><a class="btn btn--primary btn--lg" href="{cta_href}">Discuss your matter</a></div>
</div>
</section>

<section class="section" aria-labelledby="intro-title">
<div class="container split">
<div class="split__text">
<p class="eyebrow">Overview</p>
<h2 id="intro-title" class="h2">How we help</h2>
<p class="lead">{e(a["original"])}</p>
</div>
<div class="split__media"><figure class="framed">{picture(a["img"], [a["w"]], "", "(min-width: 960px) 45vw, 100vw", img_ratio)}</figure></div>
</div>
</section>

<section class="section section--stone" aria-labelledby="handle-title">
<div class="container">
<header class="section__header"><p class="eyebrow">Scope</p><h2 id="handle-title" class="h2">What we handle</h2></header>
<ul class="checklist checklist--cols">
{handle}
</ul>
</div>
</section>

<section class="section" aria-labelledby="steps-title">
<div class="container">
<header class="section__header"><p class="eyebrow">Process</p><h2 id="steps-title" class="h2">How we work</h2></header>
<ol class="steps steps--4">
{steps}
</ol>
</div>
</section>

<section class="section section--stone" aria-labelledby="faq-title">
<div class="container faq-layout">
<header class="section__header"><p class="eyebrow">FAQ</p><h2 id="faq-title" class="h2">Frequently asked questions</h2>
<p class="section__intro">General information only, not legal advice. Every situation is different: contact us to discuss yours.</p></header>
<div class="faq">
{faqs}
</div>
</div>
</section>

<section class="section" aria-labelledby="lawyers-title">
<div class="container">
<header class="section__header"><p class="eyebrow">Your lawyers</p><h2 id="lawyers-title" class="h2">Lawyers for this area</h2></header>
<ul class="area-lawyers">
{lawyers}
</ul>
</div>
</section>

<section class="section section--stone section--tight" aria-labelledby="related-title">
<div class="container">
<h2 id="related-title" class="h3">Related areas</h2>
<ul class="related">
{related}
</ul>
<p><a class="link-arrow" href="services.html">All areas of expertise</a></p>
</div>
</section>

<section class="cta-band" aria-labelledby="cta-title">
<div class="container cta-band__inner">
<div>
<p class="eyebrow eyebrow--light">{e(title)}</p>
<h2 id="cta-title" class="cta-band__title">Tell us about your matter.</h2>
<p class="cta-band__text">Send us a short description and a lawyer will get back to you, or call to reserve an appointment at our offices in Jounieh.</p>
</div>
<div class="cta-band__actions">
<a class="btn btn--light" href="{cta_href}">Request legal assistance</a>
<a class="btn btn--outline-light" href="tel:+9619938638">Call +961-9-938 638</a>
</div>
</div>
</section>
'''
        page = head + jsonld + header + main_html + footer
        (SITE / f"{slug}.html").write_text(page)
        print("built", slug + ".html")


if __name__ == "__main__":
    main()
