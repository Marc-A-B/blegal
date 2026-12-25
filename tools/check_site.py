#!/usr/bin/env python3
"""bLEGAL site checker — the test suite for the static site.

Usage:  python3 tools/check_site.py
Exit 0 and "OK: N pages" when every rule passes; otherwise one line per
failure and exit 1.

Rules
  * every local href/src/srcset/action exists; every #fragment exists in its target
  * SEO (all pages except 404.html): one <h1>; unique <title> <= 65 chars;
    unique meta description 70-160 chars; canonical = https://blegal.me/<file>
  * every JSON-LD block parses; every page except index has a BreadcrumbList
  * sitemap.xml lists every indexable page exactly once, each with <lastmod>
  * practice-area pages (tools/areas.json, if present): page exists, Service +
    FAQPage JSON-LD, FAQ names == visible <summary> texts in order, original
    paragraph present verbatim, services.html keeps the anchor and links to the page
"""
import html
import json
import pathlib
import re
import sys
import urllib.parse

ROOT = pathlib.Path(__file__).resolve().parent.parent
SITE = ROOT / "site"
DOCS = ROOT / "docs"
BASE = "https://blegal.me/"
errors = []
# Drafted copy that must not ship (review findings: service promises, outdated or advice-like statements)
BANNED_COPY = ["One lawyer remains", "offshore", "What must an employment contract", "Do not admit liability"]


def err(msg):
    errors.append(msg)


def text(fragment):
    """Visible text of an HTML fragment, whitespace collapsed, entities decoded."""
    return re.sub(r"\s+", " ", html.unescape(re.sub(r"<[^>]+>", "", fragment))).strip()


def json_ld(page_html, name):
    blocks = []
    for raw in re.findall(r'<script type="application/ld\+json">(.*?)</script>', page_html, re.S):
        try:
            data = json.loads(raw)
        except json.JSONDecodeError as e:
            err(f"{name}: JSON-LD does not parse ({e})")
            continue
        blocks.extend(data.get("@graph", [data]) if isinstance(data, dict) else data)
    return blocks


def check_links(root, f, h):
    h = re.sub(r"<(code|pre)[^>]*>.*?</\1>", "", h, flags=re.S)  # quoted examples are not links
    refs = re.findall(r'(?:href|src|action)="([^"]+)"', h)
    refs += [s.strip().split(" ")[0] for ss in re.findall(r'srcset="([^"]+)"', h) for s in ss.split(",")]
    for r in refs:
        r = html.unescape(r)
        if r.startswith(("http", "mailto:", "tel:")) or r == "/":
            continue
        u = urllib.parse.urlparse(r)
        if r.startswith("#"):
            target = f
        else:
            target = root / u.path.lstrip("/") if (f.name == "404.html" or u.path.startswith("/")) else f.parent / u.path
            if not target.exists():
                err(f"{f.relative_to(ROOT)}: missing {r}")
                continue
        if u.fragment and target.suffix == ".html" and f'id="{u.fragment}"' not in target.read_text():
            err(f"{f.relative_to(ROOT)}: missing anchor {r}")


def main():
    pages = sorted(SITE.glob("*.html"))
    titles, descs = {}, {}
    for f in pages:
        h = f.read_text()
        check_links(SITE, f, h)
        blocks = json_ld(h, f.name)
        for href in re.findall(r'<a\s[^>]*?href="([^"]+)"[^>]*?aria-current="page"', h):
            if href.split("#")[0].split("?")[0] not in (f.name, "") and not (f.name == "index.html" and href in ("index.html", "./")):
                err(f"{f.name}: aria-current=page on a link to {href}")
        if f.name == "404.html":
            continue
        if len(re.findall(r"<h1[\s>]", h)) != 1:
            err(f"{f.name}: needs exactly one <h1>")
        m = re.search(r"<title>(.*?)</title>", h, re.S)
        title = text(m.group(1)) if m else ""
        if not title or len(title) > 65:
            err(f"{f.name}: title missing or over 65 chars ({len(title)}): {title}")
        titles.setdefault(title, []).append(f.name)
        m = re.search(r'<meta\s+name="description"\s+content="([^"]*)"', h)
        desc = html.unescape(m.group(1)) if m else ""
        if not 70 <= len(desc) <= 160:
            err(f"{f.name}: meta description must be 70-160 chars ({len(desc)})")
        descs.setdefault(desc, []).append(f.name)
        m = re.search(r'<link\s+rel="canonical"\s+href="([^"]+)"', h)
        want = BASE if f.name == "index.html" else BASE + f.name
        if not m or m.group(1) != want:
            err(f"{f.name}: canonical should be {want}")
        if f.name != "index.html" and not any(b.get("@type") == "BreadcrumbList" for b in blocks):
            err(f"{f.name}: missing BreadcrumbList JSON-LD")
    for t, names in titles.items():
        if len(names) > 1:
            err(f"duplicate title on {', '.join(names)}")
    for d, names in descs.items():
        if len(names) > 1:
            err(f"duplicate meta description on {', '.join(names)}")

    # Sitemap
    sm = (SITE / "sitemap.xml").read_text()
    entries = re.findall(r"<url>(.*?)</url>", sm, re.S)
    locs = [re.search(r"<loc>(.*?)</loc>", e).group(1) for e in entries]
    for e, loc in zip(entries, locs):
        if "<lastmod>" not in e:
            err(f"sitemap: {loc} has no <lastmod>")
    indexable = [BASE if p.name == "index.html" else BASE + p.name for p in pages if p.name != "404.html"]
    for u in indexable:
        if locs.count(u) != 1:
            err(f"sitemap: {u} listed {locs.count(u)} times")
    for u in locs:
        if u not in indexable:
            err(f"sitemap: {u} is not a page")

    # Practice-area pages
    areas_file = ROOT / "tools" / "areas.json"
    if areas_file.exists():
        services = (SITE / "services.html").read_text()
        for a in json.loads(areas_file.read_text()):
            p = SITE / f"{a['slug']}.html"
            if not p.exists():
                err(f"area page missing: {p.name}")
                continue
            h = p.read_text()
            blocks = json_ld(h, p.name)
            types = {b.get("@type") for b in blocks}
            for t in ("Service", "FAQPage"):
                if t not in types:
                    err(f"{p.name}: missing {t} JSON-LD")
            faq = next((b for b in blocks if b.get("@type") == "FAQPage"), {"mainEntity": []})
            ld_q = [q["name"] for q in faq["mainEntity"]]
            vis_q = [text(s) for s in re.findall(r"<summary[^>]*>(.*?)</summary>", h, re.S)]
            if ld_q != vis_q:
                err(f"{p.name}: FAQ JSON-LD questions differ from visible questions")
            if a["original"] not in text(h):
                err(f"{p.name}: original paragraph not found verbatim")
            if f'id="{a["slug"]}"' not in services:
                err(f"services.html: lost anchor #{a['slug']}")
            if f'href="{a["slug"]}.html"' not in services:
                err(f"services.html: no link to {a['slug']}.html")

    if areas_file.exists():
        raw = areas_file.read_text()
        for phrase in BANNED_COPY:
            if phrase.lower() in raw.lower():
                err(f"tools/areas.json: contains banned phrase '{phrase}'")
        lst = next((b for b in json_ld((SITE / "services.html").read_text(), "services.html") if b.get("@type") == "ItemList"), None)
        if lst:
            for item in lst["itemListElement"]:
                if "#" in item["url"]:
                    err(f"services.html: ItemList url still an anchor: {item['url']}")

    # Docs links too
    for f in sorted(DOCS.rglob("*.html")):
        check_links(DOCS, f, f.read_text())

    if errors:
        print("\n".join(errors))
        print(f"FAILED: {len(errors)} problem(s)")
        sys.exit(1)
    print(f"OK: {len(pages)} pages")


if __name__ == "__main__":
    main()
