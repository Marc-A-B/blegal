#!/usr/bin/env python3
"""Generate responsive, optimised WebP + JPEG renditions of the firm's images.

Source images (the originals served today on blegal.me/img/) live in
source-assets/img/. Renditions are written to site/assets/img/ and committed,
so the production server needs no build step.

Usage:  python3 tools/optimize_images.py
Requires: Pillow (pip install Pillow)
"""
from pathlib import Path
from PIL import Image, ImageOps

ROOT = Path(__file__).resolve().parent.parent
SRC = ROOT / "source-assets" / "img"
OUT = ROOT / "site" / "assets" / "img"

# original file on blegal.me  ->  (clean slug, target widths)
IMAGES = {
    # Banners / photography
    "5extended_team3.jpg": ("team-library", [640, 960, 1440, 1920, 2560]),
    "6team3.jpg": ("lawyers-library", [640, 960, 1440, 1920, 2560]),
    "a10-_services2.jpg": ("library-books", [640, 960, 1440, 1920, 2560]),
    "8bldg2.jpg": ("building-dusk", [480, 900]),
    "9bldg_night21.jpg": ("building-night", [480, 900]),
    "7office2.jpg": ("office", [480, 800, 1104]),
    "extended_team3.jpg": ("extended-team", [480, 900]),
    "welcometeam2.jpg": ("lawyers-team", [480, 900]),
    "banner1.jpg": ("codes", [480, 940]),
    "banner-services.jpg": ("tablet", [480, 940]),
    # Lawyer portraits
    "4andre_5.jpg": ("andre-bassil", [320, 500]),
    "3chadi_final1.jpg": ("chady-aya", [320, 500]),
    "2anna_final2.jpg": ("anna-fahd", [320, 500]),
    "larissa1.jpg": ("larissa-daoud", [320, 500]),
    "sandra1.jpg": ("sandra-el-hage", [320, 500]),
    # Areas of expertise
    "business_law.jpg": ("xp-business", [417]),
    "copyright.jpg": ("xp-ip", [417]),
    "real_estate.jpg": ("xp-real-estate", [417]),
    "inheritance_law.jpg": ("xp-inheritance", [417]),
    "civil_contracts.jpg": ("xp-contracts", [417]),
    "liability.jpg": ("xp-liability", [417]),
    "lease.jpg": ("xp-leasing", [417]),
    "job.jpg": ("xp-labor", [417]),
    "educational-institutions.jpg": ("xp-education", [250]),
    "bankruptcy_and_liquidation.jpg": ("xp-bankruptcy", [417]),
    "schools.jpg": ("xp-wakf", [417]),
    "NGOs.jpg": ("xp-ngo", [250]),
}


def main() -> None:
    OUT.mkdir(parents=True, exist_ok=True)
    for src_name, (slug, widths) in IMAGES.items():
        im = ImageOps.exif_transpose(Image.open(SRC / src_name)).convert("RGB")
        for w in widths:
            w = min(w, im.width)
            h = round(im.height * w / im.width)
            r = im.resize((w, h), Image.LANCZOS) if w != im.width else im
            r.save(OUT / f"{slug}-{w}.webp", "WEBP", quality=78, method=6)
            r.save(OUT / f"{slug}-{w}.jpg", "JPEG", quality=80, optimize=True, progressive=True)
        print(f"{src_name:34} -> {slug} {widths}")

    # Header logo: cut from the original 1104 px artwork (blegalhome2a.jpg), white made
    # transparent, at 1x (75 px high) and 2x (150 px high) for sharp retina rendering.
    art = Image.open(SRC / "blegalhome2a.jpg").convert("RGB").crop((141, 0, 985, 478))
    px = art.load()
    logo = Image.new("RGBA", art.size)
    lp = logo.load()
    for y in range(art.height):
        for x in range(art.width):
            r, g, b = px[x, y]
            a = 255 - min(r, g, b)
            if a < 8:
                lp[x, y] = (255, 255, 255, 0)
                continue
            f = a / 255
            lp[x, y] = tuple(max(0, min(255, round((c - (1 - f) * 255) / f))) for c in (r, g, b)) + (a,)
    for scale, name in ((1, "logo.png"), (2, "logo-2x.png")):
        h = 75 * scale
        logo.resize((round(logo.width * h / logo.height), h), Image.LANCZOS).save(OUT / name, optimize=True)
    # White logo for dark backgrounds (footer), from the original small brand PNG.
    small = Image.open(SRC / "logo2.png").convert("RGBA")
    white = Image.new("RGBA", small.size, (255, 255, 255, 0))
    white.putalpha(small.getchannel("A"))
    white.save(OUT / "logo-white.png", optimize=True)

    # Social share image (1200x630) from the team photo.
    og = ImageOps.fit(Image.open(SRC / "5extended_team3.jpg").convert("RGB"), (1200, 630), Image.LANCZOS)
    og.save(OUT / "og-image.jpg", "JPEG", quality=82, optimize=True, progressive=True)
    print("logo, logo-2x, logo-white, og-image done")


if __name__ == "__main__":
    main()
